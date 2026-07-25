<?php

namespace App\Livewire\Storefront\Account;

use App\Models\CustomerAddress;
use App\Services\AddressService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class Profile extends Component
{
    public string $name = '';
    public string $phone = '';

    public string $current_password = '';
    public string $new_password = '';
    public string $new_password_confirmation = '';

    public bool $showAddressPanel = false;
    public ?int $editingAddressId = null;
    public string $label = 'Home';
    public string $recipient_name = '';
    public string $addr_phone = '';
    public string $country = 'Nigeria';
    public string $state = '';
    public string $city = '';
    public string $street_address = '';
    public string $postal_code = '';
    public bool $is_default = false;

    public bool $showDeleteAddressModal = false;
    public ?int $deleteAddressId = null;

    public function mount()
    {
        $this->name = Auth::user()->name;
        $this->phone = Auth::user()->phone ?? '';
    }

    public function updateProfile()
    {
        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        Auth::user()->update(['name' => $this->name, 'phone' => $this->phone]);

        $this->dispatch('toast-now', type: 'success', message: 'Profile updated.');
    }

    public function updatePassword()
    {
        $this->validate([
            'current_password' => ['required'],
            'new_password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (! Hash::check($this->current_password, Auth::user()->password)) {
            $this->addError('current_password', 'Your current password is incorrect.');
            return;
        }

        Auth::user()->update(['password' => Hash::make($this->new_password)]);
        $this->reset(['current_password', 'new_password', 'new_password_confirmation']);

        $this->dispatch('toast-now', type: 'success', message: 'Password updated.');
    }

    public function getAddressesProperty()
    {
        return app(AddressService::class)->getForUser(Auth::user());
    }

    public function openCreateAddress()
    {
        $this->reset(['editingAddressId', 'label', 'recipient_name', 'addr_phone', 'state', 'city', 'street_address', 'postal_code', 'is_default']);
        $this->country = 'Nigeria';
        $this->label = 'Home';
        $this->resetErrorBag();
        $this->showAddressPanel = true;
    }

    public function openEditAddress(int $id)
    {
        $address = CustomerAddress::findOrFail($id);

        $this->editingAddressId = $address->id;
        $this->label = $address->label;
        $this->recipient_name = $address->recipient_name;
        $this->addr_phone = $address->phone;
        $this->country = $address->country;
        $this->state = $address->state ?? '';
        $this->city = $address->city ?? '';
        $this->street_address = $address->street_address;
        $this->postal_code = $address->postal_code ?? '';
        $this->is_default = $address->is_default;

        $this->showAddressPanel = true;
    }

    public function closeAddressPanel()
    {
        $this->showAddressPanel = false;
    }

    public function saveAddress()
    {
        $this->validate([
            'label' => ['required', 'string', 'max:100'],
            'recipient_name' => ['required', 'string', 'max:255'],
            'addr_phone' => ['required', 'string', 'max:30'],
            'country' => ['required', 'string'],
            'street_address' => ['required', 'string', 'max:500'],
        ]);

        $service = app(AddressService::class);

        $data = [
            'label' => $this->label,
            'recipient_name' => $this->recipient_name,
            'phone' => $this->addr_phone,
            'country' => $this->country,
            'state' => $this->state ?: null,
            'city' => $this->city ?: null,
            'street_address' => $this->street_address,
            'postal_code' => $this->postal_code ?: null,
            'is_default' => $this->is_default,
        ];

        if ($this->editingAddressId) {
            $service->update(CustomerAddress::findOrFail($this->editingAddressId), $data);
            $message = 'Address updated.';
        } else {
            $service->create(Auth::user(), $data);
            $message = 'Address added.';
        }

        $this->showAddressPanel = false;
        $this->dispatch('toast-now', type: 'success', message: $message);
    }

    public function confirmDeleteAddress(int $id)
    {
        $this->deleteAddressId = $id;
        $this->showDeleteAddressModal = true;
    }

    public function performDeleteAddress()
    {
        app(AddressService::class)->delete(CustomerAddress::findOrFail($this->deleteAddressId));
        $this->showDeleteAddressModal = false;
        $this->dispatch('toast-now', type: 'success', message: 'Address removed.');
    }

    public function render()
{
    return view('livewire.storefront.account.profile')
        ->layout('components.layouts.account', ['title' => 'My Account']);
}
}