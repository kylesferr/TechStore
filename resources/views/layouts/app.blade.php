<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'TechStore')</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }

        nav {
            background-color: #1e3a8a;
            padding: 15px;
            position: fixed;
            width: 100%;
            top: 0;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-right: 20px;
            font-weight: bold;
        }

        nav a:hover {
            color: #93c5fd;
        }

        .contenido {
            padding: 100px 40px 40px 40px;
        }

        .tarjeta {
            background-color: white;
            padding: 20px;
            margin: 15px 0;
            border-radius: 8px;
        }
    </style>
</head>

<body>

    <nav>
        <a href="{{ route('inicio') }}">Inicio</a>
        <a href="{{ route('nosotros') }}">Nosotros</a>
        <a href="{{ route('productos') }}">Productos</a>
        <a href="{{ route('contacto') }}">Contacto</a>
    </nav>

    <div class="contenido">
        @yield('contenido')
    </div>

</body>
</html>