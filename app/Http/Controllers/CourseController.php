<?php

namespace App\Http\Controllers;

use App\Models\Course;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::latest()->paginate(9);

        return view('courses.index', [
            'courses' => $courses,
        ]);
    }

    public function show(Course $course)
    {
       

        return view('courses.show', [
            'course' => $course,
        ]);
    }
}
