@extends('layouts.app')

@section('title', 'Обратная связь')

@section('content')
    <h1>Обратная связь</h1>

    <form method="POST" action="{{ route('feedback.store') }}">
        @csrf

        <div>
            <label for="name">Имя</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}">
            @error('name')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}">
            @error('email')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="phone">Телефон</label>
            <input id="phone" name="phone" type="tel" value="{{ old('phone') }}">
            @error('phone')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="topic">Тема</label>
            <select id="topic" name="topic">
                <option value="">Выберите тему</option>
                @foreach ($topics as $topic)
                    <option value="{{ $topic }}" @selected(old('topic') === $topic)>{{ $topic }}</option>
                @endforeach
            </select>
            @error('topic')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="message">Сообщение</label>
            <textarea id="message" name="message" rows="6">{{ old('message') }}</textarea>
            @error('message')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="consent">
                <input id="consent" name="consent" type="checkbox" value="1" @checked(old('consent'))>
                Согласен на обработку персональных данных
            </label>
            @error('consent')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">Отправить</button>
    </form>
@endsection
