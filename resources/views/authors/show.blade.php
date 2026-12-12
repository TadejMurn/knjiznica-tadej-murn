@extends('layouts.app')

@section('title', $author->first_name . ' ' . $author->last_name)

@section('content')
    @php
        $jeziki = ['sl', 'hr', 'en', 'de', 'it'];
    @endphp

    <a href="{{ route('authors.index') }}" class="povratek">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"></path></svg>
        Vsi avtorji
    </a>

    <div class="podrobnosti">
        <span class="zacetnice zacetnice-velike">{{ mb_substr($author->first_name, 0, 1) }}{{ mb_substr($author->last_name, 0, 1) }}</span>

        <div>
            <h1>{{ $author->first_name }} {{ $author->last_name }}</h1>

            <div class="panel">
                <dl class="podatki">
                    <dt>E-naslov</dt>
                    <dd>{{ $author->email ?? 'ni podatka' }}</dd>
                    <dt>Letnica rojstva</dt>
                    <dd>{{ $author->birth_year ?? 'ni podatka' }}</dd>
                    <dt>Stanje</dt>
                    <dd>
                        @if ($author->is_active)
                            <span class="stanje stanje-da">aktiven</span>
                        @else
                            <span class="stanje stanje-ne">neaktiven</span>
                        @endif
                    </dd>
                    <dt>Biografija</dt>
                    <dd>{{ $author->bio ?? 'ni podatka' }}</dd>
                </dl>

                <div class="akcije">
                    <a href="{{ route('authors.edit', $author) }}" role="button">Uredi avtorja</a>
                    <form method="POST" action="{{ route('authors.destroy', $author) }}" onsubmit="return confirm('Ali res želite izbrisati tega avtorja?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="gumb-nevaren">Izbriši</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <section class="razdelek">
        <h2>Knjige</h2>
        @if ($author->books->isEmpty())
            <div class="prazno">
                <p>Ta avtor še nima knjig v katalogu.</p>
            </div>
        @else
            <div class="police police-mala">
                @foreach ($author->books as $book)
                    <a href="{{ route('books.show', $book) }}" class="platnica {{ in_array($book->language, $jeziki) ? 'jezik-' . $book->language : 'jezik-drugo' }}">
                        <span class="platnica-naslov">{{ $book->title }}</span>
                        <span class="platnica-avtor">{{ $book->published_at?->format('Y') }}</span>
                    </a>
                @endforeach
            </div>
        @endif
    </section>
@endsection
