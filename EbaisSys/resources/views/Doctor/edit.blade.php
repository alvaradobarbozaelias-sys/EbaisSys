@extends('layouts.app')

@section('content')

    <div class="card-main mx-auto">

        <h3 class="mb-4 text-center">Editar doctor</h3>

        <!-- MENSAJES -->
        @if($errors->any())
            <div id="alertError" class="mensajeError position-relative text-center">
                <span>
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </span>
                <button id="closeAlert" class="btn-cerrar position-absolute top-0 end-0 m-2">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
        @elseif(session('success'))
            <div id="alertError" class="mensajeSuccess position-relative text-center">
                <span>
                    {{ session('success') }}
                </span>
                <button id="closeAlert" class="btn-cerrar position-absolute top-0 end-0 m-2">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
        @endif

        <form method="POST" action="{{ route('doctor.update', $doctor->codigoMedico) }}">
            @csrf
            @method('PUT')
            <div class="row gx-3 align-items-center">
                <div class="col-md-4">
                    <div class="mb-3">
                        <input type="text" name="cedula" value="{{ old('cedula', $doctor->persona->cedula) }}" class="form-control" disabled>
                    </div>

                    <div class="mb-3">
                        <input type="text" name="nombre" value="{{ old('nombre', $doctor->persona->nombre) }}" class="form-control" disabled>
                    </div>

                    <div class="mb-3">
                        <input type="text" name="apellido1" value="{{ old('apellido1', $doctor->persona->apellido1) }}" class="form-control" disabled>
                    </div>

                    <div class="mb-3">
                        <input type="text" name="apellido2" value="{{ old('apellido2', $doctor->persona->apellido2) }}" class="form-control" disabled>
                    </div>

                    <div class="mb-3">
                        <input type="date" name="fecha_nacimiento" value="{{ old('fecha_nacimiento', $doctor->persona->fecha_nacimiento) }}" class="form-control" disabled>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <input type="text" name="codigoMedico" value="{{ old('codigoMedico', $doctor->codigoMedico) }}" class="form-control">
                    </div>

                    <div class="mb-3">
                        <input type="text" name="especialidad" value="{{ old('especialidad', $doctor->especialidad) }}" class="form-control">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <input type="text" name="username" value="{{ old('username', optional($doctor->persona->usuarioDoctor)->username) }}" class="form-control" placeholder="Username">
                    </div>

                    <div class="mb-3">
                        <input type="password" name="password" class="form-control" placeholder="Nueva contraseña">
                    </div>

                    <div class="mb-3">
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Confirmar contraseña">
                    </div>

                    <div class="mb-2">
                        <input type="text" name="correo" value="{{ old('correo', optional($doctor->persona->correo)->correo) }}" class="form-control" disabled>
                    </div>

                    <div class="mb-2">
                        <input type="text" name="numeroTelefono" value="{{ old('numeroTelefono', optional($doctor->persona->telefono)->numeroTelefono) }}" class="form-control" disabled>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-center mt-4">
                <a href="{{ route('doctor.index') }}" class="btn btn-secondary me-2">
                    Volver
                </a>
                <button type="submit" class="btn btn-primary">
                    Guardar camnbios
                </button>
            </div>
        </form>
    </div>

@endsection