<?php

namespace App\Listeners;

use App\Events\CommentModerated;
use Illuminate\Support\Facades\Log;

class LogCommentModerated
{
    public function handle(CommentModerated $event): void
    {
        Log::info('Комментарий промодерирован', [
            'comment_id' => $event->comment->id,
            'status' => $event->comment->status,
        ]);
    }
}
