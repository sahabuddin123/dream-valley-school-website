<div style="font-family: Arial, Helvetica, sans-serif; color: #333;">
    <h2>Application {{ ucfirst($status) }}</h2>

    <p>Dear {{ $admission->first_name }},</p>

    @if($status === 'accepted')
        <p>Congratulations! Your application for <strong>{{ $admission->class ?? 'the selected class' }}</strong> has been <strong>accepted</strong>.</p>
        <p>We will contact you soon with enrollment details.</p>
    @elseif($status === 'rejected')
        <p>We regret to inform you that your application for <strong>{{ $admission->class ?? 'the selected class' }}</strong> has been <strong>rejected</strong>.</p>
        @if(!empty($reason))
            <p><strong>Reason:</strong> {{ $reason }}</p>
        @endif
    @else
        <p>Your application status has been updated to <strong>{{ ucfirst($status) }}</strong>.</p>
    @endif

    <p>If you have questions, reply to this email or contact our office.</p>

    <p>Regards,<br>The Admissions Team</p>
</div>