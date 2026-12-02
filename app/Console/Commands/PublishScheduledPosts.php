<?php

namespace App\Console\Commands;

use App\Events\PostPublished;
use App\Models\Post;
use Illuminate\Console\Command;

class PublishScheduledPosts extends Command
{
    protected $signature = 'posts:publish-scheduled';

    protected $description = 'Публикует посты, время публикации которых наступило';

    public function handle(): int
    {
        $posts = Post::query()
            ->where('is_published', false)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->get();

        foreach ($posts as $post) {
            $post->update(['is_published' => true]);
            PostPublished::dispatch($post);
        }

        $this->info('Опубликовано постов: '.$posts->count());

        return self::SUCCESS;
    }
}
