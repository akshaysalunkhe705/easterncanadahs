<div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; background-color: #f9fafb; padding: 20px; border-radius: 8px;">
    <h1 style="color: #1f2937; margin-bottom: 20px;">New Course Inquiry</h1>
    
    <div style="background-color: white; padding: 20px; border-radius: 6px; margin-bottom: 20px;">
        <p style="margin: 0 0 15px 0;"><strong>Course:</strong> {{ $inquiry->course->name }}</p>
        
        <hr style="border: none; border-top: 1px solid #e5e7eb; margin: 20px 0;">
        
        <p style="margin: 0 0 15px 0;"><strong>From:</strong> {{ $inquiry->name }}</p>
        <p style="margin: 0 0 15px 0;"><strong>Email:</strong> <a href="mailto:{{ $inquiry->email }}">{{ $inquiry->email }}</a></p>
        
        @if ($inquiry->phone)
            <p style="margin: 0 0 15px 0;"><strong>Phone:</strong> {{ $inquiry->phone }}</p>
        @endif
        
        <hr style="border: none; border-top: 1px solid #e5e7eb; margin: 20px 0;">
        
        <div style="color: #374151; line-height: 1.6;">
            <h3 style="color: #1f2937; margin-top: 0;">Message:</h3>
            {!! nl2br(e($inquiry->message)) !!}
        </div>
    </div>
    
    <div style="text-align: center; color: #6b7280; font-size: 12px; margin-top: 20px;">
        <p>Sent on {{ $inquiry->created_at->format('M d, Y H:i') }}</p>
    </div>
</div>
