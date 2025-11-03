<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio - @yield('title')</title>
    </head>
<body>
    <header>
        <nav>
            <a href="{{ route('beranda') }}">Beranda</a> |
            <a href="{{ route('data.diri') }}">Data Diri</a> |
            <a href="{{ route('aktivitas') }}">Aktivitas</a> |
            <a href="{{ route('kontak') }}">Kontak</a>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <p>&copy; {{ date('Y') }} Portofolio Anda</p>
    </footer>
</body>
</html>