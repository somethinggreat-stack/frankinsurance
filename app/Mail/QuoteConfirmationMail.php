<?php

namespace App\Mail;

use App\Models\QuoteSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class QuoteConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public QuoteSubmission $submission)
    {
    }

    public function build()
    {
        $name = $this->submission->full_name ?: 'there';

        return $this
            ->subject("Thank you, {$name} — your Farmers® quote request is in ✅")
            ->view('emails.quote-confirmation')
            ->with(['submission' => $this->submission]);
    }
}
