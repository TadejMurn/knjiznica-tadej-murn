@extends('layouts.app')

@section('title', 'Uredi avtorja')

@section('content')
    <a href="{{ route('authors.show', $author) }}" class="povratek">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"></path></svg>
        {{ $author->first_name }} {{ $author->last_name }}
    </a>

    <div class="glava-strani">
        <h1>Uredi avtorja</h1>
    </div>

    <form method="POST" action="{{ route('authors.update', $author) }}" class="obrazec panel">
        @csrf
        @method('PUT')
        @include('authors._form')
        <div class="akcije">
            <button type="submit">Shrani spremembe</button>
            <a href="{{ route('authors.show', $author) }}">Prekliči</a>
        </div>
    </form>
@endsection
