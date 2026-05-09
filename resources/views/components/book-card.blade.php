@props(['book'])

<a
    href="{{ route('books.show', $book) }}"
    class="block bg-white rounded shadow p-4"
>

<h2 class="font-bold text-lg">
    {{ $book->title }}
</h2>

<p class="text-sm text-slate-600">
    @foreach($book->authors as $author)

        {{ $author->full_name }}

    @endforeach
</p>

<div class="mt-2">

    <x-category-badge :category="$book->category" />

</div>

</a>