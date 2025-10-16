<?php

namespace App\Http\Controllers;

use App\Models\Course;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::withCount('students')->paginate(10);
        return view('courses.index', compact('courses'));
    }
}
