<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Marvel Encyklopedie')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header>
        <nav class="top-nav">
            <div class="logo-wrapper">
                <img src="https://via.placeholder.com/100x30?text=MARVEL" alt="Marvel Logo" class="marvel-logo-img"> 
            </div>
            <div class="nav-links">
                <a href="{{ route('home') }}">Kategorie</a>
                <a href="#">Hodnocení</a>
                <a href="#">Diskuze</a>
            </div>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <div class="footer-content container">
            <p>&copy; 2025 Marvel Universe Database | Projekt pro školu</p>
        </div>
    </footer>
</body>
</html>