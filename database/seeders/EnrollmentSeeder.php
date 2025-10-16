<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\Course;

class EnrollmentSeeder extends Seeder
{
    public function run()
    {
        $students = Student::all();
        $courses = Course::all();

        foreach ($students as $student) {
            // enroll each student in 1–4 random courses
            $selected = $courses->random(rand(1,4))->pluck('id')->toArray();
            foreach ($selected as $courseId) {
                $student->courses()->attach($courseId, [
                    'enrolled_at' => now()->subDays(rand(0, 365))
                ]);
            }
        }
    }
}
