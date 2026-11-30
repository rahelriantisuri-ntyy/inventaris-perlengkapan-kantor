<?php

namespace App\Services;

use App\Models\Item;
use App\Models\ItemRequest;
use App\Models\StockMovement;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockService
{
    public function record(Item $item, array $data, User $user): StockMovement
    {
        return DB::transaction(function () use ($item, $data, $user) {
            $locked = Item::whereKey($item->id)->lockForUpdate()->firstOrFail();
            $quantity = (int) $data['quantity'];
            $stockBefore = $locked->stock;
            $stockAfter = $data['type'] === 'in' ? $stockBefore + $quantity : $stockBefore - $quantity;

            if ($stockAfter < 0) {
                throw ValidationException::withMessages([
                    'quantity' => 'Stok tidak mencukupi. Stok tersedia '.$stockBefore.' '.$locked->unit.'.',
                ]);
            }

            $movement = StockMovement::create([
                'item_id' => $locked->id,
                'user_id' => $user->id,
                'supplier_id' => $data['supplier_id'] ?? null,
                'type' => $data['type'],
                'quantity' => $quantity,
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'note' => $data['note'] ?? null,
                'moved_at' => $this->resolveMovedAt($data['moved_at'] ?? null),
            ]);

            $locked->update(['stock' => $stockAfter]);

            return $movement;
        });
    }

    public function approve(ItemRequest $itemRequest, User $approver): void
    {
        DB::transaction(function () use ($itemRequest, $approver) {
            $itemRequest->refresh();

            if (! $itemRequest->isPending()) {
                throw ValidationException::withMessages([
                    'status' => 'Permintaan ini sudah diproses sebelumnya.',
                ]);
            }

            $details = $itemRequest->details()->get();
            $items = Item::whereIn('id', $details->pluck('item_id'))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($details as $detail) {
                $item = $items[$detail->item_id];

                if ($item->stock < $detail->quantity) {
                    throw ValidationException::withMessages([
                        'items' => 'Stok '.$item->name.' tidak mencukupi. Tersedia '.$item->stock.' '.$item->unit.'.',
                    ]);
                }
            }

            foreach ($details as $detail) {
                $item = $items[$detail->item_id];
                $stockBefore = $item->stock;

                StockMovement::create([
                    'item_id' => $item->id,
                    'user_id' => $approver->id,
                    'type' => 'out',
                    'quantity' => $detail->quantity,
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockBefore - $detail->quantity,
                    'note' => 'Permintaan #'.$itemRequest->id.' disetujui',
                    'moved_at' => now(),
                ]);

                $item->update(['stock' => $stockBefore - $detail->quantity]);
            }

            $itemRequest->update([
                'status' => 'approved',
                'approved_by' => $approver->id,
                'approved_at' => now(),
                'rejection_reason' => null,
            ]);
        });
    }

    public function reject(ItemRequest $itemRequest, User $approver, string $reason): void
    {
        if (! $itemRequest->isPending()) {
            throw ValidationException::withMessages([
                'status' => 'Permintaan ini sudah diproses sebelumnya.',
            ]);
        }

        $itemRequest->update([
            'status' => 'rejected',
            'approved_by' => $approver->id,
            'approved_at' => now(),
            'rejection_reason' => $reason,
        ]);
    }

    private function resolveMovedAt(?string $movedAt): CarbonInterface
    {
        return $movedAt ? Carbon::parse($movedAt) : now();
    }
}
