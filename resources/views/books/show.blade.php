@extends('layouts.app')

@section('title', $book->title)

@section('content')
    @php
        $jeziki = ['sl' => 'slovenščina', 'hr' => 'hrvaščina', 'en' => 'angleščina', 'de' => 'nemščina', 'it' => 'italijanščina'];
    @endphp

    <h1>{{ $book->title }}</h1>
    @if ($book->subtitle)
        <p><em>{{ $book->subtitle }}</em></p>
    @endif

    <p><strong>Avtor:</strong>
        @if ($book->author)
            <a href="{{ route('authors.show', $book->author) }}">{{ $book->author->first_name }} {{ $book->author->last_name }}</a>
        @else
            izbrisan avtor
        @endif
    </p>
    <p><strong>ISBN:</strong> {{ $book->isbn }}</p>
    <p><strong>Jezik:</strong> {{ $jeziki[$book->language] ?? $book->language }}</p>
    <p><strong>Število strani:</strong> {{ $book->pages }}</p>
    <p><strong>Število izvodov:</strong> {{ $book->copies }}</p>
    <p><strong>Na voljo za izposojo:</strong> {{ $book->is_available ? 'da' : 'ne' }}</p>
    <p><strong>Datum izida:</strong> {{ $book->published_at?->format('d. m. Y') ?? '-' }}</p>

    <div class="grid">
        <a href="{{ route('books.edit', $book) }}" role="button">Uredi</a>
        <form method="POST" action="{{ route('books.destroy', $book) }}" onsubmit="return confirm('Ali res želite izbrisati to knjigo?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="secondary">Izbriši</button>
        </form>
    </div>
@endsection
