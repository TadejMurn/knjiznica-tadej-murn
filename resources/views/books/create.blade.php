@extends('layouts.app')

@section('title', 'Nova knjiga')

@section('content')
    <a href="{{ route('books.index') }}" class="povratek">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"></path></svg>
        Vse knjige
    </a>

    <div class="glava-strani">
        <h1>Nova knjiga</h1>
    </div>

    <form method="POST" action="{{ route('books.store') }}" class="obrazec panel">
        @csrf
        @include('books._form')
        <div class="akcije">
            <button type="submit">Dodaj knjigo</button>
            <a href="{{ route('books.index') }}">Prekliči</a>
        </div>
    </form>
@endsection
