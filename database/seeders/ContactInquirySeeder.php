<?php

namespace Database\Seeders;

use App\Models\ContactInquiry;
use Illuminate\Database\Seeder;

class ContactInquirySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $inquiries = [
            [
                'name' => 'John Smith',
                'email' => 'john@example.com',
                'phone' => '555-0101',
                'subject' => 'Inquiry about admission',
                'message' => 'Hello, I am interested in learning more about your Secondary School program. Could you provide information about the admission process and requirements?',
            ],
            [
                'name' => 'Sarah Johnson',
                'email' => 'sarah@example.com',
                'phone' => '555-0102',
                'subject' => 'IB Program Questions',
                'message' => 'I have some questions about your International Baccalaureate program. Specifically, I would like to know more about the curriculum and career outcomes.',
            ],
            [
                'name' => 'Michael Chen',
                'email' => 'michael@example.com',
                'phone' => '555-0103',
                'subject' => 'Scholarship opportunities',
                'message' => 'Are there any scholarship programs available for students with strong academic records? I would like to discuss potential funding opportunities.',
            ],
        ];

        foreach ($inquiries as $inquiry) {
            ContactInquiry::create($inquiry);
        }
    }
}
