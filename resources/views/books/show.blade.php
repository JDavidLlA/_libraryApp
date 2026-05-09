@extends('layouts.app')

@section('title', $book->title)

@section('content')

<h1 class="text-3xl font-bold">
    {{ $book->title }}
</h1>

<p class="mt-2">
    Categoría:
    {{ $book->category->name ?? 'Sin categoría' }}
</p>

<p class="mt-2">
    Estado:
    {{ $book->status }}
</p>

<h2 class="text-xl font-bold mt-6">
    Autores
</h2>

<ul>

@foreach($book->authors as $author)

<li>
    {{ $author->full_name }}
</li>

@endforeach

</ul>

@endsection