<?php

namespace Database\Seeders;

use App\Laravel\Models\Article;
use App\Laravel\Models\User;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $authors = User::query()->pluck('id')->all();
        $remaining = max(0, 100 - Article::withTrashed()->count());

        for ($i = 0; $i < $remaining; $i++) {
            $article = new Article();
            $article->forceFill([
                'user_id' => $authors === [] ? null : fake()->randomElement($authors),
                'name' => fake()->sentence(2),
                'description' => fake()->paragraphs(2, true),
                'status' => 'active',
                'is_featured' => false,
            ])->save();
        }
    }
}
