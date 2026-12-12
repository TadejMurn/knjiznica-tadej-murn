@extends('layouts.app')

@section('title', 'Nov avtor')

@section('content')
    <h1>Nov avtor</h1>

    <form method="POST" action="{{ route('authors.store') }}">
        @csrf
        @include('authors._form')
        <button type="submit">Shrani</button>
    </form>

    <p><a href="{{ route('authors.index') }}">Nazaj na seznam</a></p>
@endsection
