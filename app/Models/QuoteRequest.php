<?php

namespace App\Models;

use App\Enums\QuoteRequestStatus;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class QuoteRequest extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'product_id', 'token', 'customer_name', 'customer_email', 'customer_phone',
        'occasion', 'guest_count', 'tier_count', 'budget', 'delivery_date', 'notes',
        'status', 'quoted_price', 'admin_notes',
    ];

    protected $casts = [
        'status' => QuoteRequestStatus::class,
        'delivery_date' => 'date',
        'budget' => 'decimal:2',
        'quoted_price' => 'decimal:2',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('inspiration_images');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}