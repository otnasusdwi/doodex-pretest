<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('customers')->insert([
            ['customer_name' => 'John Doe'],
            ['customer_name' => 'Jane Smith'],
            ['customer_name' => 'Michael Johnson'],
            ['customer_name' => 'Emily Davis'],
            ['customer_name' => 'Chris Brown'],
        ]);
    }
}
