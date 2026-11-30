<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [
            ['code' => 'GDG-01', 'name' => 'Gudang Utama', 'building' => 'Gedung A', 'floor' => 'Lantai 1'],
            ['code' => 'RDS-01', 'name' => 'Ruang Dosen', 'building' => 'Gedung B', 'floor' => 'Lantai 2'],
            ['code' => 'LAB-01', 'name' => 'Laboratorium Komputer', 'building' => 'Gedung C', 'floor' => 'Lantai 1'],
            ['code' => 'ADM-01', 'name' => 'Ruang Administrasi', 'building' => 'Gedung A', 'floor' => 'Lantai 2'],
        ];

        foreach ($locations as $location) {
            Location::create($location);
        }
    }
}
