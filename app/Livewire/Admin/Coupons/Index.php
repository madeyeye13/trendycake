<?php

namespace App\Livewire\Admin\Coupons;

use App\Models\Coupon;
use App\Services\CouponAdminService;
use Livewire\Attributes\Layout;
use Livewire\Component;

class Index extends Component
{
    public string $search = '';
    public string $statusFilter = 'all';
    public bool $showTrashed = false;

    public bool $showPanel = false;
    public ?int $editingId = null;

    public string $code = '';
    public string $discount_type = 'fixed';
    public ?float $discount_value = null;
    public ?float $min_order_amount = null;
    public ?int $usage_limit = null;
    public ?int $per_customer_limit = null;
    public string $expires_at = '';
    public bool $is_active = true;

    public bool $showDeleteModal = false;
    public ?int $deleteTargetId = null;

    protected function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:50'],
            'discount_type' => ['required', 'in:fixed,percentage'],
            'discount_value' => ['required', 'numeric', 'min:0'],
            'min_order_amount' => ['nullable', 'numeric', 'min:0'],
            'usage_limit' => ['nullable', 'integer', 'min:1'],
            'per_customer_limit' => ['nullable', 'integer', 'min:1'],
            'expires_at' => ['nullable', 'date'],
            'is_active' => ['boolean'],
        ];
    }

    public function getCouponsProperty()
    {
        return app(CouponAdminService::class)->getList($this->search ?: null, $this->statusFilter, $this->showTrashed);
    }

    public function openCreate()
    {
        $this->resetForm();
        $this->code = app(CouponAdminService::class)->generateRandomCode();
        $this->showPanel = true;
    }

    public function openEdit(int $id)
    {
        $coupon = Coupon::findOrFail($id);

        $this->editingId = $coupon->id;
        $this->code = $coupon->code;
        $this->discount_type = $coupon->discount_type;
        $this->discount_value = $coupon->discount_value;
        $this->min_order_amount = $coupon->min_order_amount;
        $this->usage_limit = $coupon->usage_limit;
        $this->per_customer_limit = $coupon->per_customer_limit;
        $this->expires_at = $coupon->expires_at?->format('Y-m-d') ?? '';
        $this->is_active = $coupon->is_active;

        $this->showPanel = true;
    }

    public function closePanel()
    {
        $this->showPanel = false;
        $this->resetForm();
    }

    protected function resetForm()
    {
        $this->reset([
            'editingId', 'code', 'discount_value', 'min_order_amount',
            'usage_limit', 'per_customer_limit', 'expires_at',
        ]);
        $this->discount_type = 'fixed';
        $this->is_active = true;
        $this->resetErrorBag();
    }

    public function save()
    {
        $this->validate();

        $service = app(CouponAdminService::class);

        $data = [
            'code' => $this->code,
            'discount_type' => $this->discount_type,
            'discount_value' => $this->discount_value,
            'min_order_amount' => $this->min_order_amount,
            'usage_limit' => $this->usage_limit,
            'per_customer_limit' => $this->per_customer_limit,
            'expires_at' => $this->expires_at ?: null,
            'is_active' => $this->is_active,
        ];

        if ($this->editingId) {
            $service->update(Coupon::findOrFail($this->editingId), $data);
            $message = "Coupon \"{$this->code}\" updated.";
        } else {
            $service->create($data);
            $message = "Coupon \"{$this->code}\" created.";
        }

        $this->closePanel();
        $this->dispatch('toast-now', type: 'success', message: $message);
    }

    public function confirmDelete(int $id)
    {
        $this->deleteTargetId = $id;
        $this->showDeleteModal = true;
    }

    public function performDelete()
    {
        app(CouponAdminService::class)->delete(Coupon::findOrFail($this->deleteTargetId));
        $this->showDeleteModal = false;
        $this->dispatch('toast-now', type: 'success', message: 'Coupon deleted.');
    }

    public function restore(int $id)
    {
        $coupon = app(CouponAdminService::class)->restore($id);
        $this->dispatch('toast-now', type: 'success', message: "\"{$coupon->code}\" restored.");
    }

    #[Layout('components.layouts.admin', ['title' => 'Coupons'])]
    public function render()
    {
        return view('livewire.admin.coupons.index');
    }
}