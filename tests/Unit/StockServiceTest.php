<?php

namespace Tests\Unit;

use App\Models\Item;
use App\Models\StockMovement;
use App\Models\User;
use App\Services\StockService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class StockServiceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_stock_in_records_ledger_and_updates_stock(): void
    {
        $item = Item::where('code', 'ATK-001')->firstOrFail();
        $user = User::where('email', 'petugas@inventaris.test')->firstOrFail();
        $stockBefore = $item->stock;

        $movement = app(StockService::class)->record($item, [
            'type' => 'in',
            'quantity' => 5,
            'note' => 'Pengadaan unit test',
        ], $user);

        $this->assertSame($stockBefore, $movement->stock_before);
        $this->assertSame($stockBefore + 5, $movement->stock_after);
        $this->assertSame($stockBefore + 5, $item->fresh()->stock);
        $this->assertDatabaseHas('stock_movements', [
            'id' => $movement->id,
            'item_id' => $item->id,
            'type' => 'in',
            'quantity' => 5,
        ]);
    }

    public function test_stock_out_rejects_quantity_above_available_stock(): void
    {
        $item = Item::where('code', 'ATK-001')->firstOrFail();
        $user = User::where('email', 'petugas@inventaris.test')->firstOrFail();
        $stockBefore = $item->stock;
        $movementCount = StockMovement::count();

        try {
            app(StockService::class)->record($item, [
                'type' => 'out',
                'quantity' => $stockBefore + 1,
            ], $user);

            $this->fail('Mutasi keluar melebihi stok seharusnya ditolak.');
        } catch (ValidationException $exception) {
            $this->assertStringContainsString('Stok tidak mencukupi', $exception->getMessage());
        }

        $this->assertSame($stockBefore, $item->fresh()->stock);
        $this->assertSame($movementCount, StockMovement::count());
    }
}
