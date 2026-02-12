<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SalesOrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $orders = [
            // Januari 2024
            ['customer_id' => 1, 'product_id' => 1, 'order_date' => '2024-01-05', 'quantity' => 5],
            ['customer_id' => 2, 'product_id' => 2, 'order_date' => '2024-01-07', 'quantity' => 2],
            ['customer_id' => 3, 'product_id' => 3, 'order_date' => '2024-01-09', 'quantity' => 3],
            ['customer_id' => 4, 'product_id' => 4, 'order_date' => '2024-01-10', 'quantity' => 4],
            ['customer_id' => 5, 'product_id' => 5, 'order_date' => '2024-01-12', 'quantity' => 1],
            ['customer_id' => 1, 'product_id' => 1, 'order_date' => '2024-01-14', 'quantity' => 5],
            ['customer_id' => 2, 'product_id' => 2, 'order_date' => '2024-01-16', 'quantity' => 2],
            ['customer_id' => 3, 'product_id' => 3, 'order_date' => '2024-01-18', 'quantity' => 3],
            ['customer_id' => 4, 'product_id' => 4, 'order_date' => '2024-01-19', 'quantity' => 4],
            ['customer_id' => 5, 'product_id' => 5, 'order_date' => '2024-01-22', 'quantity' => 1],
            ['customer_id' => 1, 'product_id' => 1, 'order_date' => '2024-01-23', 'quantity' => 5],
            ['customer_id' => 2, 'product_id' => 2, 'order_date' => '2024-01-25', 'quantity' => 2],

            // Februari 2024
            ['customer_id' => 1, 'product_id' => 1, 'order_date' => '2024-02-01', 'quantity' => 5],
            ['customer_id' => 2, 'product_id' => 2, 'order_date' => '2024-02-03', 'quantity' => 2],
            ['customer_id' => 3, 'product_id' => 3, 'order_date' => '2024-02-05', 'quantity' => 3],
            ['customer_id' => 4, 'product_id' => 4, 'order_date' => '2024-02-07', 'quantity' => 4],
            ['customer_id' => 5, 'product_id' => 5, 'order_date' => '2024-02-08', 'quantity' => 1],
            ['customer_id' => 1, 'product_id' => 1, 'order_date' => '2024-02-10', 'quantity' => 5],
            ['customer_id' => 2, 'product_id' => 2, 'order_date' => '2024-02-11', 'quantity' => 2],
            ['customer_id' => 3, 'product_id' => 3, 'order_date' => '2024-02-12', 'quantity' => 3],
            ['customer_id' => 4, 'product_id' => 4, 'order_date' => '2024-02-14', 'quantity' => 4],
            ['customer_id' => 5, 'product_id' => 5, 'order_date' => '2024-02-15', 'quantity' => 1],
            ['customer_id' => 1, 'product_id' => 1, 'order_date' => '2024-02-18', 'quantity' => 5],
            ['customer_id' => 2, 'product_id' => 2, 'order_date' => '2024-02-20', 'quantity' => 2],

            // Maret 2024
            ['customer_id' => 3, 'product_id' => 3, 'order_date' => '2024-03-01', 'quantity' => 3],
            ['customer_id' => 4, 'product_id' => 4, 'order_date' => '2024-03-02', 'quantity' => 4],
            ['customer_id' => 5, 'product_id' => 5, 'order_date' => '2024-03-04', 'quantity' => 1],
            ['customer_id' => 1, 'product_id' => 1, 'order_date' => '2024-03-05', 'quantity' => 5],
            ['customer_id' => 2, 'product_id' => 2, 'order_date' => '2024-03-06', 'quantity' => 2],
            ['customer_id' => 3, 'product_id' => 3, 'order_date' => '2024-03-07', 'quantity' => 3],
            ['customer_id' => 4, 'product_id' => 4, 'order_date' => '2024-03-09', 'quantity' => 4],
            ['customer_id' => 5, 'product_id' => 5, 'order_date' => '2024-03-11', 'quantity' => 1],
            ['customer_id' => 1, 'product_id' => 1, 'order_date' => '2024-03-12', 'quantity' => 5],
            ['customer_id' => 2, 'product_id' => 2, 'order_date' => '2024-03-14', 'quantity' => 2],
            ['customer_id' => 3, 'product_id' => 3, 'order_date' => '2024-03-15', 'quantity' => 3],
            ['customer_id' => 4, 'product_id' => 4, 'order_date' => '2024-03-18', 'quantity' => 4],

            // April 2024
            ['customer_id' => 5, 'product_id' => 5, 'order_date' => '2024-04-01', 'quantity' => 1],
            ['customer_id' => 1, 'product_id' => 1, 'order_date' => '2024-04-02', 'quantity' => 5],
            ['customer_id' => 2, 'product_id' => 2, 'order_date' => '2024-04-03', 'quantity' => 2],
            ['customer_id' => 3, 'product_id' => 3, 'order_date' => '2024-04-04', 'quantity' => 3],
            ['customer_id' => 4, 'product_id' => 4, 'order_date' => '2024-04-05', 'quantity' => 4],
            ['customer_id' => 5, 'product_id' => 5, 'order_date' => '2024-04-06', 'quantity' => 1],
            ['customer_id' => 1, 'product_id' => 1, 'order_date' => '2024-04-07', 'quantity' => 5],
            ['customer_id' => 2, 'product_id' => 2, 'order_date' => '2024-04-09', 'quantity' => 2],
            ['customer_id' => 3, 'product_id' => 3, 'order_date' => '2024-04-10', 'quantity' => 3],
            ['customer_id' => 4, 'product_id' => 4, 'order_date' => '2024-04-12', 'quantity' => 4],
            ['customer_id' => 5, 'product_id' => 5, 'order_date' => '2024-04-13', 'quantity' => 1],
            ['customer_id' => 1, 'product_id' => 1, 'order_date' => '2024-04-15', 'quantity' => 5],
        ];

        foreach ($orders as $order) {
            DB::table('sales_orders')->insert([
                'customer_id' => $order['customer_id'],
                'product_id' => $order['product_id'],
                'order_date' => $order['order_date'],
                'quantity' => $order['quantity']
            ]);
        }
    }
}
