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
            ['product_name' => 'iPhone 16 Pro Max', 'category' => 'Gadget'],
            ['product_name' => 'Jaket Hoodie', 'category' => 'Pakaian'],
            ['product_name' => 'Velg Racing', 'category' => 'Otomotif'],
            ['product_name' => 'Huawei Mate 30', 'category' => 'Gadget'],
            ['product_name' => 'Celana Jeans', 'category' => 'Pakaian'],
        ]);
    }
}
