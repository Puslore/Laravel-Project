@extends('layouts.app')

@section('title', 'Корзина')

@section('content')
    <h1>Корзина</h1>

    @if ($posts->isEmpty())
        <p>Корзина пуста.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Заголовок</th>
                    <th>Категория</th>
                    <th>Удален</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($posts as $post)
                    <tr>
                        <td>{{ $post->title }}</td>
                        <td>{{ $post->category->name }}</td>
                        <td>{{ $post->deleted_at->format('Y-m-d H:i') }}</td>
                        <td>
                            <form style="display:inline;" method="POST" action="{{ route('posts.restore', $post) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit">Восстановить</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
