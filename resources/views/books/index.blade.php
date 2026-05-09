@extends('layouts.app')

@section('title', 'Catálogo')

@section('content')

<h1 class="text-3xl font-bold mb-6">
    Catálogo de Libros
</h1>

@if($books->isEmpty())

    <p>No hay libros.</p>

@else

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    @foreach($books as $book)

        <x-book-card :book="$book" />

    @endforeach

</div>

<div class="mt-6">
    {{ $books->links() }}
</div>

@endif

@endsection