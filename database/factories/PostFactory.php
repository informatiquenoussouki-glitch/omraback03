<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PostFactory extends Factory
{
    protected $model = Post::class;

    public function definition(): array
    {
        $title = $this->faker->sentence(6);
        $cats = ['omra','economique','confort','ramadan'];
        $status = $this->faker->boolean(70) ? 'published' : 'draft';
        return [
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::random(4),
            'excerpt' => $this->faker->paragraph(),
            'content' => '<p>'.$this->faker->paragraphs(6, true).'</p>',
            'category' => $this->faker->randomElement($cats),
            'status' => $status,
            'published_at' => $status==='published' ? now()->subDays(rand(0,30)) : null,
            'reading_time' => rand(2,7),
            'seo_title' => $title,
            'meta_description' => $this->faker->sentence(15),
            'user_id' => User::query()->inRandomOrder()->value('id') ?? 1,
        ];
    }
}
