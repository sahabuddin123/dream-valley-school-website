<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Admission;

class AdmissionStatusChanged extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $admission;
    public $status;
    public $reason;

    /**
     * Create a new message instance.
     */
    public function __construct(Admission $admission, string $status, $reason = null)
    {
        $this->admission = $admission;
        $this->status = $status;
        $this->reason = $reason;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        $subject = 'Application ' . ucfirst($this->status) . ' - ' . ($this->admission->first_name . ' ' . $this->admission->last_name);
        return $this->subject($subject)
                    ->view('emails.admission_status_changed')
                    ->with([
                        'admission' => $this->admission,
                        'status' => $this->status,
                        'reason' => $this->reason,
                    ]);
    }
}
