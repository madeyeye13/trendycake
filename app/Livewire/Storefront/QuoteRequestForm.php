<?php

namespace App\Livewire\Storefront;

use App\Models\Product;
use App\Services\QuoteRequestService;
use Livewire\Component;
use Livewire\WithFileUploads;

class QuoteRequestForm extends Component
{
    use WithFileUploads;

    public Product $product;

    public string $customer_name = '';
    public string $customer_email = '';
    public string $customer_phone = '';
    public string $occasion = '';
    public ?int $guest_count = null;
    public ?int $tier_count = null;
    public ?float $budget = null;
    public string $delivery_date = '';
    public string $notes = '';
    public array $inspirationImages = [];

    public bool $submitted = false;

    public function mount(Product $product)
    {
        $this->product = $product;
    }

    protected function rules(): array
    {
        return [
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'email'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'occasion' => ['nullable', 'string', 'max:255'],
            'guest_count' => ['nullable', 'integer', 'min:1'],
            'tier_count' => ['nullable', 'integer', 'min:1'],
            'budget' => ['nullable', 'numeric', 'min:0'],
            'delivery_date' => ['nullable', 'date', 'after_or_equal:today'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'inspirationImages.*' => ['nullable', 'image', 'max:4096'],
        ];
    }

    public function submit()
    {
        $this->validate();

        app(QuoteRequestService::class)->submit($this->product, [
            'customer_name' => $this->customer_name,
            'customer_email' => $this->customer_email,
            'customer_phone' => $this->customer_phone,
            'occasion' => $this->occasion ?: null,
            'guest_count' => $this->guest_count,
            'tier_count' => $this->tier_count,
            'budget' => $this->budget,
            'delivery_date' => $this->delivery_date ?: null,
            'notes' => $this->notes ?: null,
        ], $this->inspirationImages);

        $this->reset([
            'customer_name', 'customer_email', 'customer_phone', 'occasion',
            'guest_count', 'tier_count', 'budget', 'delivery_date', 'notes', 'inspirationImages',
        ]);

        $this->submitted = true;
    }

    public function render()
    {
        return view('livewire.storefront.quote-request-form');
    }
}