<?php

namespace App\Services;

use App\Enums\ReviewStatus;
use App\Mail\NewReviewSubmitted;
use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\Support\Facades\Mail;

class ProductReviewService
{
    public function getApproved(Product $product)
    {
        return $product->approvedReviews()->latest()->get();
    }

    public function submit(Product $product, array $data): ProductReview
    {
        $review = ProductReview::create([
            'product_id' => $product->id,
            'customer_name' => $data['customer_name'],
            'customer_email' => $data['customer_email'] ?? null,
            'rating' => $data['rating'],
            'comment' => $data['comment'] ?? null,
            'is_verified_purchase' => false,
            'status' => ReviewStatus::Pending->value,
        ]);

        Mail::to(config('mail.admin_notification_address', 'admin@trendycakeaffairs.com'))
            ->queue(new NewReviewSubmitted($review));

        return $review;
    }
}