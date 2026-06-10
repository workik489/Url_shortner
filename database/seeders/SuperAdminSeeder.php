<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $password = Hash::make('password');

        DB::statement("INSERT INTO users(name, email, password, role_id, company_id, created_at, updated_at)
        VALUES('Super Admin','superadmin@example.com','{$password}',1,NULL, NOW(),NOW())");
    }
}
