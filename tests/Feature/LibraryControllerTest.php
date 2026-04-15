<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Book;
use App\Models\BookBorrowing;
use App\Models\Student;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Subject;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LibraryControllerTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected Subject $subject;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->subject = Subject::factory()->create();
    }

    public function test_admin_can_view_library_index(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.library.index'));

        $response->assertStatus(200);
    }

    public function test_admin_can_view_create_book_form(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.library.create'));

        $response->assertStatus(200);
    }

    public function test_admin_can_store_new_book(): void
    {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.library.store'), [
                'title_ar' => 'كتاب الرياضيات',
                'title_en' => 'Math Book',
                'author' => 'أحمد محمد',
                'isbn' => '978-3-16-148410-0',
                'category' => 'book',
                'subject_id' => $this->subject->id,
                'total_copies' => 5,
            ]);

        $response->assertRedirect(route('admin.library.index'));

        $this->assertDatabaseHas('books', [
            'title_ar' => 'كتاب الرياضيات',
            'total_copies' => 5,
            'available_copies' => 5,
        ]);
    }

    public function test_admin_can_delete_book_without_borrowings(): void
    {
        $book = Book::create([
            'title_ar' => 'كتاب للحذف',
            'title_en' => 'Book to Delete',
            'author' => 'Author',
            'isbn' => '000-0-00-000000-0',
            'category' => 'book',
            'subject_id' => $this->subject->id,
            'total_copies' => 1,
            'available_copies' => 1,
            'added_by' => $this->admin->id,
            'file_path' => '',
        ]);

        $response = $this->actingAs($this->admin)
            ->delete('/admin/library/' . $book->id);

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('books', ['id' => $book->id]);
    }

    public function test_admin_cannot_delete_book_with_active_borrowings(): void
    {
        $class = SchoolClass::factory()->create();
        $section = Section::factory()->create(['class_id' => $class->id]);

        $studentUser = User::factory()->create(['role' => 'student']);
        $student = Student::factory()->create([
            'user_id' => $studentUser->id,
            'class_id' => $class->id,
            'section_id' => $section->id,
        ]);

        $book = Book::create([
            'title_ar' => 'كتاب مستعار',
            'title_en' => 'Borrowed Book',
            'author' => 'Author',
            'isbn' => '111-1-11-111111-1',
            'category' => 'book',
            'subject_id' => $this->subject->id,
            'total_copies' => 1,
            'available_copies' => 0,
            'added_by' => $this->admin->id,
            'file_path' => '',
        ]);

        BookBorrowing::create([
            'book_id' => $book->id,
            'student_id' => $student->id,
            'borrow_date' => today(),
            'due_date' => today()->addDays(14),
            'status' => 'borrowed',
            'issued_by' => $this->admin->id,
        ]);

        $response = $this->actingAs($this->admin)
            ->delete('/admin/library/' . $book->id);

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('books', ['id' => $book->id]);
    }

    public function test_admin_can_borrow_book(): void
    {
        $class = SchoolClass::factory()->create();
        $section = Section::factory()->create(['class_id' => $class->id]);

        $studentUser = User::factory()->create(['role' => 'student']);
        $student = Student::factory()->create([
            'user_id' => $studentUser->id,
            'class_id' => $class->id,
            'section_id' => $section->id,
        ]);

        $book = Book::create([
            'title_ar' => 'كتاب للاستعارة',
            'title_en' => 'Book to Borrow',
            'author' => 'Author',
            'isbn' => '222-2-22-222222-2',
            'category' => 'book',
            'subject_id' => $this->subject->id,
            'total_copies' => 3,
            'available_copies' => 3,
            'added_by' => $this->admin->id,
            'file_path' => '',
        ]);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.library.borrow'), [
                'book_id' => $book->id,
                'student_id' => $student->id,
                'due_date' => today()->addDays(14)->format('Y-m-d'),
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('book_borrowings', [
            'book_id' => $book->id,
            'student_id' => $student->id,
            'status' => 'borrowed',
        ]);

        $book->refresh();
        $this->assertEquals(2, $book->available_copies);
    }

    public function test_cannot_borrow_book_with_no_copies(): void
    {
        $class = SchoolClass::factory()->create();
        $section = Section::factory()->create(['class_id' => $class->id]);

        $studentUser = User::factory()->create(['role' => 'student']);
        $student = Student::factory()->create([
            'user_id' => $studentUser->id,
            'class_id' => $class->id,
            'section_id' => $section->id,
        ]);

        $book = Book::create([
            'title_ar' => 'كتاب منفد',
            'title_en' => 'No Copies',
            'author' => 'Author',
            'isbn' => '333-3-33-333333-3',
            'category' => 'book',
            'subject_id' => $this->subject->id,
            'total_copies' => 1,
            'available_copies' => 0,
            'added_by' => $this->admin->id,
            'file_path' => '',
        ]);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.library.borrow'), [
                'book_id' => $book->id,
                'student_id' => $student->id,
                'due_date' => today()->addDays(14)->format('Y-m-d'),
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
    }

    public function test_admin_can_return_book(): void
    {
        $class = SchoolClass::factory()->create();
        $section = Section::factory()->create(['class_id' => $class->id]);

        $studentUser = User::factory()->create(['role' => 'student']);
        $student = Student::factory()->create([
            'user_id' => $studentUser->id,
            'class_id' => $class->id,
            'section_id' => $section->id,
        ]);

        $book = Book::create([
            'title_ar' => 'كتاب للإرجاع',
            'title_en' => 'Book to Return',
            'author' => 'Author',
            'isbn' => '444-4-44-444444-4',
            'category' => 'book',
            'subject_id' => $this->subject->id,
            'total_copies' => 3,
            'available_copies' => 2,
            'added_by' => $this->admin->id,
            'file_path' => '',
        ]);

        $borrowing = BookBorrowing::create([
            'book_id' => $book->id,
            'student_id' => $student->id,
            'borrow_date' => today()->subDays(7),
            'due_date' => today()->addDays(7),
            'status' => 'borrowed',
            'issued_by' => $this->admin->id,
        ]);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.library.return'), [
                'borrowing_id' => $borrowing->id,
            ]);

        $response->assertRedirect();

        $borrowing->refresh();
        $this->assertEquals('returned', $borrowing->status);

        $book->refresh();
        $this->assertEquals(3, $book->available_copies);
    }

    public function test_guest_cannot_access_library(): void
    {
        $response = $this->get(route('admin.library.index'));
        $response->assertRedirect(route('login'));
    }
}
