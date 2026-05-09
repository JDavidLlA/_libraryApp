<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Inicio') - Biblioteca</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">

<nav class="bg-slate-900 text-white shadow-md">
    <div class="container mx-auto px-4 py-3 flex items-center justify-between">

        <a href="{{ route('books.index') }}"
           class="text-xl font-bold">
            Biblioteca
        </a>

        <div class="flex items-center gap-6">
            <a href="{{ route('books.index') }}">
                Catálogo
            </a>

            <a href="{{ route('authors.index') }}">
                Autores
            </a>
        </div>

    </div>
</nav>

<main class="container mx-auto px-4 py-8 flex-grow">
    @yield('content')
</main>

<footer class="bg-slate-900 text-slate-300 mt-12 py-6">
    <div class="container mx-auto px-4 text-center text-sm">
        © {{ date('Y') }} INF560
    </div>
</footer>

</body>
</html>