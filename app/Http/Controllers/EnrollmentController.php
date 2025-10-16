<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;

class EnrollmentController extends Controller
{
    public function index()
    {
        // we want enrollments with student and course
        $enrollments = Enrollment::with(['student','course'])->paginate(15);
        return view('enrollments.index', compact('enrollments'));
    }
}
