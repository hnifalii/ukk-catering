<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('products')->insert([
            [
            'name' => 'Nasi Rames',
            'price' => 7000,
            'description' => 'Nasi + ramesan',
            'category_id' => 1
            ],
            ['name' => 'Nasi Ayam', 'price' => 13000, 'description' => 'Nasi + ayam goreng', 'category_id' => 1],
            ['name' => 'Ayam Geprek', 'price' => 10000, 'description' => 'Ayam geprek (bisa request pedas) dds dssasdsa  fgs adsada', 'category_id' => 1],
            ['name' => 'Mi Ayam', 'price' => 12000, 'description' => 'Mi ayam kuah', 'category_id' => 1],
            ['name' => 'Es Teh Manis/Tawar', 'price' => 3000, 'description' => 'Es teh manis/tawar bisa request', 'category_id' => 4],
            ['name' => 'Aneka Gorengan', 'price' => 1000, 'description' => 'Aneka macam gorengan', 'category_id' => 3],
            ['name' => 'Nona Manis', 'price' => 27032008, 'description' => 'Awas diabetes, yang ini sangat manis veri veri sweet', 'category_id' => 1],
        ]);
    }
}
