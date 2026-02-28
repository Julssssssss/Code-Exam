<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // create role if not exists
        $role = Role::first() ?? Role::create([
            'role_name' => 'Admin',
            'description' => 'Administrator',
        ]);

        // create sample user
        User::create([
            'name' => 'Test User',                
            'full_name' => 'Test User',           
            'email' => 'test@example.com',
            'password' => 'password123',          
            'role_id' => $role->id,
            'email_verified_at' => now(), 
        ]);
    }
}