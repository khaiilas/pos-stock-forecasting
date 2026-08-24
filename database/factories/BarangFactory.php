<?php

namespace Database\Factories;

use App\Models\Barang;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Barang>
 */
class BarangFactory extends Factory
{
    protected $model = Barang::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "name" => $this->faker->word,
            "code" => "12345-", $this->faker->word,
            "stock" => $this->faker->randomNumber(),
            "stock_min" => $this->faker->randomNumber(),
            "category_id" => $this->faker->randomElement(Category::pluck('id')),
        ];
    }
}
