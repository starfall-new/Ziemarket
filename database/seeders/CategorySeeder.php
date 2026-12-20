<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Makanan & Camilan', 'description' => 'Produk makanan ringan, snack, dan makanan kemasan.'],
            ['name' => 'Minuman', 'description' => 'Air mineral, kopi, teh, susu, dan minuman ringan lainnya.'],
            ['name' => 'Sembako', 'description' => 'Beras, minyak goreng, gula, tepung, dan kebutuhan pokok.'],
            ['name' => 'Alat Tulis & Kantor', 'description' => 'Buku tulis, pulpen, pensil, dan perlengkapan sekolah/kantor.'],
            ['name' => 'Elektronik', 'description' => 'Aksesoris gadget, kabel data, lampu, dan perangkat elektronik.'],
            ['name' => 'Perawatan Tubuh', 'description' => 'Sabun, sampo, pasta gigi, dan produk perawatan harian.'],
            ['name' => 'Kebutuhan Rumah Tangga', 'description' => 'Deterjen, pembersih lantai, tisu, dan perlengkapan rumah.'],
        ];

        foreach ($categories as $item) {
            Category::firstOrCreate(
                ['slug' => Str::slug($item['name'])],
                [
                    'name' => $item['name'],
                    'description' => $item['description'],
                ]
            );
        }
    }
}
