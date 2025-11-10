<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Asistencia</title>

    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    
    @stack('styles')
</head>
<body>

    <header class="main-header">
        <nav class="main-nav">
            <a href="/" class="nav-logo"><img src="{{ asset('Tugo/logoclassgo.png') }}" alt="Logo ClassGo"></a>
                <li><a href="{{ route('areas.create') }}">Áreas</a></li>
                <li><a href="{{ route('cargos.create') }}">Cargos</a></li> 
                <li><a href="#">Usuarios</a></li>
        </nav>
    </header>

    <main class="main-content">
        @yield('content') </main>
    
    @stack('scripts')

</body>
</html>