<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Material;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class OrderFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Order::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'product_id' => Product::factory(),
            'material_id' => Material::factory(),
            'length_cm' => $this->faker->randomFloat(2, 0, 9999.99),
            'width_cm' => $this->faker->randomFloat(2, 0, 9999.99),
            'note' => $this->faker->text,
            'consumption_dm2' => $this->faker->randomFloat(2, 0, 999999.99),
            'price' => $this->faker->randomFloat(2, 0, 99999999.99),
            'status' => $this->faker->randomElement(["na_cekanju","prihvacena","u_izradi","spremna","preuzeta","odbijena","otkazana"]),
            'rejection_reason' => $this->faker->regexify('[A-Za-z0-9]{255}'),
            'accepted_at' => $this->faker->dateTime(),
            'started_at' => $this->faker->dateTime(),
            'finished_at' => $this->faker->dateTime(),
            'picked_up_at' => $this->faker->dateTime(),
            'rejected_at' => $this->faker->dateTime(),
            'cancelled_at' => $this->faker->dateTime(),
        ];
    }
}
