<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactInquiry;
use App\Models\Course;
use App\Models\CourseInquiry;
use App\Models\Program;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'courseCount' => Course::count(),
            'contactCount' => ContactInquiry::count(),
            'courseInquiryCount' => CourseInquiry::count(),
            'recentContactInquiries' => ContactInquiry::latest()->take(5)->get(),
            'recentCourseInquiries' => CourseInquiry::with('course')->latest()->take(5)->get(),
        ]);
    }
}
