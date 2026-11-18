@extends('layouts.app')

@section('title', 'Новый пост')

@section('content')
    <h1>Новый пост</h1>

    <form method="POST" action="{{ route('posts.store') }}">
        @include('posts._form')
    </form>
@endsection
