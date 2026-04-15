<?php

namespace App\Http\Controllers\ParentPortal;

use App\Http\Controllers\Controller;
use App\Models\FeeInvoice;
use App\Models\Receipt;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session;

/**
 * متحكم عمليات الدفع - PaymentController (لوحة ولي الأمر)
 * 
 * يتعامل مع عمليات السداد الإلكتروني لرسوم الأبناء باستخدام بوابة الدفع Stripe.
 * يشمل إنشاء جلسة الدفع، ومعالجة التأكيد (Success) أو الإلغاء (Cancel).
 */
class PaymentController extends Controller
{
    /**
     * بدء عملية الدفع الإلكتروني لفاتورة محددة وتوجيه المستخدم لبوابة Stripe.
     */
    public function checkout(FeeInvoice $invoice)
    {
        $isEnabled = \App\Models\Setting::getValue('is_stripe_enabled', 'en', '0');
        $stripeSecret = \App\Models\Setting::getValue('stripe_secret', 'en');

        if ($isEnabled !== '1' || empty($stripeSecret)) {
            return redirect()->route('parent.fees.index')
                ->with('error', __('بوابة الدفع الإلكتروني غير مفعلة حالياً. يرجى التواصل مع إدارة المدرسة للدفع.'));
        }

        // حساب المبلغ المتبقي لضمان عدم الدفع المزدوج
        $paid = $invoice->receipts()->sum('amount');
        $remaining = $invoice->amount - $paid;

        if ($remaining <= 0) {
            return redirect()->route('parent.fees.index')->with('success', __('هذه الفاتورة مدفوعة بالكامل.'));
        }

        try {
            \Stripe\Stripe::setApiKey($stripeSecret);

            $description = __('Payment for Fee Invoice #') . $invoice->id;
            
            // تحويل المبلغ إلى سنتات (Cents) كما تطلب واجهة Stripe
            $amountInCents = (int)($remaining * 100);

            $session = \Stripe\Checkout\Session::create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => env('CASHIER_CURRENCY', 'usd'),
                        'product_data' => [
                            'name' => $invoice->feeType->name_ar ?? 'School Fee',
                            'description' => $description,
                        ],
                        'unit_amount' => $amountInCents,
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'success_url' => route('parent.payments.success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('parent.payments.cancel'),
                'metadata' => [
                    'invoice_id' => $invoice->id,
                    'student_id' => $invoice->student_id,
                ],
                'payment_intent_data' => [
                    'metadata' => [
                        'invoice_id' => $invoice->id,
                        'student_id' => $invoice->student_id,
                    ]
                ]
            ]);

            return redirect()->away($session->url);
        } catch (\Stripe\Exception\ApiErrorException $e) {
            return redirect()->route('parent.fees.index')
                ->with('error', __('خطأ في الاتصال ببوابة الدفع: ') . $e->getMessage());
        } catch (\Exception $e) {
            return redirect()->route('parent.fees.index')->with('error', __('حدث خطأ في بوابة الدفع. يرجى التواصل مع إدارة المدرسة.'));
        }
    }

    /**
     * معالجة العودة الناجحة منوابة Stripe والتأكد من الدفع وإنشاء السند.
     */
    public function success(Request $request)
    {
        $stripeSecret = \App\Models\Setting::getValue('stripe_secret', 'en');
        if (empty($stripeSecret)) {
            return redirect()->route('parent.fees.index')->with('error', __('بوابة الدفع غير مهيأة.'));
        }

        \Stripe\Stripe::setApiKey($stripeSecret);

        $sessionId = $request->get('session_id');

        try {
            $session = \Stripe\Checkout\Session::retrieve($sessionId);

            if (!$session || $session->payment_status !== 'paid') {
                return redirect()->route('parent.fees.index')->with('error', __('عملية الدفع لم تكتمل بنجاح.'));
            }

            $invoiceId = $session->metadata->invoice_id;
            $studentId = $session->metadata->student_id;
            
            // إعادة المبلغ للقيمة الأساسية من السنتات
            $amountPaid = $session->amount_total / 100;

            $invoice = FeeInvoice::findOrFail($invoiceId);

            // تجنب تسجيل الدفع مرتين بالتحقق من وجود السند لنفس جلسة الدفع
            $exists = Receipt::where('description', 'LIKE', "%{$sessionId}%")->exists();
            
            if (!$exists) {
                // إنشاء سجل سند قبض للعملية الناجحة
                Receipt::create([
                    'student_id' => $studentId,
                    'fee_invoice_id' => $invoiceId,
                    'amount' => $amountPaid,
                    'receipt_date' => date('Y-m-d'),
                    'description' => 'Online Payment via Stripe (Session: ' . $sessionId . ')'
                ]);

                // إعادة حساب مدفوعات الفاتورة وتحديث حالتها
                $totalPaid = $invoice->receipts()->sum('amount');
                
                if ($totalPaid >= $invoice->amount) {
                    $invoice->update(['status' => 'paid']);
                } else {
                    $invoice->update(['status' => 'partial']);
                }
            }

            return redirect()->route('parent.fees.index')->with('success', __('تم الدفع وحفظ السند بنجاح!'));

        } catch (\Exception $e) {
            return redirect()->route('parent.fees.index')->with('error', __('حدث خطأ أثناء معالجة عملية الدفع: ') . $e->getMessage());
        }
    }

    /**
     * معالجة حالة التراجع أو الإلغاء من قبل المستخدم في بوابة الدفع.
     */
    public function cancel()
    {
        return redirect()->route('parent.fees.index')->with('warning', __('تم إلغاء عملية الدفع.'));
    }
}
