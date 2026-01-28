<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use App\Models\Mainadmin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;


class SuperadminSeeder extends Seeder
{
    public function run()
    {
        // Check if a superadmin already exists
        $adminExists = Mainadmin::where('role', 'superadmin')->exists();

        if (!$adminExists) {
            Mainadmin::create([
                'name' => 'crystone',  // Admin name
                'email' => 'crystone@gmail.com',  // Admin email
                'password' => 'password123', // Admin password
                'role' => 'superadmin',  // Set role to superadmin
            ]);
        }
    }
}