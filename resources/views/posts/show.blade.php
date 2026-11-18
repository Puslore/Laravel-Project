@extends('layouts.app')

@section('title', $post->title)

@section('content')
    <h1>{{ $post->title }}</h1>

    <p>
        Категория: <a href="{{ route('posts.index', ['category' => $post->category_id]) }}">{{ $post->category->name }}</a>
        &middot; Теги: {{ $post->tags->pluck('name')->join(', ') ?: '-' }}
        &middot; {{ $post->is_published ? 'Опубликован '.$post->published_at?->format('Y-m-d H:i') : 'Черновик' }}
    </p>

    <div>
        <p>{{ $post->body }}</p>
    </div>

    @foreach ($post->category->comments as $comment)
        <p>Комментарий к категории: <strong>{{ $comment->author }}</strong> — {{ $comment->body }}</p>
    @endforeach

    <p><a href="{{ route('posts.edit', $post) }}">Редактировать</a></p>

    <h2>Комментарии ({{ $post->comments->count() }})</h2>

    @foreach ($post->comments as $comment)
        <div>
            <p><strong>{{ $comment->author }}</strong> ({{ $comment->created_at->format('Y-m-d H:i') }})</p>
            <p>{{ $comment->body }}</p>
        </div>
    @endforeach

    <h3>Добавить комментарий</h3>
    <form method="POST" action="{{ route('posts.comments.store', $post) }}">
        @csrf
        <p>
            <label>Комментировать:
                <select name="target">
                    <option value="post">Этот пост</option>
                    <option value="category" @selected(old('target') === 'category')>Категорию: {{ $post->category->name }}</option>
                </select>
            </label>
            @error('target') <br><span class="error">{{ $message }}</span> @enderror
        </p>
        <p>
            <label>Ваше имя<br><input name="author" value="{{ old('author') }}"></label>
            @error('author') <br><span class="error">{{ $message }}</span> @enderror
        </p>
        <p>
            <label>Комментарий<br><textarea name="body" rows="3" cols="40">{{ old('body') }}</textarea></label>
            @error('body') <br><span class="error">{{ $message }}</span> @enderror
        </p>
        <button type="submit">Отправить</button>
    </form>
@endsection
