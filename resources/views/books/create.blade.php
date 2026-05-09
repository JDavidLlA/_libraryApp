@extends('layouts.app')

@section('title', 'Registrar libro')

@section('content')

<h1 class="text-3xl font-bold mb-6">
    Registrar Libro
</h1>

<form class="space-y-4">

<input
    type="text"
    disabled
    placeholder="Título"
    class="border p-2 w-full bg-slate-100"
>

<button
    disabled
    class="bg-slate-400 text-white px-4 py-2 rounded"
>
    Guardar
</button>

</form>

@endsection