<?php

namespace App\Http\Controllers;

use App\Mail\CourseInquirySubmitted;
use App\Models\Course;
use App\Models\CourseInquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class CourseInquiryController extends Controller
{
    public function store(Request $request, Course $course): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'message' => ['required', 'string', 'max:4000'],
        ]);

        $inquiry = CourseInquiry::create([
            ...$data,
            'course_id' => $course->id,
        ]);

        Mail::to(config('mail.from.address', config('mail.username')))
            ->send(new CourseInquirySubmitted($inquiry));

        return back()->with('status', 'Thanks for your interest! We will contact you about this course.');
    }
}
