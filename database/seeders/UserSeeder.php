<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
      

        // User Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
           
        ]);

        // User pengunjung
        User::create([
            'name' => 'pengunjung',
            'email' => 'pengunjung@gmail.com',
            'password' => Hash::make('password'),
            
        ]);
    }
}
