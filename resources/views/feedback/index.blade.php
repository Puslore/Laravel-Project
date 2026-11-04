@extends('layouts.app')

@section('title', 'Все обращения')

@section('content')
    <h1>Все обращения</h1>

    @if ($submissions->isEmpty())
        <p>Обращений пока нет.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Имя</th>
                    <th>Email</th>
                    <th>Телефон</th>
                    <th>Тема</th>
                    <th>Сообщение</th>
                    <th>Согласие</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($submissions as $submission)
                    <tr>
                        <td>{{ $submission['name'] ?? '—' }}</td>
                        <td>{{ $submission['email'] ?? '—' }}</td>
                        <td>{{ $submission['phone'] ?? '—' }}</td>
                        <td>{{ $submission['topic'] ?? '—' }}</td>
                        <td>{{ $submission['message'] ?? '—' }}</td>
                        <td>{{ ($submission['consent'] ?? false) ? 'Да' : 'Нет' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
