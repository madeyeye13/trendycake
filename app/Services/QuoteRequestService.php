<?php

namespace App\Services;

use App\Enums\QuoteRequestStatus;
use App\Mail\NewQuoteRequestSubmitted;
use App\Models\Product;
use App\Models\QuoteRequest;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Request as RequestFacade;

class QuoteRequestService
{
    public function submit(Product $product, array $data, array $inspirationImages = []): QuoteRequest
    {
        $quoteRequest = QuoteRequest::create([
            'product_id' => $product->id,
            'token' => RequestFacade::cookie('guest_token'),
            'customer_name' => $data['customer_name'] ?? null,
            'customer_email' => $data['customer_email'] ?? null,
            'customer_phone' => $data['customer_phone'] ?? null,
            'occasion' => $data['occasion'] ?? null,
            'guest_count' => $data['guest_count'] ?? null,
            'tier_count' => $data['tier_count'] ?? null,
            'budget' => $data['budget'] ?? null,
            'delivery_date' => $data['delivery_date'] ?? null,
            'notes' => $data['notes'] ?? null,
            'status' => QuoteRequestStatus::Pending->value,
        ]);

        foreach ($inspirationImages as $image) {
            $quoteRequest->addMedia($image->getRealPath())
                ->usingFileName($image->getClientOriginalName())
                ->toMediaCollection('inspiration_images');
        }

        Mail::to(config('mail.admin_notification_address'))
            ->queue(new NewQuoteRequestSubmitted($quoteRequest));

        return $quoteRequest;
    }
}