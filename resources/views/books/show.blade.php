@extends('layouts.app')

@section('title', $book->title)

@section('content')
    @php
        $jeziki = ['sl' => 'slovenščina', 'hr' => 'hrvaščina', 'en' => 'angleščina', 'de' => 'nemščina', 'it' => 'italijanščina'];
        $razred = array_key_exists($book->language, $jeziki) ? 'jezik-' . $book->language : 'jezik-drugo';
    @endphp

    <a href="{{ route('books.index') }}" class="povratek">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"></path></svg>
        Vse knjige
    </a>

    <div class="podrobnosti">
        <div class="platnica {{ $razred }}">
            <span class="platnica-naslov">{{ $book->title }}</span>
            <span class="platnica-avtor">{{ $book->author ? $book->author->first_name . ' ' . $book->author->last_name : 'izbrisan avtor' }}</span>
        </div>

        <div>
            <h1>{{ $book->title }}</h1>
            @if ($book->subtitle)
                <p class="podnaslov">{{ $book->subtitle }}</p>
            @endif

            <div class="panel">
                <dl class="podatki">
                    <dt>Avtor</dt>
                    <dd>
                        @if ($book->author)
                            <a href="{{ route('authors.show', $book->author) }}">{{ $book->author->first_name }} {{ $book->author->last_name }}</a>
                        @else
                            izbrisan avtor
                        @endif
                    </dd>
                    <dt>ISBN</dt>
                    <dd>{{ $book->isbn }}</dd>
                    <dt>Jezik</dt>
                    <dd>{{ $jeziki[$book->language] ?? $book->language }}</dd>
                    <dt>Število strani</dt>
                    <dd>{{ $book->pages }}</dd>
                    <dt>Število izvodov</dt>
                    <dd>{{ $book->copies }}</dd>
                    <dt>Izposoja</dt>
                    <dd>
                        @if ($book->is_available)
                            <span class="stanje stanje-da">na voljo</span>
                        @else
                            <span class="stanje stanje-ne">ni na voljo</span>
                        @endif
                    </dd>
                    <dt>Datum izida</dt>
                    <dd>{{ $book->published_at?->format('d. m. Y') ?? 'ni podatka' }}</dd>
                </dl>

                <div class="akcije">
                    <a href="{{ route('books.edit', $book) }}" role="button">Uredi knjigo</a>
                    <form method="POST" action="{{ route('books.destroy', $book) }}" onsubmit="return confirm('Ali res želite izbrisati to knjigo?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="gumb-nevaren">Izbriši</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
