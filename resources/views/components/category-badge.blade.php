
@props(['category'])

@if($category)

<span
    class="text-white px-2 py-1 rounded text-xs"
    style="background-color: {{ $category->color ?? '#475569' }}"
>
    {{ $category->name }}
</span>

@endif