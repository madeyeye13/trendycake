<?php

namespace App\Services;

use App\Models\Coupon;
use Illuminate\Support\Str;

class CouponAdminService
{
    public function getList(?string $search, string $statusFilter, bool $trashed)
    {
        $query = $trashed ? Coupon::onlyTrashed() : Coupon::query();

        if ($search) {
            $query->where('code', 'like', '%' . strtoupper($search) . '%');
        }

        if ($statusFilter === 'active') {
            $query->where('is_active', true);
        } elseif ($statusFilter === 'inactive') {
            $query->where('is_active', false);
        }

        return $query->withCount('usages')->latest()->get();
    }

    public function create(array $data): Coupon
    {
        $data['code'] = strtoupper(trim($data['code']));

        return Coupon::create($data);
    }

    public function update(Coupon $coupon, array $data): Coupon
    {
        $data['code'] = strtoupper(trim($data['code']));
        $coupon->update($data);

        return $coupon;
    }

    public function delete(Coupon $coupon): void
    {
        $coupon->delete();
    }

    public function restore(int $id): Coupon
    {
        $coupon = Coupon::onlyTrashed()->findOrFail($id);
        $coupon->restore();

        return $coupon;
    }

    public function generateRandomCode(): string
    {
        do {
            $code = 'TCA' . strtoupper(Str::random(6));
        } while (Coupon::withTrashed()->where('code', $code)->exists());

        return $code;
    }
}