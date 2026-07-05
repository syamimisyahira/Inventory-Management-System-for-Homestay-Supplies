<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Staff;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        Staff::create([
            'staff_id' => 'STF001',
            'full_name' => 'Staff User',
            'email' => 'staff@hosutrack.com',
            'phone_number' => '0123456788',
            'password' => bcrypt('staff123'),
            'account_status' => 'Active',
            'created_date' => now(),
        ]);
    }
}