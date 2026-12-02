@extends('layouts.app')

@section('title', 'Модерация комментариев')

@section('content')
    <h1>Модерация комментариев</h1>

    @if ($comments->isEmpty())
        <p>Комментариев пока нет.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Автор</th>
                    <th>Комментарий</th>
                    <th>Куда</th>
                    <th>Статус</th>
                    <th>Дата</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($comments as $comment)
                    <tr>
                        <td>{{ $comment->author }}</td>
                        <td>{{ $comment->body }}</td>
                        <td>{{ $comment->commentable?->title ?? $comment->commentable?->name ?? '—' }}</td>
                        <td>
                            {{ match ($comment->status) {
                                \App\Models\Comment::STATUS_APPROVED => 'Одобрен',
                                \App\Models\Comment::STATUS_REJECTED => 'Отклонен',
                                default => 'На модерации',
                            } }}
                        </td>
                        <td>{{ $comment->created_at->format('Y-m-d H:i') }}</td>
                        <td>
                            <form style="display:inline;" method="POST" action="{{ route('comments.approve', $comment) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit">Одобрить</button>
                            </form>
                            <form style="display:inline;" method="POST" action="{{ route('comments.reject', $comment) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit">Отклонить</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
