<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Product::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'category_id' => Category::factory(),
            'name' => $this->faker->name,
            'description' => $this->faker->text,
            'base_price' => $this->faker->randomFloat(2, 0, 99999999.99),
            'consumption_factor' => $this->faker->randomFloat(2, 0, 99.99),
            'image' => $this->faker->regexify('[A-Za-z0-9]{255}'),
            'is_available' => $this->faker->boolean,
        ];
    }
}
