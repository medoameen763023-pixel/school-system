<?php

namespace Tests\Unit;

use App\Models\Discount;
use App\Models\FeeInvoice;
use App\Models\FeeType;
use App\Models\Receipt;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FeeInvoiceTest extends TestCase
{
    use RefreshDatabase;

    protected Student $student;
    protected FeeType $feeType;

    protected function setUp(): void
    {
        parent::setUp();

        $class = SchoolClass::factory()->create();
        $section = Section::factory()->create(['class_id' => $class->id]);
        $studentUser = User::factory()->create(['role' => 'student']);
        $this->student = Student::factory()->create([
            'user_id' => $studentUser->id,
            'class_id' => $class->id,
            'section_id' => $section->id,
        ]);
        $this->feeType = FeeType::factory()->create();
    }

    // ═══════════════════════════════════════
    // اختبارات الخصائص المحسوبة
    // ═══════════════════════════════════════

    public function test_paid_amount_is_zero_without_receipts(): void
    {
        $invoice = FeeInvoice::factory()->create([
            'student_id' => $this->student->id,
            'fee_type_id' => $this->feeType->id,
            'amount' => 1000,
        ]);

        $this->assertEquals(0, $invoice->paid_amount);
    }

    public function test_paid_amount_sums_all_receipts(): void
    {
        $invoice = FeeInvoice::factory()->create([
            'student_id' => $this->student->id,
            'fee_type_id' => $this->feeType->id,
            'amount' => 1000,
        ]);

        Receipt::factory()->create([
            'student_id' => $this->student->id,
            'fee_invoice_id' => $invoice->id,
            'amount' => 300,
        ]);

        Receipt::factory()->create([
            'student_id' => $this->student->id,
            'fee_invoice_id' => $invoice->id,
            'amount' => 200,
        ]);

        $this->assertEquals(500, $invoice->paid_amount);
    }

    public function test_remaining_amount_without_discount(): void
    {
        $invoice = FeeInvoice::factory()->create([
            'student_id' => $this->student->id,
            'fee_type_id' => $this->feeType->id,
            'amount' => 1000,
            'discount_amount' => 0,
        ]);

        Receipt::factory()->create([
            'student_id' => $this->student->id,
            'fee_invoice_id' => $invoice->id,
            'amount' => 400,
        ]);

        // المتبقي = 1000 - 0 (خصم) - 400 (مدفوع) = 600
        $this->assertEquals(600, $invoice->remaining_amount);
    }

    public function test_remaining_amount_with_discount(): void
    {
        $invoice = FeeInvoice::factory()->create([
            'student_id' => $this->student->id,
            'fee_type_id' => $this->feeType->id,
            'amount' => 1000,
            'discount_amount' => 200,
        ]);

        Receipt::factory()->create([
            'student_id' => $this->student->id,
            'fee_invoice_id' => $invoice->id,
            'amount' => 300,
        ]);

        // المتبقي = (1000 - 200) - 300 = 500
        $this->assertEquals(500, $invoice->remaining_amount);
    }

    public function test_remaining_amount_never_negative(): void
    {
        $invoice = FeeInvoice::factory()->create([
            'student_id' => $this->student->id,
            'fee_type_id' => $this->feeType->id,
            'amount' => 500,
            'discount_amount' => 100,
        ]);

        // دفع أكثر من المطلوب
        Receipt::factory()->create([
            'student_id' => $this->student->id,
            'fee_invoice_id' => $invoice->id,
            'amount' => 600,
        ]);

        // المتبقي = max(0, (500 - 100) - 600) = max(0, -200) = 0
        $this->assertEquals(0, $invoice->remaining_amount);
    }

    public function test_fully_paid_invoice_has_zero_remaining(): void
    {
        $invoice = FeeInvoice::factory()->create([
            'student_id' => $this->student->id,
            'fee_type_id' => $this->feeType->id,
            'amount' => 1000,
            'discount_amount' => 0,
        ]);

        Receipt::factory()->create([
            'student_id' => $this->student->id,
            'fee_invoice_id' => $invoice->id,
            'amount' => 1000,
        ]);

        $this->assertEquals(0, $invoice->remaining_amount);
        $this->assertEquals(1000, $invoice->paid_amount);
    }

    // ═══════════════════════════════════════
    // اختبارات حساب الخصم
    // ═══════════════════════════════════════

    public function test_percentage_discount_calculation(): void
    {
        $discount = Discount::factory()->create([
            'type' => 'percentage',
            'value' => 20, // خصم 20%
        ]);

        $amount = 1000;
        $discountAmount = $amount * $discount->value / 100;

        $invoice = FeeInvoice::factory()->create([
            'student_id' => $this->student->id,
            'fee_type_id' => $this->feeType->id,
            'amount' => $amount,
            'discount_id' => $discount->id,
            'discount_amount' => $discountAmount,
        ]);

        // خصم 20% من 1000 = 200
        $this->assertEquals(200, $invoice->discount_amount);
        // المتبقي = 1000 - 200 = 800
        $this->assertEquals(800, $invoice->remaining_amount);
    }

    public function test_fixed_discount_calculation(): void
    {
        $discount = Discount::factory()->create([
            'type' => 'fixed',
            'value' => 150,
        ]);

        $invoice = FeeInvoice::factory()->create([
            'student_id' => $this->student->id,
            'fee_type_id' => $this->feeType->id,
            'amount' => 1000,
            'discount_id' => $discount->id,
            'discount_amount' => $discount->value,
        ]);

        $this->assertEquals(150, $invoice->discount_amount);
        // المتبقي = 1000 - 150 = 850
        $this->assertEquals(850, $invoice->remaining_amount);
    }

    // ═══════════════════════════════════════
    // اختبارات العلاقات
    // ═══════════════════════════════════════

    public function test_invoice_belongs_to_student(): void
    {
        $invoice = FeeInvoice::factory()->create([
            'student_id' => $this->student->id,
            'fee_type_id' => $this->feeType->id,
        ]);

        $this->assertInstanceOf(Student::class, $invoice->student);
        $this->assertEquals($this->student->id, $invoice->student->id);
    }

    public function test_invoice_has_many_receipts(): void
    {
        $invoice = FeeInvoice::factory()->create([
            'student_id' => $this->student->id,
            'fee_type_id' => $this->feeType->id,
        ]);

        Receipt::factory()->count(3)->create([
            'student_id' => $this->student->id,
            'fee_invoice_id' => $invoice->id,
        ]);

        $this->assertCount(3, $invoice->receipts);
    }
}
