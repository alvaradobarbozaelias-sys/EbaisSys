@extends('layouts.app')

@section('content')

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
    @endif

    <div class="container card-main2">
        <div class="text-center mb-4">
            <h3 class="fw-bold">HealthSys</h3>
            <p class="text-muted-custom mb-0">Registrar a un doctor</p>
        </div>
        <form method="POST" action="{{ route('doctor.store') }}">
            @csrf
            <div class="row gx-3 align-items-center">
                <div class="col-md-4">
                    <div class="mb-3">
                        <input type="text" id="cedula" name="cedula" value="{{ old('cedula') }}" class="form-control form-control-custom" placeholder="Cedula" required>
                    </div>
                    <div class="mb-3">
                        <input type="text" name="nombre" value="{{ old('nombre') }}" class="form-control form-control-custom" placeholder="Nombre" required>
                    </div>
                    <div class="mb-3">
                        <input type="text" name="apellido1" value="{{ old('apellido1') }}" class="form-control form-control-custom" placeholder="Primer Apellido" required>
                    </div>
                    <div class="mb-3">
                        <input type="text" name="apellido2" value="{{ old('apellido2') }}" class="form-control form-control-custom" placeholder="Segundo Apellido">
                    </div>
                    <div class="mb-3">
                        <label class="text-center form-label">Fecha de nacimiento</label>
                        <input type="date" name="fecha_nacimiento" value="{{ old('fecha_nacimiento') }}" class="form-control form-control-custom" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <input type="text" name="codigoMedico" value="{{ old('codigoMedico') }}" class="form-control form-control-custom" placeholder="Código médico" required>
                    </div>
                    <div class="mb-3">
                        <input type="text" name="especialidad" value="{{ old('especialidad') }}" class="form-control form-control-custom" placeholder="Especialidad" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <input type="text" name="username" value="{{ old('username') }}" class="form-control form-control-custom" placeholder="Usuario" required>
                    </div>
                    <div class="input-group mb-3">
                        <input type="password" name="password" id="password" class="form-control form-control-custom" placeholder="Ingrese su contraseña" required>
                        <span id="toggleBtn" class="input-group-text bg-white" style="cursor: pointer;">
                            <i class="bi bi-eye" id="iconEye"></i>
                        </span>
                    </div>
                    <div class="input-group mb-3">
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control form-control-custom" placeholder="Confirmar contraseña" required>
                        <span id="toggleBtn" class="input-group-text bg-white" style="cursor: pointer;">
                            <i class="bi bi-eye" id="iconEye"></i>
                        </span>
                    </div>
                    <div class="mb-2">
                        <input type="text" name="correo" value="{{ old('correo') }}" class="form-control form-control-custom" placeholder="Correo" required>
                    </div>
                    <div class="mb-2">
                        <input type="text" name="numeroTelefono" value="{{ old('numeroTelefono') }}" class="form-control form-control-custom" placeholder="Telefono" required>
                    </div>
                </div>
            </div>

            <!-- Botón -->
            <div class="d-flex justify-content-center mt-4 gx-3">
                <div class="row">
                    <div class="col-auto">
                        <a href="{{ route('doctor.index') }}" class="btn btn-secondary">
                            Volver
                        </a>
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary-custom">
                            Registrar doctor
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    
@endsection