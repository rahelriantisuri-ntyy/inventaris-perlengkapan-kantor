<?php

namespace Tests\Unit;

use App\Models\Item;
use App\Models\ItemRequest;
use Tests\TestCase;

class InventoryModelTest extends TestCase
{
    public function test_item_is_low_stock_when_stock_reaches_minimum(): void
    {
        $item = new Item(['stock' => 5, 'min_stock' => 5]);
        $this->assertTrue($item->isLowStock());

        $item->stock = 6;
        $this->assertFalse($item->isLowStock());

        $item->stock = 4;
        $this->assertTrue($item->isLowStock());
    }

    public function test_only_pending_item_request_can_be_processed(): void
    {
        $itemRequest = new ItemRequest(['status' => 'pending']);
        $this->assertTrue($itemRequest->isPending());

        $itemRequest->status = 'approved';
        $this->assertFalse($itemRequest->isPending());

        $itemRequest->status = 'rejected';
        $this->assertFalse($itemRequest->isPending());
    }
}
