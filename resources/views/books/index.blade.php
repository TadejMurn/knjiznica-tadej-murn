@extends('layouts.app')

@section('title', 'Knjige')

@section('content')
    @php
        $jeziki = ['sl' => 'slovenščina', 'hr' => 'hrvaščina', 'en' => 'angleščina', 'de' => 'nemščina', 'it' => 'italijanščina'];
    @endphp

    <div class="glava-strani">
        <h1>Knjige</h1>
        <p>{{ $books->total() }} naslovov v katalogu knjižnice.</p>
        <a href="{{ route('books.create') }}" role="button">Dodaj knjigo</a>
    </div>

    <form method="GET" action="{{ route('books.index') }}" class="iskanje">
        <input type="search" name="search" value="{{ request('search') }}" placeholder="Išči po naslovu" aria-label="Išči po naslovu">
        <button type="submit">Išči</button>
    </form>

    <ul class="legenda" aria-label="Barva platnice pomeni jezik">
        @foreach ($jeziki as $koda => $ime)
            <li><span class="vzorec jezik-{{ $koda }}"></span>{{ $ime }}</li>
        @endforeach
    </ul>

    @if ($books->isEmpty())
        <div class="prazno">
            @if (request('search'))
                <h3>Za »{{ request('search') }}« ni zadetkov.</h3>
                <p>Preveri črkovanje ali <a href="{{ route('books.index') }}">prikaži vse knjige</a>.</p>
            @else
                <h3>Katalog je prazen.</h3>
                <p>Dodaj prvo knjigo in prikazala se bo tukaj.</p>
            @endif
        </div>
    @else
        <div class="police">
            @foreach ($books as $book)
                @php
                    $razred = array_key_exists($book->language, $jeziki) ? 'jezik-' . $book->language : 'jezik-drugo';
                @endphp
                <div class="knjiga">
                    <a href="{{ route('books.show', $book) }}" class="platnica {{ $razred }}" aria-label="{{ $book->title }}">
                        <span class="platnica-naslov">
                            {{ $book->title }}
                            @if ($book->subtitle)
                                <span class="platnica-podnaslov">{{ $book->subtitle }}</span>
                            @endif
                        </span>
                        <span class="platnica-avtor">{{ $book->author ? $book->author->last_name : '' }}</span>
                    </a>

                    <h3><a href="{{ route('books.show', $book) }}">{{ $book->title }}</a></h3>
                    <p>{{ $book->author ? $book->author->first_name . ' ' . $book->author->last_name : 'izbrisan avtor' }}</p>
                    <p>{{ $jeziki[$book->language] ?? $book->language }}, {{ $book->pages }} strani</p>

                    @if ($book->is_available)
                        <span class="stanje stanje-da">Na voljo za izposojo</span>
                    @else
                        <span class="stanje stanje-ne">Ni na voljo</span>
                    @endif

                    <div class="knjiga-povezave">
                        <a href="{{ route('books.show', $book) }}">Podrobnosti</a>
                        <a href="{{ route('books.edit', $book) }}">Uredi</a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <nav class="ostranjevanje" aria-label="Strani">
        <span>
            @if ($books->previousPageUrl())
                <a href="{{ $books->previousPageUrl() }}">Prejšnja</a>
            @endif
        </span>
        <span>Stran {{ $books->currentPage() }} od {{ $books->lastPage() }}</span>
        <span>
            @if ($books->nextPageUrl())
                <a href="{{ $books->nextPageUrl() }}">Naslednja</a>
            @endif
        </span>
    </nav>
@endsection
