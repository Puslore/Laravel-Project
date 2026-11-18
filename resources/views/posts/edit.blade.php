@extends('layouts.app')

@section('title', 'Редактировать пост')

@section('content')
    <h1>Редактировать пост</h1>

    <form method="POST" action="{{ route('posts.update', $post) }}">
        @method('PUT')
        @include('posts._form')
    </form>
@endsection
