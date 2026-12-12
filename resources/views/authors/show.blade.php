@extends('layouts.app')

@section('title', $author->first_name . ' ' . $author->last_name)

@section('content')
    <h1>{{ $author->first_name }} {{ $author->last_name }}</h1>

    <p><strong>E-naslov:</strong> {{ $author->email ?? '-' }}</p>
    <p><strong>Letnica rojstva:</strong> {{ $author->birth_year ?? '-' }}</p>
    <p><strong>Aktiven:</strong> {{ $author->is_active ? 'da' : 'ne' }}</p>
    <p><strong>Biografija:</strong> {{ $author->bio ?? '-' }}</p>

    <h2>Knjige</h2>
    @forelse ($author->books as $book)
        <p><a href="{{ route('books.show', $book) }}">{{ $book->title }}</a></p>
    @empty
        <p>Avtor nima knjig.</p>
    @endforelse

    <div class="grid">
        <a href="{{ route('authors.edit', $author) }}" role="button">Uredi</a>
        <form method="POST" action="{{ route('authors.destroy', $author) }}" onsubmit="return confirm('Ali res želite izbrisati tega avtorja?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="secondary">Izbriši</button>
        </form>
    </div>
@endsection
