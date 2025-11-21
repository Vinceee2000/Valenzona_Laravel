<?php


namespace Database\Seeders;


use Illuminate\Database\Seeder;


class DatabaseSeeder extends Seeder
{
public function run()
{
// create categories
\App\Models\Category::factory()->count(6)->create();


// create posts
\App\Models\Post::factory()->count(30)->create();


// create comments
\App\Models\Comment::factory()->count(60)->create();
}
}
