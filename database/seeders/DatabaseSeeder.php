<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (filled(config('erp.admin_password'))) {
            User::updateOrCreate(
                ['email' => config('erp.admin_email')],
                ['name' => 'Admin', 'password' => Hash::make(config('erp.admin_password'))]
            );
        } else {
            $this->command?->warn('ADMIN_PASSWORD is not set, admin user was not created.');
        }

        $this->call(DummyDataSeeder::class);
    }
}
