<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;

class StockMovementSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@inventaris.test')->firstOrFail();
        $petugas = User::where('email', 'petugas@inventaris.test')->firstOrFail();
        $supplier = Supplier::where('name', 'PT Sinar ATK Nusantara')->firstOrFail();

        $initialStock = [
            'ATK-001' => 40,
            'ATK-002' => 60,
            'ATK-003' => 15,
            'ATK-004' => 8,
            'ATK-005' => 9,
            'ELK-001' => 6,
            'ELK-002' => 4,
            'ELK-003' => 12,
            'FUR-001' => 7,
            'FUR-002' => 2,
            'KRB-001' => 24,
            'KRB-002' => 30,
        ];

        foreach ($initialStock as $code => $quantity) {
            $item = Item::where('code', $code)->firstOrFail();

            StockMovement::create([
                'item_id' => $item->id,
                'user_id' => $admin->id,
                'supplier_id' => $supplier->id,
                'type' => 'in',
                'quantity' => $quantity,
                'stock_before' => 0,
                'stock_after' => $quantity,
                'note' => 'Stok awal pengadaan',
                'moved_at' => now()->subDays(30),
            ]);

            $item->update(['stock' => $quantity]);
        }

        $outgoing = [
            ['ATK-001', 5, 'Pemakaian ruang dosen'],
            ['ELK-001', 1, 'Penggantian toner administrasi'],
            ['KRB-001', 4, 'Kebutuhan kebersihan gedung A'],
        ];

        foreach ($outgoing as [$code, $quantity, $note]) {
            $item = Item::where('code', $code)->firstOrFail();
            $stockBefore = $item->stock;

            StockMovement::create([
                'item_id' => $item->id,
                'user_id' => $petugas->id,
                'type' => 'out',
                'quantity' => $quantity,
                'stock_before' => $stockBefore,
                'stock_after' => $stockBefore - $quantity,
                'note' => $note,
                'moved_at' => now()->subDays(7),
            ]);

            $item->update(['stock' => $stockBefore - $quantity]);
        }
    }
}
