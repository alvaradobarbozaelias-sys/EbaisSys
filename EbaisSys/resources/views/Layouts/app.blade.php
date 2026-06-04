<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>HealthSys</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body class="bg-auth">

    <div class="container mt-4">
        @auth
            <nav class="d-flex justify-content-between align-items-center mb-4 mt-4 px-3 py-1 card-layout">
                <h4 class="mb-0">
                    Panel {{ Auth::user()->rol->nombreRol }}
                </h4>

                <div class="text-center">
                    <a href="
                        @if(Auth::user()->rol->nombreRol === 'Administrador')
                            {{ route('dashboard.admin') }}
                        @elseif(Auth::user()->rol->nombreRol === 'Doctor')
                            {{ route('doctor.index') }}
                        @else
                            {{ route('paciente.index') }}
                        @endif
                    " class="home-btn">
                        <i class="bi bi-house-door-fill"></i>
                    </a>
                </div>

                <div>
                    <a href="
                        @if(Auth::user()->rol->nombreRol === 'Administrador')
                            {{ route('administrador.edit', Auth::user()->id) }}
                        @elseif(Auth::user()->rol->nombreRol === 'Doctor')
                            {{ route('doctor.edit', Auth::user()->id) }}
                        @else
                            {{ route('paciente.edit', Auth::user()->persona_id) }}
                        @endif
                    " class="btn btn-primary">
                        Editar perfil
                    </a>

                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button class="btn btn-danger">Cerrar sesión</button>
                    </form>
                </div>
            </nav>
        @endauth
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</body>
</html>