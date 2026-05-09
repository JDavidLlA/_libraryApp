@extends('layouts.app')

@section('title', 'Autores')

@section('content')

<h1 class="text-3xl font-bold mb-6">
    Autores
</h1>

<table class="w-full border">

<tr>
    <th>Nombre</th>
    <th>Libros</th>
</tr>

@foreach($authors as $author)

<tr>
    <td>{{ $author->full_name }}</td>
    <td>{{ $author->books_count }}</td>
</tr>

@endforeach

</table>

@endsection