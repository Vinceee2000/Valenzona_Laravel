<?php


namespace Database\Factories;


use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;


class CommentFactory extends Factory
{
public function definition()
{
    return [
        'post_id' => Post::inRandomOrder()->first()?->id ?? Post::factory(),
        'author_name' => $this->faker->name,
        'author_email' => $this->faker->safeEmail,
        'body' => $this->faker->sentences(2, true),
        'approved' => $this->faker->boolean(70),
    ];
}
}
