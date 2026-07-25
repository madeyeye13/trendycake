<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PasswordResetCodeMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public string $code, public string $name) {}

    public function build()
    {
        return $this->subject('Reset Your Password — Trendy Cake Affairs')
            ->view('emails.verification-code')
            ->with(['purpose' => 'reset your password', 'code' => $this->code, 'name' => $this->name]);
    }
}