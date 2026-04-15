<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AdmissionApplication;
use App\Models\Setting;

class AdmissionController extends Controller
{
    public function create()
    {
        $settings = Setting::getAllCached();
        $bankName = $settings['bank_name']['ar'] ?? 'بنك الكريمي الإسلامي';
        $bankAccount = $settings['bank_account_number']['ar'] ?? '';
        $bankAccountName = $settings['bank_account_name']['ar'] ?? '';
        $bankPhone = $settings['bank_contact_phone']['ar'] ?? '';

        return view('front.admission.create', compact(
            'bankName', 'bankAccount', 'bankAccountName', 'bankPhone'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_first_name' => 'required|string|max:255',
            'student_last_name' => 'required|string|max:255',
            'grade_level' => 'required|string|max:255',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:male,female',
            'parent_first_name' => 'required|string|max:255',
            'parent_last_name' => 'required|string|max:255',
            'parent_phone' => 'required|string|max:255',
            'parent_email' => 'required|email|max:255',
            'previous_school' => 'nullable|string|max:255',
            'medical_history' => 'nullable|string',
            'address' => 'required|string',
            'student_photo' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'birth_certificate' => 'nullable|image|mimes:jpeg,jpg,png,pdf|max:3072',
            'payment_receipt' => 'nullable|image|mimes:jpeg,jpg,png|max:3072',
            'payment_reference' => 'nullable|string|max:255',
        ]);

        // معالجة المرفقات
        if ($request->hasFile('student_photo')) {
            $validated['student_photo'] = $request->file('student_photo')
                ->store('admissions/photos', 'public');
        }

        if ($request->hasFile('birth_certificate')) {
            $validated['birth_certificate'] = $request->file('birth_certificate')
                ->store('admissions/certificates', 'public');
        }

        if ($request->hasFile('payment_receipt')) {
            $validated['payment_receipt'] = $request->file('payment_receipt')
                ->store('admissions/payments', 'public');
            $validated['registration_fee_paid'] = true;
            $validated['payment_method'] = 'bank_transfer';
        }

        AdmissionApplication::create($validated);

        return redirect()->route('front.admission.create')->with('success', __('front.admission_success'));
    }
}
