<?php

namespace App\Http\Controllers;

use App\Events\CommentModerated;
use App\Events\CommentSubmitted;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index(): View
    {
        return view('comments.index', [
            'comments' => Comment::with('commentable')->latest()->get(),
        ]);
    }

    public function store(Request $request, Post $post): RedirectResponse
    {
        abort_unless($post->isPublished(), 404);

        $data = $request->validate([
            'author' => 'required|string|max:50',
            'body' => 'required|string|max:1000',
            'target' => 'sometimes|required|in:post,category',
        ]);

        $commentable = ($data['target'] ?? 'post') === 'category' ? $post->category : $post;
        unset($data['target']);
        $comment = $commentable->comments()->create($data);

        CommentSubmitted::dispatch($comment);

        return redirect()->route('posts.show', $post)->with('success', 'Комментарий отправлен на модерацию.');
    }

    public function approve(Comment $comment): RedirectResponse
    {
        $comment->update(['status' => Comment::STATUS_APPROVED]);
        CommentModerated::dispatch($comment);

        return back()->with('success', 'Комментарий одобрен.');
    }

    public function reject(Comment $comment): RedirectResponse
    {
        $comment->update(['status' => Comment::STATUS_REJECTED]);
        CommentModerated::dispatch($comment);

        return back()->with('success', 'Комментарий отклонен.');
    }
}
