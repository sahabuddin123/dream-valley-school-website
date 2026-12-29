<div style="font-family: Arial, Helvetica, sans-serif; color: #333;">
    <h2>Interview Scheduled</h2>

    <p>Dear {{ $application->name }},</p>

    <p>Thank you for applying for the position of <strong>{{ $application->careerJob->title ?? 'the position' }}</strong>.</p>

    <p>We are pleased to inform you that an interview has been scheduled.</p>

    <ul>
        <li><strong>Date:</strong> {{ optional($application->interview_date)->format('F j, Y') ?? 'TBD' }}</li>
        <li><strong>Time:</strong> {{ optional($application->interview_date)->format('g:i A') ?? 'TBD' }}</li>
        @if(!empty($location))
            <li><strong>Location / Link:</strong> {{ $location }}</li>
        @endif
    </ul>

    @if(!empty($notes))
        <p><strong>Notes:</strong><br>{{ $notes }}</p>
    @endif

    <p>Please reply to this email if you have any questions or need to reschedule.</p>

    <p>Best regards,<br>
    The HR Team</p>

    <hr>
    <small style="color:#777;">This is an automated message from {{ config('app.name') }}.</small>
</div>