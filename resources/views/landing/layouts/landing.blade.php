<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <title>
        @yield('title')
    </title>
</head>

<body>
    <header>
        @include('_partials.nav')
        @yield('header')
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <p>&copy;DAW - Desarrollo Web en Entorno Servidor {{ date('Y') }}</p>
    </footer>
</body>

</html>