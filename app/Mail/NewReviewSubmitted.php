<?php

namespace App\Mail;

use App\Models\ProductReview;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewReviewSubmitted extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public ProductReview $review) {}

    public function build()
    {
        return $this->subject('New Product Review Awaiting Approval')
            ->view('emails.new-review-submitted');
    }
}