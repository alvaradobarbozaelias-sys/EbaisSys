@extends('layouts.app')

@section('content')

    @if(session('success'))
        <div id="alertError" class="mensajeSuccess position-relative text-center">
            <span>
                {{ session('success') }}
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
                <h3 class="text-center mb-4">Perfil paciente</h3>
            </div>
            <div class="col-md-1">
                <div class="col-6">
                    <a href="{{ route('doctor.create') }}" class="btn create-btn  btn-sm" title="Agregar un doctor">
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
                        <th>Código médico</th>
                        <th>Especialidad</th>
                        <th>Fecha de nacimiento</th>
                        <th>Correo</th>
                        <th>Número de teléfono</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($doctores as $doctor)
                        <tr>
                            <td>{{ $doctor->persona->cedula }}</td>
                            <td>{{ $doctor->persona->nombre }} {{ $doctor->persona->apellido1 }} {{ $doctor->persona->apellido2 }}</td>
                            <td>{{ $doctor->persona->usuarioDoctor->username ?? 'Sin usuario' }}</td>
                            <td>{{ $doctor->codigoMedico }}</td>
                            <td>{{ $doctor->especialidad }}</td>
                            <td>{{ $doctor->persona->fecha_nacimiento }}</td>
                            <td>{{ $doctor->persona->correo->correo }}</td>
                            <td>{{ $doctor->persona->telefono->numeroTelefono }}</td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('doctor.edit', $doctor->codigoMedico) }}" class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('doctor.destroy', $doctor->codigoMedico) }}" method="POST" onsubmit="return confirm('¿Seguro que desea eliminar este doctor?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">No hay doctores registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection