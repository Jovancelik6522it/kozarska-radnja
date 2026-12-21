<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Material;

class MaterialFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Material::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' => $this->faker->name,
            'color' => $this->faker->regexify('[A-Za-z0-9]{50}'),
            'price_per_dm2' => $this->faker->randomFloat(2, 0, 999999.99),
            'stock_dm2' => $this->faker->randomFloat(2, 0, 99999999.99),
            'is_available' => $this->faker->boolean,
        ];
    }
}
