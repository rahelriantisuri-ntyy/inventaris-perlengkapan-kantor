<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['code' => 'ATK', 'name' => 'Alat Tulis Kantor', 'description' => 'Kebutuhan tulis-menulis harian'],
            ['code' => 'ELK', 'name' => 'Elektronik', 'description' => 'Perangkat dan aksesori elektronik'],
            ['code' => 'FUR', 'name' => 'Furnitur', 'description' => 'Perabot ruang kerja dan ruang rapat'],
            ['code' => 'KRB', 'name' => 'Kebersihan', 'description' => 'Perlengkapan kebersihan dan sanitasi'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
