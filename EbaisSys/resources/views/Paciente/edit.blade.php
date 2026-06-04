@extends('layouts.app')

@section('content')

    <div class="card-main mx-auto">

        <h3 class="mb-4 text-center">Editar datos de paciente</h3>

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
        <form method="POST" action="{{ route('paciente.update', $paciente->persona_id) }}">
            @csrf
            @method('PUT')
            <div class="row g-5 align-items-center">
                <div class="col-md-4">
                    <div class="mb-3">
                        <input type="text" name="cedula" value="{{ old('cedula', $paciente->persona->cedula) }}" class="form-control form-control-custom" placeholder="Cedula" disabled>
                    </div>
                    <div class="mb-3">
                        <input type="text" name="nombre" value="{{ old('nombre', $paciente->persona->nombre) }}" class="form-control form-control-custom" placeholder="Nombre">
                    </div>
                    <div class="mb-3">
                        <input type="text" name="apellido1" value="{{ old('apellido1', $paciente->persona->apellido1) }}" class="form-control form-control-custom" placeholder="Primer Apellido">
                    </div>
                    <div class="mb-3">
                        <input type="text" name="apellido2" value="{{ old('apellido2', $paciente->persona->apellido2) }}" class="form-control form-control-custom" placeholder="Segundo Apellido">
                    </div>
                    <div class="mb-3">
                        <label class="text-center form-label">Fecha de nacimiento</label>
                        <input type="date" name="fecha_nacimiento" value="{{ old('fecha_nacimiento', $paciente->persona->fecha_nacimiento) }}" class="form-control form-control-custom">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <select name="tipoSangre" class="form-control form-control-custom" disabled>
                            @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $tipo)
                                <option value="{{ $tipo }}" {{ $paciente->persona->tipoSangre == $tipo ? 'selected' : '' }}>
                                    {{ $tipo }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <input type="text" name="username" value="{{ old('username', $paciente->username) }}" class="form-control form-control-custom" placeholder="Usuario">
                    </div>
                    <div class="input-group mb-3">
                        <input type="password" name="password" id="password" class="form-control form-control-custom" placeholder="Ingrese su contraseña">
                        <span id="toggleBtn" class="input-group-text bg-white" style="cursor: pointer;">
                            <i class="bi bi-eye" id="iconEye"></i>
                        </span>
                    </div>
                    <div class="input-group mb-3">
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control form-control-custom" placeholder="Confirmar contraseña">
                        <span id="toggleBtn" class="input-group-text bg-white" style="cursor: pointer;">
                            <i class="bi bi-eye" id="iconEye"></i>
                        </span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-2">
                        <input type="text" name="correo" value="{{ old('correo', $paciente->persona->correo->correo ?? '') }}" class="form-control form-control-custom" placeholder="Correo">
                    </div>
                    <div class="mb-3">
                        <input type="text" name="descripCor" value="{{ old('descripCor', $paciente->descripCor) }}" class="form-control form-control-custom" placeholder="Descripción">
                    </div>
                    <div class="mb-2">
                        <input type="text" name="numeroTelefono" value="{{ old('numeroTelefono', $paciente->persona->telefono->numeroTelefono ?? '') }}" class="form-control form-control-custom" placeholder="Telefono">
                    </div>
                    <div class="mb-3">
                        <input type="text" name="descripTel" value="{{ old('descripTel', $paciente->descripTel) }}" class="form-control form-control-custom" placeholder="Descripción">
                    </div>
                </div>
            </div>
            
            <!-- BOTONES -->
            <div class="d-flex justify-content-center mt-4 gx-3">
                <div class="row">
                    <div class="col-auto">
                        <a href="{{ route('paciente.index') }}" class="btn btn-secondary">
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