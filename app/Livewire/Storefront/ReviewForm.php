<?php

namespace App\Livewire\Storefront;

use App\Models\Product;
use App\Services\ProductReviewService;
use Livewire\Component;

class ReviewForm extends Component
{
    public Product $product;

    public string $customer_name = '';
    public string $customer_email = '';
    public int $rating = 0;
    public string $comment = '';
    public bool $submitted = false;

    public function mount(Product $product)
    {
        $this->product = $product;
    }

    public function setRating(int $value)
    {
        $this->rating = $value;
    }

    protected function rules(): array
    {
        return [
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['nullable', 'email'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function submit()
    {
        $this->validate();

        app(ProductReviewService::class)->submit($this->product, [
            'customer_name' => $this->customer_name,
            'customer_email' => $this->customer_email ?: null,
            'rating' => $this->rating,
            'comment' => $this->comment ?: null,
        ]);

        $this->reset(['customer_name', 'customer_email', 'rating', 'comment']);
        $this->submitted = true;

        $this->dispatch('toast-now', type: 'success', message: 'Thank you! Your review has been submitted for approval.');
    }

    public function render()
    {
        return view('livewire.storefront.review-form');
    }
}