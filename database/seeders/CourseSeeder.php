<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Program;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
      

        $courses = [
            [
                'name' => 'English Language Arts 11',
                'slug' => 'english-language-arts-11',
                'course_code' => 'ELA11',
                'duration' => 'Semester',
                'course_type' => 'General',
                'description' => 'Advanced English course focusing on literature, composition, and critical analysis.',
                'prerequisite' => 'English Language Arts 10',
                'display_order' => 1,
                'is_active' => true,
            ],
            [
               
                'name' => 'Mathematics 11',
                'slug' => 'mathematics-11',
                'course_code' => 'MATH11',
                'duration' => 'Semester',
                'course_type' => 'General',
                'description' => 'Algebra, geometry, and trigonometry for secondary students.',
                'prerequisite' => 'Mathematics 10',
                'display_order' => 2,
                'is_active' => true,
            ],
            [
               
                'name' => 'Biology 11',
                'slug' => 'biology-11',
                'course_code' => 'BIO11',
                'duration' => 'Semester',
                'course_type' => 'General',
                'description' => 'Cell biology, genetics, and ecosystems.',
                'prerequisite' => 'Biology 10',
                'display_order' => 3,
                'is_active' => true,
            ],
            [
               
                'name' => 'Chemistry 11',
                'slug' => 'chemistry-11',
                'course_code' => 'CHEM11',
                'duration' => 'Semester',
                'course_type' => 'General',
                'description' => 'Chemical reactions, bonding, and atomic structure.',
                'prerequisite' => 'Chemistry 10',
                'display_order' => 4,
                'is_active' => true,
            ],
            [
           
                'name' => 'IB English Language and Literature HL',
                'slug' => 'ib-english-hl',
                'course_code' => 'IBENG-HL',
                'duration' => '1 Year',
                'course_type' => 'University Preparation',
                'description' => 'Advanced IB course in English literature and language analysis.',
                'prerequisite' => 'Strong English background',
                'display_order' => 1,
                'is_active' => true,
            ],
            [
                
                'name' => 'IB Mathematics HL',
                'slug' => 'ib-mathematics-hl',
                'course_code' => 'IBMATH-HL',
                'duration' => '1 Year',
                'course_type' => 'University Preparation',
                'description' => 'Higher level mathematics for advanced students.',
                'prerequisite' => 'Advanced Mathematics 11',
                'display_order' => 2,
                'is_active' => true,
            ],
            [
               
                'name' => 'AP Calculus AB',
                'slug' => 'ap-calculus-ab',
                'course_code' => 'APCALC-AB',
                'duration' => 'Semester',
                'course_type' => 'University Preparation',
                'description' => 'College-level calculus covering functions, limits, derivatives, and integrals.',
                'prerequisite' => 'Pre-Calculus',
                'display_order' => 1,
                'is_active' => true,
            ],
            [
               
                'name' => 'AP English Language and Composition',
                'slug' => 'ap-english-lang',
                'course_code' => 'APEN-LANG',
                'duration' => 'Semester',
                'course_type' => 'University Preparation',
                'description' => 'Rhetorical analysis and argumentative writing at college level.',
                'prerequisite' => 'English 10',
                'display_order' => 2,
                'is_active' => true,
            ],
            [
                
                'name' => 'Information Technology Fundamentals',
                'slug' => 'it-fundamentals',
                'course_code' => 'ITF101',
                'duration' => '1 Year',
                'course_type' => 'General',
                'description' => 'Introduction to computer hardware, software, networking, and cybersecurity.',
                'prerequisite' => 'None',
                'display_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Business Management Essentials',
                'slug' => 'business-management',
                'course_code' => 'BUS101',
                'duration' => '1 Year',
                'course_type' => 'General',
                'description' => 'Principles of business management, operations, and entrepreneurship.',
                'prerequisite' => 'None',
                'display_order' => 2,
                'is_active' => true,
            ],
        ];

        foreach ($courses as $course) {
            Course::create($course);
        }
    }
}
