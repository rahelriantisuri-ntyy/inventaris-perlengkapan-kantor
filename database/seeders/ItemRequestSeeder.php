<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\ItemRequest;
use App\Models\Location;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Database\Seeder;

class ItemRequestSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@inventaris.test')->firstOrFail();
        $petugas = User::where('email', 'petugas@inventaris.test')->firstOrFail();
        $administrasi = Location::where('code', 'ADM-01')->firstOrFail();
        $laboratorium = Location::where('code', 'LAB-01')->firstOrFail();
        $ruangDosen = Location::where('code', 'RDS-01')->firstOrFail();

        $pending = ItemRequest::create([
            'requester_id' => $petugas->id,
            'location_id' => $administrasi->id,
            'status' => 'pending',
            'note' => 'Kebutuhan operasional administrasi minggu ini',
        ]);
        $pending->details()->createMany([
            ['item_id' => Item::where('code', 'ATK-001')->value('id'), 'quantity' => 3],
            ['item_id' => Item::where('code', 'ELK-002')->value('id'), 'quantity' => 2],
        ]);

        $approved = ItemRequest::create([
            'requester_id' => $petugas->id,
            'location_id' => $laboratorium->id,
            'status' => 'approved',
            'note' => 'Penambahan perangkat laboratorium',
            'approved_by' => $admin->id,
            'approved_at' => now()->subDays(3),
        ]);
        $approved->details()->createMany([
            ['item_id' => Item::where('code', 'ATK-002')->value('id'), 'quantity' => 2],
            ['item_id' => Item::where('code', 'ELK-003')->value('id'), 'quantity' => 1],
        ]);

        foreach ($approved->details as $detail) {
            $item = $detail->item;
            $stockBefore = $item->stock;

            StockMovement::create([
                'item_id' => $item->id,
                'user_id' => $admin->id,
                'type' => 'out',
                'quantity' => $detail->quantity,
                'stock_before' => $stockBefore,
                'stock_after' => $stockBefore - $detail->quantity,
                'note' => 'Permintaan #'.$approved->id.' disetujui',
                'moved_at' => $approved->approved_at,
            ]);

            $item->update(['stock' => $stockBefore - $detail->quantity]);
        }

        $rejected = ItemRequest::create([
            'requester_id' => $petugas->id,
            'location_id' => $ruangDosen->id,
            'status' => 'rejected',
            'note' => 'Pengadaan meja rapat untuk ruang dosen',
            'approved_by' => $admin->id,
            'rejection_reason' => 'Stok meja rapat diprioritaskan untuk ruang pimpinan',
        ]);
        $rejected->details()->create([
            'item_id' => Item::where('code', 'FUR-002')->value('id'),
            'quantity' => 5,
        ]);
    }
}
