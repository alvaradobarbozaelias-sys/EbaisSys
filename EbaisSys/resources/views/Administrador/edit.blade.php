@extends('layouts.app')

@section('content')

    <div class="card-main mx-auto">

        <h3 class="mb-4 text-center">Editar Administrador</h3>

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

        <!-- FORMULARIO -->
        <form action="{{ route('administrador.update', $administrador->persona_id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row g-5 align-items-center">
                <div class="col-md-6">
                    <div class="mb-3">
                        <input type="text" name="cedula" value="{{ old('cedula', $administrador->persona->cedula) }}" class="form-control form-control-custom" placeholder="Cedula" required>
                    </div>
                    <div class="mb-3">
                        <input type="text" name="nombre" value="{{ old('nombre', $administrador->persona->nombre) }}" class="form-control form-control-custom" placeholder="Nombre" required>
                    </div>
                    <div class="mb-3">
                        <input type="text" name="apellido1" value="{{ old('apellido1', $administrador->persona->apellido1) }}" class="form-control form-control-custom" placeholder="Primer Apellido" required>
                    </div>
                    <div class="mb-3">
                        <input type="text" name="apellido2" value="{{ old('apellido2', $administrador->persona->apellido2) }}" class="form-control form-control-custom" placeholder="Segundo Apellido">
                    </div>
                    <div class="mb-3">
                        <label class="text-center form-label">Fecha de nacimiento</label>
                        <input type="date" name="fecha_nacimiento" value="{{ old('fecha_nacimiento', $administrador->persona->fecha_nacimiento) }}" class="form-control form-control-custom" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <input type="text" name="username" value="{{ old('username', $administrador->username) }}" class="form-control form-control-custom" placeholder="Usuario" required>
                    </div>
                    <div class="input-group mb-3">
                        <input type="password" name="password" id="password" class="form-control form-control-custom" placeholder="Ingrese su contraseña">
                        <span id="toggleBtn" class="input-group-text bg-white" style="cursor: pointer;">
                            <i class="bi bi-eye" id="iconEye"></i>
                        </span>
                    </div>
                    <div class="input-group mb-3">
                        <input type="password" name="password_confirmation" id="password" class="form-control form-control-custom" placeholder="Confirmar contraseña">
                        <span id="toggleBtn" class="input-group-text bg-white" style="cursor: pointer;">
                            <i class="bi bi-eye" id="iconEye"></i>
                        </span>
                    </div>
                    <div class="mb-2">
                        <input type="text" name="correo" value="{{ old('correo', $administrador->persona->correo->correo ?? '') }}" class="form-control form-control-custom" placeholder="Correo" required>
                    </div>
                    <div class="mb-2">
                        <input type="text" name="numeroTelefono" value="{{ old('numeroTelefono', $administrador->persona->telefono->numeroTelefono ?? '') }}" class="form-control form-control-custom" placeholder="Telefono" required>
                    </div>
                </div>
            </div>
            
            <!-- BOTONES -->
            <div class="d-flex justify-content-center mt-4 gx-3">
                <div class="row">
                    <div class="col-auto">
                        <a href="{{ route('dashboard.admin') }}" class="btn btn-secondary">
                            Volver
                        </a>
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary-custom">
                            Guardar cambios
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

@endsection