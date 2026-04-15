<?php

namespace Tests\Feature;

use App\Models\Discount;
use App\Models\FeeInvoice;
use App\Models\FeeType;
use App\Models\Receipt;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Setting;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FeeInvoiceFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected Student $student;
    protected FeeType $feeType;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin']);

        $class = SchoolClass::factory()->create();
        $section = Section::factory()->create(['class_id' => $class->id]);
        $studentUser = User::factory()->create(['role' => 'student']);
        $this->student = Student::factory()->create([
            'user_id' => $studentUser->id,
            'class_id' => $class->id,
            'section_id' => $section->id,
        ]);
        $this->feeType = FeeType::factory()->create();

        // إنشاء إعدادات مطلوبة
        Setting::create(['key' => 'academic_year', 'value_ar' => date('Y'), 'academic_year' => date('Y') . '/' . (date('Y') + 1)]);
    }

    public function test_admin_can_view_invoices_list(): void
    {
        FeeInvoice::factory()->count(3)->create([
            'student_id' => $this->student->id,
            'fee_type_id' => $this->feeType->id,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.fee-invoices.index'));

        $response->assertStatus(200);
    }

    public function test_admin_can_store_invoice(): void
    {
        $data = [
            'student_id' => $this->student->id,
            'fee_type_id' => $this->feeType->id,
            'amount' => 1500,
            'invoice_date' => now()->format('Y-m-d'),
            'description' => 'فاتورة اختبارية',
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.fee-invoices.store'), $data);

        $response->assertRedirect(route('admin.fee-invoices.index'));
        $this->assertDatabaseHas('fee_invoices', [
            'student_id' => $this->student->id,
            'amount' => 1500,
            'status' => 'unpaid',
        ]);
    }

    public function test_admin_cannot_delete_invoice_with_receipts(): void
    {
        $invoice = FeeInvoice::factory()->create([
            'student_id' => $this->student->id,
            'fee_type_id' => $this->feeType->id,
        ]);

        Receipt::factory()->create([
            'student_id' => $this->student->id,
            'fee_invoice_id' => $invoice->id,
        ]);

        $response = $this->actingAs($this->admin)->delete(route('admin.fee-invoices.destroy', $invoice));

        // يجب أن يمنع الحذف ويعيد التوجيه مع رسالة خطأ
        $response->assertRedirect();
        $this->assertDatabaseHas('fee_invoices', ['id' => $invoice->id]);
    }

    public function test_admin_can_delete_invoice_without_receipts(): void
    {
        $invoice = FeeInvoice::factory()->create([
            'student_id' => $this->student->id,
            'fee_type_id' => $this->feeType->id,
        ]);

        $response = $this->actingAs($this->admin)->delete(route('admin.fee-invoices.destroy', $invoice));

        $response->assertRedirect(route('admin.fee-invoices.index'));
        $this->assertDatabaseMissing('fee_invoices', ['id' => $invoice->id]);
    }
}
