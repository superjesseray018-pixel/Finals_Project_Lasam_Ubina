<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::factory()->count(10)->create();
        // create a demo admin / presenter account
        User::factory()->create([
            'name' => 'Demo Presenter',
            'email' => 'presenter@example.com',
            'password' => bcrypt('password'),
        ]);
    }
}
