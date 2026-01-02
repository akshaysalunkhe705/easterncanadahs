<?php

namespace App\Http\Controllers;

use App\Models\Course;

class HomeController extends Controller
{
    public function index()
    {
       

        $featuredCourses = Course::active()
            ->orderBy('display_order')
            ->take(6)
            ->get();

        return view('home', [
        
            'featuredCourses' => $featuredCourses,
        ]);
    }
}
