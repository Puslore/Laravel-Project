@extends('layouts.app')

@section('title', 'Главная')

@section('content')
    <h1>Форум</h1>
    <p><a href="{{ route('posts.index') }}">Перейти к списку постов</a> или оставить <a href="{{ route('feedback.create') }}">обратную связь</a>.</p>

    <h2>Категории</h2>
    <ul>
        @foreach ($categories as $category)
            <li><a href="{{ route('posts.index', ['category' => $category->id]) }}">{{ $category->name }}</a> ({{ $category->posts_count }})</li>
        @endforeach
    </ul>

    <h2>Свежие публикации</h2>
    <ul>
        @forelse ($posts as $post)
            <li>
                <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
                ({{ $post->category->name }})
            </li>
        @empty
            <li>Постов пока нет.</li>
        @endforelse
    </ul>
@endsection
