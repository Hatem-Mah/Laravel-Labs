<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PostFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::query()->inRandomOrder()->value('id') ?? User::factory(),
            'title' => 'Post ' . Str::upper(Str::random(8)),
            'description' => 'This is a generated post description with enough characters for validation. Ref ' . Str::random(16),
        ];
    }
}
