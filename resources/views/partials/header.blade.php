<header>
    <a href="{{ route('home') }}">
        <svg width="38" height="38" viewBox="0 0 38 38">
            <rect width="38" height="38" rx="10" fill="#2563eb"/>
            <path d="M11 27V11h16v4H16v3h9v4h-9v5h-5Z" fill="#fff"/>
        </svg>
        <span>{{ config('app.name') }}</span>
    </a>

    <nav>
        <a href="{{ route('home') }}">Главная</a>
        <a href="{{ route('posts.index') }}">Посты</a>
        <a href="{{ route('posts.trash') }}">Корзина</a>
        <a href="{{ route('comments.index') }}">Модерация</a>
        <a href="{{ route('feedback.create') }}">Обратная связь</a>
        <a href="{{ route('submissions.index') }}">Все обращения</a>
    </nav>
</header>
