@extends('layouts.app')

@section('title', 'Посты')

@section('content')
    <h1>Посты</h1>

    <p><a href="{{ route('posts.create') }}">+ Создать пост</a></p>

    <form method="GET" action="{{ route('posts.index') }}">
        <label>Категория:
            <select name="category">
                <option value="">Все категории</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }} ({{ $category->posts_count }})</option>
                @endforeach
            </select>
        </label>
        <button type="submit">Фильтр</button>
    </form>

    @if ($posts->isEmpty())
        <p>Постов нет.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Заголовок</th>
                    <th>Категория</th>
                    <th>Теги</th>
                    <th>Статус</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($posts as $post)
                    <tr>
                        <td><a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a></td>
                        <td>{{ $post->category->name }}</td>
                        <td>{{ $post->tags->pluck('name')->join(', ') }}</td>
                        <td>
                            @if ($post->isPublished())
                                Опубликован
                            @elseif ($post->published_at?->isFuture())
                                Запланирован на {{ $post->published_at->format('Y-m-d H:i') }}
                            @else
                                Черновик
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('posts.edit', $post) }}">Редактировать</a>
                            @if ($post->is_published)
                                <form style="display:inline;" method="POST" action="{{ route('posts.unpublish', $post) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit">Снять с публикации</button>
                                </form>
                            @else
                                <form style="display:inline;" method="POST" action="{{ route('posts.publish', $post) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit">Опубликовать</button>
                                </form>
                            @endif
                            <form style="display:inline;" method="POST" action="{{ route('posts.destroy', $post) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Удалить</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
