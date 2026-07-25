<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderCancelledAdminMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order, public array $refundOutcome) {}

    public function build()
    {
        return $this->subject("Order Cancelled — {$this->order->order_number}")
            ->view('emails.order-cancelled-admin');
    }
}