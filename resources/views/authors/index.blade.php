@extends('layouts.app')

@section('title', 'Avtorji')

@section('content')
    <div class="glava-strani">
        <h1>Avtorji</h1>
        <p>{{ $authors->count() }} avtorjev v katalogu knjižnice.</p>
        <a href="{{ route('authors.create') }}" role="button">Dodaj avtorja</a>
    </div>

    @if ($authors->isEmpty())
        <div class="prazno">
            <h3>Ni še nobenega avtorja.</h3>
            <p>Dodaj prvega avtorja, nato mu lahko dodeliš knjige.</p>
        </div>
    @else
        <div class="tabela">
            <table>
                <thead>
                    <tr>
                        <th>Avtor</th>
                        <th>Letnica rojstva</th>
                        <th>Knjig</th>
                        <th>Stanje</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($authors as $author)
                        <tr>
                            <td>
                                <a href="{{ route('authors.show', $author) }}" class="oseba">
                                    <span class="zacetnice">{{ mb_substr($author->first_name, 0, 1) }}{{ mb_substr($author->last_name, 0, 1) }}</span>
                                    <span>{{ $author->first_name }} {{ $author->last_name }}</span>
                                </a>
                            </td>
                            <td>{{ $author->birth_year ?? 'ni podatka' }}</td>
                            <td>{{ $author->books_count }}</td>
                            <td>
                                @if ($author->is_active)
                                    <span class="stanje stanje-da">aktiven</span>
                                @else
                                    <span class="stanje stanje-ne">neaktiven</span>
                                @endif
                            </td>
                            <td><a href="{{ route('authors.edit', $author) }}">Uredi</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
