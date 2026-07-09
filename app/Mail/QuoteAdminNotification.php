<?php

namespace App\Mail;

use App\Models\QuoteSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class QuoteAdminNotification extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public QuoteSubmission $submission)
    {
    }

    public function build()
    {
        $s = $this->submission;
        $name = $s->full_name ?: 'Website visitor';
        $coverage = $s->coverageLabel();

        $mail = $this
            ->subject("🔔 New Quote Request — {$name}" . ($coverage !== '—' ? " ({$coverage})" : ''))
            ->view('emails.quote-admin')
            ->with(['submission' => $s]);

        if ($s->email) {
            $mail->replyTo($s->email, $name);
        }

        // Attach the uploaded declaration pages, if any, so Frank has them in-inbox.
        if ($s->declaration_path && Storage::disk('local')->exists($s->declaration_path)) {
            $mail->attach(Storage::disk('local')->path($s->declaration_path), [
                'as' => $s->declaration_name ?: 'declaration-pages',
            ]);
        }

        return $mail;
    }
}
