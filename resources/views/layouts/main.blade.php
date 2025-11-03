<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio - @yield('title')</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Space Mono', monospace; }
        .brutal-border { border: 2px solid #374151; }
    </style>
</head>

<body class="bg-gray-900 text-white antialiased">


    <header class="bg-gray-800 border-b-2 border-gray-700 sticky top-0 z-10">
        <nav class="container mx-auto flex justify-between items-center max-w-5xl px-6 py-4 brutal-border-b">
            <h1 class="text-2xl font-bold uppercase tracking-widest text-cyan-400">
                <a href="{{ route('beranda') }}">PORTOFOLIO</a>
            </h1>
            <div class="space-x-4 text-sm font-bold uppercase text-gray-400">
                <a href="{{ route('beranda') }}" class="hover:text-cyan-400 border-b-2 border-transparent hover:border-cyan-400 transition duration-150 p-1">Beranda</a>
                <a href="{{ route('data.diri') }}" class="hover:text-cyan-400 border-b-2 border-transparent hover:border-cyan-400 transition duration-150 p-1">Data Diri</a>
                <a href="{{ route('aktivitas.crud.index') }}" class="hover:text-cyan-400 border-b-2 border-transparent hover:border-cyan-400 transition duration-150 p-1">Aktivitas</a>
                <a href="{{ route('kontak') }}" class="hover:text-cyan-400 border-b-2 border-transparent hover:border-cyan-400 transition duration-150 p-1">Kontak</a>
            </div>
        </nav>
    </header>

    <main class="container mx-auto mt-12 mb-20 p-6 max-w-5xl min-h-[70vh]">
        @yield('content')
    </main>

    <footer class="text-center text-xs text-gray-600 py-4 border-t-2 border-gray-700">
        <p>&copy; {{ date('Y') }} // STATUS: ONLINE</p>
    </footer>
    @stack('scripts')
</body>
</html>