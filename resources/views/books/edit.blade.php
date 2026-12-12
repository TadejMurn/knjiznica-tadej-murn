@extends('layouts.app')

@section('title', 'Uredi knjigo')

@section('content')
    <h1>Uredi knjigo</h1>

    <form method="POST" action="{{ route('books.update', $book) }}">
        @csrf
        @method('PUT')
        @include('books._form')
        <button type="submit">Shrani spremembe</button>
    </form>

    <p><a href="{{ route('books.show', $book) }}">Nazaj</a></p>
@endsection
