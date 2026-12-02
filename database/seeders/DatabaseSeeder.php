<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Tag;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $news = Category::create(['name' => 'Новости']);
        $help = Category::create(['name' => 'Помощь']);

        $general = Tag::create(['name' => 'Общее']);
        $mysql = Tag::create(['name' => 'MySQL']);
        Tag::create(['name' => 'Laravel']);

        $post = $help->posts()->create([
            'title' => 'Первый пост на форуме',
            'body' => 'Текст первого поста с моделями, связями и базой данных.',
            'is_published' => true,
            'published_at' => now(),
        ]);
        $post->tags()->attach([$general->id, $mysql->id]);
        $post->comments()->create([
            'author' => 'Иван',
            'body' => 'Отличный пост!',
            'status' => Comment::STATUS_APPROVED,
        ]);

        $draft = $news->posts()->create([
            'title' => 'Черновик новости',
            'body' => 'Скоро опубликуем.',
            'is_published' => false,
        ]);
        $draft->tags()->attach($general->id);

        $news->comments()->create([
            'author' => 'Анна',
            'body' => 'Ждем новостей.',
            'status' => Comment::STATUS_APPROVED,
        ]);
    }
}
