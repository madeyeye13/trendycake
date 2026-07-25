<?php

namespace App\Livewire\Storefront\Account;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class OrderHistory extends Component
{
    use WithPagination;

    public function getOrdersProperty()
    {
        return Auth::user()->orders()->latest()->paginate(10);
    }

    public function render()
    {
        return view('livewire.storefront.account.order-history')
        ->layout('components.layouts.account', ['title' => 'Order History']);
    }
}