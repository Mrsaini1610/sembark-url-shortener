<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        DB::table('role_user')->truncate();
        DB::table('users')->truncate();
        DB::table('roles')->truncate();
        DB::table('companies')->truncate();
        DB::table('short_urls')->truncate();
        DB::table('invitations')->truncate();

        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // -----------------------------
        // 1️⃣ Roles
        // -----------------------------
        DB::table('roles')->insert([
            ['id'=>1,'name'=>'SuperAdmin'],
            ['id'=>2,'name'=>'Admin'],
            ['id'=>3,'name'=>'Member'],
       
        ]);

        // -----------------------------
        // 2️⃣ Company (Single Company)
        // -----------------------------
        DB::table('companies')->insert([
            'id' => 1,
            'name' => 'Demo Company',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // -----------------------------
        // 3️⃣ Users
        // -----------------------------
        DB::table('users')->insert([
            [
                'id' => 1,
                'name' => 'Super Admin',
                'email' => 'super@admin.com',
                'password' => Hash::make('12345'),
                'company_id' => null,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id' => 2,
                'name' => 'Admin User',
                'email' => 'admin@company.com',
                'password' => Hash::make('12345'),
                'company_id' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ],
        
            
            [
                'id' => 3,
                'name' => 'Member User',
                'email' => 'member@company.com',
                'password' => Hash::make('12345'),
                'company_id' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);

        // -----------------------------
        // 4️⃣ Role Assignments
        // -----------------------------
        DB::table('role_user')->insert([
            ['user_id'=>1,'role_id'=>1], // SuperAdmin
            ['user_id'=>2,'role_id'=>2], // Admin
            ['user_id'=>3,'role_id'=>3], // Member
        ]);

        DB::table('short_urls')->insert([
            [
                'original_url'=>'https://laravel.com',
                'short_code'=>'abc123',
                'user_id'=>3,
                'company_id'=>1,
                'created_at'=>now(),
                'updated_at'=>now()
            ],
            [
                'original_url'=>'https://php.net',
                'short_code'=>'xyz789',
                'user_id'=>1,
                'company_id'=>1,
                'created_at'=>now(),
                'updated_at'=>now()
            ],
        ]);
    }
}
