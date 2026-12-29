<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\JobApplication;

class InterviewScheduled extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /** @var JobApplication */
    public $application;

    public $location;
    public $notes;

    /**
     * Create a new message instance.
     */
    public function __construct(JobApplication $application, $location = null, $notes = null)
    {
        $this->application = $application;
        $this->location = $location;
        $this->notes = $notes;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        $subject = 'Interview Scheduled for ' . ($this->application->careerJob->title ?? 'Your Application');
        return $this->subject($subject)
                    ->view('emails.interview_scheduled')
                    ->with([
                        'application' => $this->application,
                        'location' => $this->location,
                        'notes' => $this->notes,
                    ]);
    }
}
