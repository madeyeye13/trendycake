<?php

namespace App\Services;

use App\Mail\GuestAccountCreated;
use App\Mail\OrderConfirmed;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\NewOrderPlaced;
use Illuminate\Support\Str;

class OrderFulfillmentService
{
    public function __construct(protected InventoryService $inventoryService) {}

    public function markAsPaid(Order $order): void
    {
        if ($order->status->value === 'paid') {
            return;
        }

        DB::transaction(function () use ($order) {
            $order->update(['status' => 'paid']);

            foreach ($order->items as $item) {
                $this->inventoryService->deductForOrderItem($item);
            }
        });

        $this->ensureCustomerAccount($order);

        Mail::to($order->customer_email)->queue(new OrderConfirmed($order));

        Mail::to(config('mail.admin_notification_address'))->queue(new NewOrderPlaced($order));
    }

    protected function ensureCustomerAccount(Order $order): void
    {
        $existing = User::where('email', $order->customer_email)->first();

        if ($existing) {
            $order->update(['customer_id' => $existing->id]);
            return;
        }

        $temporaryPassword = Str::random(10);

        $user = User::create([
            'name' => $order->customer_name,
            'email' => $order->customer_email,
            'password' => Hash::make($temporaryPassword),
            'email_verified_at' => now(),
        ]);

        // Deliberately no role assigned — a plain customer account,
        // naturally excluded from admin access via our existing Gate::before/staff checks.

        $order->update(['customer_id' => $user->id]);

        Mail::to($order->customer_email)->queue(new GuestAccountCreated(
            customerName: $order->customer_name,
            email: $order->customer_email,
            temporaryPassword: $temporaryPassword,
        ));
    }
}