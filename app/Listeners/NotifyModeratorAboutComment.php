<?php

namespace App\Listeners;

use App\Events\CommentSubmitted;
use Illuminate\Support\Facades\Log;

class NotifyModeratorAboutComment
{
    public function handle(CommentSubmitted $event): void
    {
        Log::info('Комментарий ожидает модерации', [
            'comment_id' => $event->comment->id,
            'author' => $event->comment->author,
        ]);
    }
}
