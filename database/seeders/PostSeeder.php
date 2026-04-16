<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $userId = User::query()->inRandomOrder()->value('id') ?? User::factory()->create()->id;

        Post::create([
            'user_id' => $userId,
            'title' => 'Getting Started with Laravel',
            'description' => 'Laravel makes building web applications clean and simple. It provides an expressive, elegant syntax that makes development enjoyable and productive.',
        ]);

        Post::create([
            'user_id' => $userId,
            'title' => 'Why Routing Matters',
            'description' => 'Routes define how users move through your application pages. They map HTTP requests to controller actions, forming the backbone of your application\'s navigation.',
        ]);

        Post::create([
            'user_id' => $userId,
            'title' => 'Blade Basics',
            'description' => 'Blade is Laravel\'s simple yet powerful templating engine. It lets you write readable templates with minimal PHP code while supporting inheritance and sections.',
        ]);

        Post::create([
            'user_id' => $userId,
            'title' => 'Understanding Resource Controllers',
            'description' => 'Resource controllers streamline CRUD operations by providing a standardized way to handle create, read, update, and delete operations with minimal boilerplate code.',
        ]);

        Post::create([
            'user_id' => $userId,
            'title' => 'Database Migrations',
            'description' => 'Migrations provide version control for your database schema. They allow you to define and modify database tables programmatically in PHP rather than raw SQL.',
        ]);
    }
}
