@extends('layouts.app')

@section('content')

    @if(session('successAdmin'))
        <div id="alertError" class="mensajeSuccess position-relative text-center">
            <span>
                {{ session('successAdmin') }}
            </span>
            <button id="closeAlert" class="btn-cerrar position-absolute top-0 end-0 m-2">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    @elseif(session('deleteAdm'))
        <div id="alertError" class="mensajeError position-relative text-center">
            <span>
                {{ session('deleteAdm') }}
            </span>
            <button id="closeAlert" class="btn-cerrar position-absolute top-0 end-0 m-2">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    @endif

    <div class="card-layout">
        <h2 class="mb-3">Bienvenido, {{ Auth::user()->username }}</h2>

        <div class="row mb-4">
            <div class="col-md-11">
                <h3 class="text-center mb-4">Gestionar administradores</h3>
            </div>
            <div class="col-md-1">
                <div class="col-6"><!-- Botón Editar -->
                    <a href="{{ route('administrador.create') }}" class="btn create-btn  btn-sm" title="Agregar un administrador">
                        <i class="bi bi-person-plus"></i>
                    </a>
                </div>
            </div>
        </div>
        

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Cedula</th>
                        <th>Nombre completo</th>
                        <th>Username</th>
                        <th>Fecha de nacimiento</th>
                        <th>Correo</th>
                        <th>Número de teléfono</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($administradores as $administrador)
                        <tr>
                            <td>{{ $administrador->persona->cedula }}</td>
                            <td>{{ $administrador->persona->nombre }} {{ $administrador->persona->apellido1 }} {{ $administrador->persona->apellido2 }}</td>
                            <td>{{ $administrador->username }}</td>
                            <td>{{ $administrador->persona->fecha_nacimiento }}</td>
                            <td>{{ $administrador->persona->correo->correo }}</td>
                            <td>{{ $administrador->persona->telefono->numeroTelefono }}</td>
                            <td class="text-center">
                                <div class="justify-content-center">
                                    <form action="{{ route('administrador.destroy', $administrador->id) }}" method="POST" onsubmit="return confirm('¿Seguro que desea eliminar este administrador?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Eliminar administrador" class="btn btn-danger btn-sm">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">No hay administradores registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection