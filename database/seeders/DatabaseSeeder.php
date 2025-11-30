<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
        ]);

        \App\Models\Event::factory(5)->create();
        \App\Models\Product::factory(10)->create();
        \App\Models\Reservation::factory(5)->create();
        \App\Models\Order::factory(3)->hasOrderDetails(2)->create();
        \App\Models\Invoice::factory(3)->create();
    }
}
