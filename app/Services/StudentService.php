<?php

namespace App\Services;

use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class StudentService
{
    /**
     * Create a new student with associated user account.
     */
    public function create(array $data): Student
    {
        return DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['first_name_en'] . ' ' . $data['last_name_en'],
                'username' => $data['username'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => 'student',
                'full_name_ar' => $data['first_name_ar'] . ' ' . $data['last_name_ar'],
                'full_name_en' => $data['first_name_en'] . ' ' . $data['last_name_en'],
                'status' => 'active',
            ]);

            $user->assignRole('student');

            return Student::create([
                'user_id' => $user->id,
                'student_id' => $data['student_id'],
                'full_name_ar' => $data['first_name_ar'] . ' ' . $data['last_name_ar'],
                'full_name_en' => $data['first_name_en'] . ' ' . $data['last_name_en'],
                'class_id' => $data['class_id'],
                'section_id' => $data['section_id'],
                'date_of_birth' => $data['date_of_birth'],
                'gender' => $data['gender'],
                'parent_name' => $data['parent_name'] ?? null,
                'parent_phone' => $data['parent_phone'] ?? null,
                'address' => $data['address'] ?? null,
                'status' => 'active',
            ]);
        });
    }

    /**
     * Update an existing student and their user account.
     */
    public function update(Student $student, array $data): Student
    {
        return DB::transaction(function () use ($student, $data) {
            $user = $student->user;
            if ($user) {
                $user->update([
                    'name' => $data['first_name_en'] . ' ' . $data['last_name_en'],
                    'email' => $data['email'],
                    'full_name_ar' => $data['first_name_ar'] . ' ' . $data['last_name_ar'],
                    'full_name_en' => $data['first_name_en'] . ' ' . $data['last_name_en'],
                ]);

                if (!empty($data['password'])) {
                    $user->update(['password' => Hash::make($data['password'])]);
                }
            }

            $student->update([
                'student_id' => $data['student_id'],
                'full_name_ar' => $data['first_name_ar'] . ' ' . $data['last_name_ar'],
                'full_name_en' => $data['first_name_en'] . ' ' . $data['last_name_en'],
                'class_id' => $data['class_id'],
                'section_id' => $data['section_id'],
                'date_of_birth' => $data['date_of_birth'],
                'gender' => $data['gender'],
                'parent_name' => $data['parent_name'] ?? null,
                'parent_phone' => $data['parent_phone'] ?? null,
                'address' => $data['address'] ?? null,
            ]);

            return $student->fresh();
        });
    }

    /**
     * Delete a student and their user account.
     */
    public function delete(Student $student): bool
    {
        return DB::transaction(function () use ($student) {
            $user = $student->user;
            $student->delete();
            if ($user) $user->delete();
            return true;
        });
    }

    /**
     * Get attendance statistics for a student.
     */
    public function getAttendanceStats(Student $student, ?string $fromDate = null, ?string $toDate = null): array
    {
        $query = $student->attendance();

        if ($fromDate) $query->where('date', '>=', $fromDate);
        if ($toDate) $query->where('date', '<=', $toDate);

        $total = $query->count();
        $present = (clone $query)->where('status', 'present')->count();
        $absent = (clone $query)->where('status', 'absent')->count();
        $late = (clone $query)->where('status', 'late')->count();

        return [
            'total' => $total,
            'present' => $present,
            'absent' => $absent,
            'late' => $late,
            'attendance_rate' => $total > 0 ? round(($present / $total) * 100, 1) : 0,
        ];
    }
}
