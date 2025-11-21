<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = $this->faker->sentence(6);

        return [
            'title'       => $title,
            'slug'        => Str::slug($title . '-' . $this->faker->unique()->numerify('###')),
            'excerpt'     => $this->faker->text(120),
            'content'     => $this->faker->paragraphs(4, true),
            'category_id' => Category::inRandomOrder()->first()?->id ?? Category::factory(),
            'cover_image' => null,
        ];
    }
}
