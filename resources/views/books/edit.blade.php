@extends('layouts.app')

@section('title', 'Uredi knjigo')

@section('content')
    <a href="{{ route('books.show', $book) }}" class="povratek">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"></path></svg>
        {{ $book->title }}
    </a>

    <div class="glava-strani">
        <h1>Uredi knjigo</h1>
    </div>

    <form method="POST" action="{{ route('books.update', $book) }}" class="obrazec panel">
        @csrf
        @method('PUT')
        @include('books._form')
        <div class="akcije">
            <button type="submit">Shrani spremembe</button>
            <a href="{{ route('books.show', $book) }}">Prekliči</a>
        </div>
    </form>
@endsection
