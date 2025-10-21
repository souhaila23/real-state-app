<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email'=>'admin@example.com'], [
            'name'=>'Admin', 'password'=>Hash::make('password'), 'role'=>'admin'
        ]);
        User::updateOrCreate(['email'=>'agent@example.com'], [
            'name'=>'Agent 1', 'password'=>Hash::make('password'), 'role'=>'agent'
        ]);
        User::updateOrCreate(['email'=>'client@example.com'], [
            'name'=>'Client 1', 'password'=>Hash::make('password'), 'role'=>'client'
        ]);
    }
}
