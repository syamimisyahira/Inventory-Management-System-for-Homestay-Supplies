<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::create([
            'admin_id' => 'ADM001',
            'full_name' => 'System Administrator',
            'email' => 'admin@hosutrack.com',
            'phone_number' => '0123456789',
            'password' => bcrypt('admin123'),
            'created_date' => now(),
        ]);
    }
}