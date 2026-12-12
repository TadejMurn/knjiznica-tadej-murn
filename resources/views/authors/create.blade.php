@extends('layouts.app')

@section('title', 'Nov avtor')

@section('content')
    <a href="{{ route('authors.index') }}" class="povratek">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"></path></svg>
        Vsi avtorji
    </a>

    <div class="glava-strani">
        <h1>Nov avtor</h1>
    </div>

    <form method="POST" action="{{ route('authors.store') }}" class="obrazec panel">
        @csrf
        @include('authors._form')
        <div class="akcije">
            <button type="submit">Dodaj avtorja</button>
            <a href="{{ route('authors.index') }}">Prekliči</a>
        </div>
    </form>
@endsection
