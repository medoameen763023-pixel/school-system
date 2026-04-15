<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\Student;
use App\Models\ParentAccount;
use App\Models\Section;
use App\Models\User;

echo "=== DATABASE SEEDING VERIFICATION ===" . PHP_EOL;

echo "Total Users: " . User::count() . PHP_EOL;
echo "Total Teachers: " . Teacher::count() . PHP_EOL;
echo "Total Students: " . Student::count() . PHP_EOL;
echo "Total Parents: " . ParentAccount::count() . PHP_EOL;
echo "Total Classes: " . SchoolClass::count() . PHP_EOL;
echo "Total Sections: " . Section::count() . PHP_EOL;
echo "Total Subjects: " . Subject::count() . PHP_EOL;
