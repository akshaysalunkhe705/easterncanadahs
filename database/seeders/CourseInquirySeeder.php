<?php

namespace Database\Seeders;

use App\Models\CourseInquiry;
use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseInquirySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courses = Course::all();

        $inquiries = [
            [
                'course_id' => $courses->where('code', 'ELA11')->first()?->id ?? $courses->first()->id,
                'name' => 'Emily Davis',
                'email' => 'emily@example.com',
                'phone' => '555-0201',
                'message' => 'I am very interested in the English Language Arts 11 course. Could you tell me about the assignments and grading criteria?',
            ],
            [
                'course_id' => $courses->where('code', 'IBMATH-HL')->first()?->id ?? $courses->skip(1)->first()->id,
                'name' => 'David Wilson',
                'email' => 'david@example.com',
                'phone' => '555-0202',
                'message' => 'I am considering the IB Mathematics HL course. What are the prerequisites and expected time commitment?',
            ],
            [
                'course_id' => $courses->where('code', 'APCALC-AB')->first()?->id ?? $courses->skip(2)->first()->id,
                'name' => 'Jessica Martinez',
                'email' => 'jessica@example.com',
                'phone' => '555-0203',
                'message' => 'Is the AP Calculus AB course available in the upcoming semester? I need to enroll for my university applications.',
            ],
        ];

        foreach ($inquiries as $inquiry) {
            CourseInquiry::create($inquiry);
        }
    }
}
