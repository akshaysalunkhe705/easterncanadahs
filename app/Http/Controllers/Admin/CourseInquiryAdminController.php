<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourseInquiry;
use Illuminate\View\View;

class CourseInquiryAdminController extends Controller
{
    public function index(): View
    {
        return view('admin.inquiries.course.index', [
            'inquiries' => CourseInquiry::with('course')->latest()->paginate(20),
        ]);
    }

    public function show(CourseInquiry $inquiry): View
    {
        $inquiry->load('course');

        return view('admin.inquiries.course.show', [
            'inquiry' => $inquiry,
        ]);
    }

    public function destroy(CourseInquiry $inquiry)
    {
        $inquiry->delete();

        return redirect()->route('admin.inquiries.course.index')->with('status', 'Inquiry deleted.');
    }
}
