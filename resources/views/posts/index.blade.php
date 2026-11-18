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
                    <th>Опубликован</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($posts as $post)
                    <tr>
                        <td><a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a></td>
                        <td>{{ $post->category->name }}</td>
                        <td>{{ $post->tags->pluck('name')->join(', ') }}</td>
                        <td>{{ $post->is_published ? 'Да' : 'Нет' }}</td>
                        <td>
                            <a href="{{ route('posts.edit', $post) }}">Редактировать</a>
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
