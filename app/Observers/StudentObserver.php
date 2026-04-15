<?php

namespace App\Observers;

use App\Events\StudentEnrolled;
use App\Models\Student;

class StudentObserver
{
    public function created(Student $student): void
    {
        event(new StudentEnrolled($student));
    }
}
