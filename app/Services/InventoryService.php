<?php

namespace App\Services;

use App\Enums\InventoryMovementReason;
use App\Models\Inventory;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class InventoryService
{
    /**
     * Deducts stock for an order item, if the relevant model actually tracks inventory.
     * Checks the option-value level first (e.g. a specific Size with its own stock),
     * then falls back to the product/variant level. Silently does nothing if nothing
     * in the chain tracks inventory — matches products with InventoryMode::Unlimited.
     */
    public function deductForOrderItem(OrderItem $item): void
    {
        $inventoriable = $this->resolveTrackedInventoriable($item);

        if (! $inventoriable) {
            return;
        }

        $inventory = $inventoriable->inventory;

        if (! $inventory || ! $inventory->track_inventory) {
            return;
        }

        DB::transaction(function () use ($inventory, $item) {
            // Row lock to prevent race conditions on concurrent orders for the same item
            $locked = Inventory::where('id', $inventory->id)->lockForUpdate()->first();

            $previousQuantity = $locked->quantity;
            $newQuantity = max(0, $previousQuantity - $item->quantity);

            $locked->update(['quantity' => $newQuantity]);

            $locked->history()->create([
                'previous_quantity' => $previousQuantity,
                'quantity_changed' => -$item->quantity,
                'new_quantity' => $newQuantity,
                'reason' => InventoryMovementReason::OrderPaid->value,
                'order_id' => $item->order_id,
            ]);
        });
    }

    public function restoreForOrderItem(OrderItem $item, InventoryMovementReason $reason): void
    {
        $inventoriable = $this->resolveTrackedInventoriable($item);

        if (! $inventoriable) {
            return;
        }

        $inventory = $inventoriable->inventory;

        if (! $inventory || ! $inventory->track_inventory) {
            return;
        }

        DB::transaction(function () use ($inventory, $item, $reason) {
            $locked = Inventory::where('id', $inventory->id)->lockForUpdate()->first();

            $previousQuantity = $locked->quantity;
            $newQuantity = $previousQuantity + $item->quantity;

            $locked->update(['quantity' => $newQuantity]);

            $locked->history()->create([
                'previous_quantity' => $previousQuantity,
                'quantity_changed' => $item->quantity,
                'new_quantity' => $newQuantity,
                'reason' => $reason->value,
                'order_id' => $item->order_id,
            ]);
        });
    }

    protected function resolveTrackedInventoriable(OrderItem $item)
    {
        // Check variant first (most specific), then fall back to the product itself
        if ($item->product_variant_id) {
            return $item->variant;
        }

        return $item->product;
    }
}