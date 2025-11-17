<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            'parent_id' => null,
            'created_by' => null,
            'first_name' => 'Admin',
            'last_name' => 'User',
            'email' => 'super.admin@gmail.com',
            'email_verified_at' => now(),
            'phone_country_code' => '+91',
            'phone' => '9999999999',
            'password' => Hash::make('Password@321!'), // Change this as needed
            'remember_token' => Str::random(10),
            'forgot_password_token' => null,
            'profile_photo' => null,
            'bio' => 'This is the system admin.',
            'gender' => 'male',
            'dob' => '1990-01-01',
            'address' => '123 Admin Street',
            'city' => 'Indore',
            'state' => 'Madhya Pradesh',
            'zipcode' => '452001',
            'country' => 'India',
            'timezone' => 'Asia/Kolkata',
            'role' => 'admin',
            'permissions' => json_encode(['manage_users', 'view_reports', 'edit_settings']),
            'status' => 'active',
            'last_seen' => Carbon::now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
