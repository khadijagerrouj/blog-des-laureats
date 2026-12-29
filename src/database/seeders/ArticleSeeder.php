<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'title' => 'My Journey in Web Development',
                'slug' => 'my-journey-web-development',
                'excerpt' => 'Discover my experience in web development.',
                'content' => 'My experience in learning web development.',
                'author_name' => 'Sara Ahmed',
                'reading_time' => 3,
                'is_published' => true,
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'Learning Laravel',
                'slug' => 'learning-laravel',
                'excerpt' => 'My first steps with Laravel.',
                'content' => 'Laravel is a powerful PHP framework.',
                'author_name' => 'Youssef Ali',
                'reading_time' => 2,
                'is_published' => true,
                'published_at' => now()->subDays(4),
            ],
            [
                'title' => 'Understanding PHP',
                'slug' => 'understanding-php',
                'excerpt' => 'Learn the basics of PHP.',
                'content' => 'PHP is a server-side programming language.',
                'author_name' => 'Salma Karim',
                'reading_time' => 2,
                'is_published' => true,
                'published_at' => now()->subDays(3),
            ],
            [
                'title' => 'Introduction to MySQL',
                'slug' => 'introduction-to-mysql',
                'excerpt' => 'Discover relational databases.',
                'content' => 'MySQL is a relational database system.',
                'author_name' => 'Omar Hassan',
                'reading_time' => 2,
                'is_published' => true,
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => 'Getting Started with Eloquent',
                'slug' => 'getting-started-eloquent',
                'excerpt' => 'Discover Laravel Eloquent ORM.',
                'content' => 'Eloquent helps us work with database records.',
                'author_name' => 'Nadia Amrani',
                'reading_time' => 2,
                'is_published' => true,
                'published_at' => now()->subDay(),
            ],
            [
                'title' => 'My Future Article',
                'slug' => 'my-future-article',
                'excerpt' => 'An article not published yet.',
                'content' => 'This article is still a draft.',
                'author_name' => 'Sara Ahmed',
                'reading_time' => 1,
                'is_published' => false,
                'published_at' => null,
            ],
        ];

        foreach ($articles as $article) {
            Article::query()->updateOrCreate(
                ['slug' => $article['slug']],
                $article
            );
        }
    }
}
