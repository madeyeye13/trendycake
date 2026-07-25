<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class EmailVerificationCodeMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public string $code, public string $name) {}

    public function build()
    {
        return $this->subject('Verify Your Email — Trendy Cake Affairs')
            ->view('emails.verification-code')
            ->with(['purpose' => 'verify your email', 'code' => $this->code, 'name' => $this->name]);
    }
}