<?php

namespace App\Mail;

use App\Models\CourseInquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CourseInquirySubmitted extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public CourseInquiry $inquiry)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Course Inquiry: ' . $this->inquiry->course->name,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.course-inquiry',
        );
    }
}
