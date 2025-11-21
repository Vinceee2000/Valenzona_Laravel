<?php


namespace Database\Factories;


use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;


class CategoryFactory extends Factory
{
public function definition()
{
$name = $this->faker->unique()->words(2, true);
    return [
        'name' => ucfirst($name),
        'slug' => Str::slug($name) . '-' . $this->faker->unique()->numerify('##'),
        'description' => $this->faker->sentence(10),
        'image' => null,
    ];
}
}
