@extends('layouts.app')

@section('title', 'Uredi avtorja')

@section('content')
    <h1>Uredi avtorja</h1>

    <form method="POST" action="{{ route('authors.update', $author) }}">
        @csrf
        @method('PUT')
        @include('authors._form')
        <button type="submit">Shrani spremembe</button>
    </form>

    <p><a href="{{ route('authors.show', $author) }}">Nazaj</a></p>
@endsection
