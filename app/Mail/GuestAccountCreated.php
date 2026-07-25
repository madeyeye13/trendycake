<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class GuestAccountCreated extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $customerName,
        public string $email,
        public string $temporaryPassword,
    ) {}

    public function build()
    {
        return $this->subject('Your Trendy Cake Affairs Account')
            ->view('emails.guest-account-created');
    }
}