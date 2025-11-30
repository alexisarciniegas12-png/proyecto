<?php

namespace Database\Factories;

use App\Models\Invoice;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

class InvoiceFactory extends Factory
{
    protected $model = Invoice::class;

    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'invoice_date' => $this->faker->dateTimeBetween('now', '+1 month'),
            'total' => $this->faker->randomFloat(2, 20, 1000),
            'payment_method' => $this->faker->randomElement(['cash', 'card', 'transfer']),
        ];
    }
}
