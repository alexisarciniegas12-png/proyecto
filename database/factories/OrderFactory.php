<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\User;
use App\Models\Reservation;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'reservation_id' => Reservation::factory(),
            'status' => $this->faker->randomElement(['Pending', 'Delivered', 'Cancelled']),
            'order_date' => $this->faker->dateTimeBetween('-1 month', 'now'),
        ];
    }
}
