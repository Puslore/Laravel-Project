@extends('layouts.app')

@section('title', $post->title)

@section('content')
    <h1>{{ $post->title }}</h1>

    <p>
        Категория: <a href="{{ route('posts.index', ['category' => $post->category_id]) }}">{{ $post->category->name }}</a>
        &middot; Теги: {{ $post->tags->pluck('name')->join(', ') ?: '-' }}
        &middot;
        @if ($post->isPublished())
            Опубликован {{ $post->published_at?->format('Y-m-d H:i') }}
        @elseif ($post->published_at?->isFuture())
            Запланирован на {{ $post->published_at->format('Y-m-d H:i') }}
        @else
            Черновик
        @endif
    </p>

    <div>
        <p>{{ $post->body }}</p>
    </div>

    <p><a href="{{ route('posts.edit', $post) }}">Редактировать</a></p>

    @if ($post->isPublished())
        @foreach ($post->category->comments as $comment)
            <p>Комментарий к категории: <strong>{{ $comment->author }}</strong> — {{ $comment->body }}</p>
        @endforeach

        <h2>Комментарии ({{ $post->comments->count() }})</h2>

        @forelse ($post->comments as $comment)
            <div>
                <p><strong>{{ $comment->author }}</strong> ({{ $comment->created_at->format('Y-m-d H:i') }})</p>
                <p>{{ $comment->body }}</p>
            </div>
        @empty
            <p>Комментариев пока нет.</p>
        @endforelse

        <h3>Добавить комментарий</h3>
        <p>Комментарий появится после проверки модератором.</p>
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
    @else
        <p>Комментарии доступны после публикации поста.</p>
    @endif
@endsection
