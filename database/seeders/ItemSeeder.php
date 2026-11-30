<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use App\Models\Location;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['ATK-001', 'Kertas HVS A4 80gsm', 'ATK', 'GDG-01', 'Rim', 10, 55000],
            ['ATK-002', 'Pulpen Gel Hitam', 'ATK', 'GDG-01', 'Pcs', 24, 3500],
            ['ATK-003', 'Map Plastik', 'ATK', 'GDG-01', 'Pcs', 20, 2500],
            ['ATK-004', 'Spidol Whiteboard', 'ATK', 'GDG-01', 'Pcs', 10, 8000],
            ['ATK-005', 'Stapler', 'ATK', 'ADM-01', 'Unit', 5, 45000],
            ['ELK-001', 'Toner Printer HP 85A', 'ELK', 'GDG-01', 'Unit', 2, 950000],
            ['ELK-002', 'Kabel HDMI 3m', 'ELK', 'LAB-01', 'Unit', 5, 120000],
            ['ELK-003', 'Mouse Wireless', 'ELK', 'LAB-01', 'Unit', 5, 150000],
            ['FUR-001', 'Kursi Kerja', 'FUR', 'RDS-01', 'Unit', 2, 850000],
            ['FUR-002', 'Meja Rapat', 'FUR', 'ADM-01', 'Unit', 1, 2500000],
            ['KRB-001', 'Sabun Cuci Tangan', 'KRB', 'ADM-01', 'Botol', 12, 18000],
            ['KRB-002', 'Tissue Gulung', 'KRB', 'GDG-01', 'Pack', 15, 12000],
        ];

        foreach ($items as [$code, $name, $categoryCode, $locationCode, $unit, $minStock, $price]) {
            Item::create([
                'code' => $code,
                'name' => $name,
                'category_id' => Category::where('code', $categoryCode)->value('id'),
                'location_id' => Location::where('code', $locationCode)->value('id'),
                'unit' => $unit,
                'stock' => 0,
                'min_stock' => $minStock,
                'price' => $price,
                'is_active' => true,
            ]);
        }
    }
}
