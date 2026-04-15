<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$teacherIds = DB::table('teacher_subjects')->select('teacher_id')->distinct()->pluck('teacher_id');

$allAssignments = DB::table('teacher_subjects')
    ->join('teachers', 'teacher_subjects.teacher_id', '=', 'teachers.id')
    ->join('subjects', 'teacher_subjects.subject_id', '=', 'subjects.id')
    ->join('classes', 'teacher_subjects.class_id', '=', 'classes.id')
    ->join('sections', 'teacher_subjects.section_id', '=', 'sections.id')
    ->select(
        'teacher_subjects.id',
        'teacher_subjects.teacher_id',
        'teachers.full_name_ar as teacher_name_ar',
        'teachers.full_name_en as teacher_name_en',
        'subjects.name_ar as subject_name_ar',
        'subjects.name_en as subject_name_en',
        'classes.name_ar as class_name_ar',
        'classes.name_en as class_name_en',
        'sections.section_name',
        'teacher_subjects.created_at'
    )
    ->whereIn('teacher_subjects.teacher_id', $teacherIds)
    ->orderBy('teachers.full_name_ar', 'asc')
    ->orderBy('teacher_subjects.created_at', 'desc')
    ->get();

$grouped = $allAssignments->groupBy(function($item) {
    return $item->teacher_name_ar . '|' . $item->teacher_name_en;
});

foreach ($grouped as $teacherName => $assignments) {
    echo $teacherName . ": " . count($assignments) . " assignments\n";
}
