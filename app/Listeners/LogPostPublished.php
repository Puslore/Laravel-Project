<?php

namespace App\Listeners;

use App\Events\PostPublished;
use Illuminate\Support\Facades\Log;

class LogPostPublished
{
    public function handle(PostPublished $event): void
    {
        Log::info('Пост опубликован', [
            'post_id' => $event->post->id,
            'title' => $event->post->title,
        ]);
    }
}
