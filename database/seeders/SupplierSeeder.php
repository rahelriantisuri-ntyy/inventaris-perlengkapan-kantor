<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            [
                'name' => 'PT Sinar ATK Nusantara',
                'contact_person' => 'Andi Pratama',
                'phone' => '081245678901',
                'email' => 'sales@sinaratk.test',
                'address' => 'Jl. Ahmad Yani No. 12, Palopo',
            ],
            [
                'name' => 'CV Elektronik Sejahtera',
                'contact_person' => 'Rina Lestari',
                'phone' => '081298765432',
                'email' => 'order@elektroniksejahtera.test',
                'address' => 'Jl. KH. Ahmad Dahlan No. 8, Palopo',
            ],
            [
                'name' => 'Toko Furnitur Mega',
                'contact_person' => 'Budi Santoso',
                'phone' => '085211223344',
                'email' => 'budi@furniturmega.test',
                'address' => 'Jl. Andi Djemma No. 45, Palopo',
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }
    }
}
