<?php

namespace App\Services;

use App\Models\CustomerAddress;
use App\Models\User;

class AddressService
{
    public function getForUser(User $user)
    {
        return $user->addresses()->orderByDesc('is_default')->latest()->get();
    }

    public function create(User $user, array $data): CustomerAddress
    {
        if (! empty($data['is_default'])) {
            $user->addresses()->update(['is_default' => false]);
        }

        $data['user_id'] = $user->id;

        return CustomerAddress::create($data);
    }

    public function update(CustomerAddress $address, array $data): CustomerAddress
    {
        if (! empty($data['is_default'])) {
            $address->user->addresses()->where('id', '!=', $address->id)->update(['is_default' => false]);
        }

        $address->update($data);

        return $address;
    }

    public function delete(CustomerAddress $address): void
    {
        $address->delete();
    }
}