<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        if (Customer::count() === 0) {
            Customer::factory(5)->create();
        }

        if (Product::count() === 0) {
            Product::factory(10)->create();
        }
    }
}
