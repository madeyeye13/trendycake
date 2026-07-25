<?php

namespace App\Services;

use App\Enums\InventoryMovementReason;
use App\Mail\OrderCancelledMail;
use App\Mail\OrderCancelledAdminMail;
use App\Models\Order;
use App\Services\Payments\PaymentGatewayFactory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class OrderCancellationService
{
    public function __construct(protected InventoryService $inventoryService) {}

    public function cancel(Order $order): array
    {
        if (! $order->canBeCancelled()) {
            return ['success' => false, 'message' => 'This order can no longer be cancelled.'];
        }

        DB::transaction(function () use ($order) {
            foreach ($order->items as $item) {
                $this->inventoryService->restoreForOrderItem($item, InventoryMovementReason::OrderCancelled);
            }

            $order->update(['status' => 'cancelled']);
        });

        $refundOutcome = $this->attemptRefund($order);

        Mail::to($order->customer_email)->queue(new OrderCancelledMail($order, $refundOutcome['attempted']));
        Mail::to(config('mail.admin_notification_address'))->queue(new OrderCancelledAdminMail($order, $refundOutcome));

        return ['success' => true, 'message' => 'Your order has been cancelled.', 'refund' => $refundOutcome];
    }

    protected function attemptRefund(Order $order): array
    {
        if ($order->status->value === 'cancelled' && ! $order->payment_method) {
            return ['attempted' => false, 'successful' => false];
        }

        try {
            $gateway = PaymentGatewayFactory::make($order->payment_method);
            $result = $gateway->refund($order->order_number, (float) $order->total);

            if (! $result['successful']) {
                Log::warning('Refund failed for cancelled order — needs manual follow-up', ['order' => $order->order_number]);
            }

            return ['attempted' => true, 'successful' => $result['successful']];
        } catch (\Throwable $e) {
            Log::error('Refund attempt threw an exception — needs manual follow-up', ['order' => $order->order_number, 'error' => $e->getMessage()]);
            return ['attempted' => true, 'successful' => false];
        }
    }
}