<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['name' => 'Rahim Traders', 'email' => 'rahim@example.com', 'phone' => '01710000001', 'address' => 'Dhaka'],
            ['name' => 'Karim Store', 'email' => 'karim@example.com', 'phone' => '01710000002', 'address' => 'Chattogram'],
            ['name' => 'Nusrat Enterprise', 'email' => 'nusrat@example.com', 'phone' => '01710000003', 'address' => 'Khulna'],
        ] as $customer) {
            Customer::updateOrCreate(['email' => $customer['email']], $customer);
        }

        foreach ([
            ['name' => 'Wireless Mouse', 'sku' => 'MOUSE-001', 'price' => 850, 'stock' => 50],
            ['name' => 'Mechanical Keyboard', 'sku' => 'KEYB-001', 'price' => 3200, 'stock' => 30],
            ['name' => 'USB-C Hub', 'sku' => 'HUB-001', 'price' => 1800, 'stock' => 4],
            ['name' => 'Laptop Stand', 'sku' => 'STAND-001', 'price' => 1500, 'stock' => 25],
            ['name' => 'Webcam HD', 'sku' => 'CAM-001', 'price' => 2400, 'stock' => 20],
        ] as $product) {
            Product::updateOrCreate(['sku' => $product['sku']], $product);
        }
    }
}
