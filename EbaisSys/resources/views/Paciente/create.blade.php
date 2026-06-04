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

    <div class="container container-full">
        <div class="card-main">
            <div class="text-center mb-4">
                <h3 class="fw-bold">HealthSys</h3>
                <p class="text-muted-custom mb-0">Registrarse como paciente</p>
            </div>
            <div class="mb-2">
                <p class="text-muted-custom mb-0">Debe asegurarse de escribir correctamente la cedula</p>
            </div>
            <form method="POST" action="{{ route('paciente.store') }}">
                @csrf
                <div class="row g-5 align-items-center">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <input type="text" name="cedula" value="{{ old('cedula') }}" class="form-control form-control-custom" placeholder="Cedula" required>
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
                            <select name="tipoSangre" class="form-control form-control-custom" required>
                                <option value="">Tipo de sangre</option>
                                <option value="A+">A+</option>
                                <option value="A-">A-</option>
                                <option value="B+">B+</option>
                                <option value="B-">B-</option>
                                <option value="AB+">AB+</option>
                                <option value="AB-">AB-</option>
                                <option value="O+">O+</option>
                                <option value="O-">O-</option>
                            </select>
                        </div>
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
                            <input type="password" name="password_confirmation" id="password" class="form-control form-control-custom" placeholder="Confirmar contraseña" required>
                            <span id="toggleBtn" class="input-group-text bg-white" style="cursor: pointer;">
                                <i class="bi bi-eye" id="iconEye"></i>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-2">
                            <input type="text" name="correo" value="{{ old('correo') }}" class="form-control form-control-custom" placeholder="Correo" required>
                        </div>
                        <div class="mb-3">
                            <input type="text" name="descripCor" value="{{ old('descripCor') }}" class="form-control form-control-custom" placeholder="Descripción">
                        </div>
                        <div class="mb-2">
                            <input type="text" name="numeroTelefono" value="{{ old('numeroTelefono') }}" class="form-control form-control-custom" placeholder="Telefono" required>
                        </div>
                        <div class="mb-3">
                            <input type="text" name="descripTel" value="{{ old('descripTel') }}" class="form-control form-control-custom" placeholder="Descripción">
                        </div>
                    </div>
                </div>

                <!-- Botón -->
                <div class="d-grid mt-3 mb-3">
                    <button type="submit" class="btn btn-primary-custom py-2">Registrarse</button>
                </div>
            </form>

            <div class="text-center my-3">
                <small class="text-muted-custom">o</small>
            </div>

            <div class="text-center">
                <small class="text-muted-custom">
                    ¿Ya tienes cuenta?
                    <a href="{{ route('login') }}" class="link">Iniciar sesión</a>
                </small>
            </div>
        </div>
    </div>
    
@endsection