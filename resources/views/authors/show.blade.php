@extends('layouts.app')

@section('title', $author->full_name)

@section('content')

<h1 class="text-3xl font-bold">
    {{ $author->full_name }}
</h1>

<h2 class="text-2xl font-bold mt-6">
    Libros
</h2>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

@foreach($author->books as $book)

    <x-book-card :book="$book" />

@endforeach

</div>

@endsection