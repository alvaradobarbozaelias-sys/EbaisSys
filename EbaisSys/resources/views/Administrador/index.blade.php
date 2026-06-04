@extends('layouts.app')

@section('content')

<!-- MENSAJES -->
    @if(session('success'))
        <div id="alertError" class="mensajeSuccess position-relative text-center">
            <span>
                {{ session('success') }}
            </span>
            <button id="closeAlert" class="btn-cerrar position-absolute top-0 end-0 m-2">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    @endif

    <div class="card-layout">

        <h2 class="mb-3">Bienvenido, {{ Auth::user()->username }}</h2>

        <h3 class="text-center mb-4">Gestión del sistema</h3>

        <div class="row g-4 mt-3">

            <!-- MÉDICOS -->
            <div class="col-md-3">
                <div class="card-carrousel p-3 text-center">
                    <h5>Doctores</h5>
                    <p class="text-muted-custom">Administrar doctores</p>

                    <a href="{{ route('doctor.index') }}" class="btn btn-primary-custom w-100">Gestionar</a>
                </div>
            </div>

            <!-- MEDICAMENTOS -->
            <div class="col-md-3">
                <div class="card-carrousel p-3 text-center">
                    <h5>Medicamentos</h5>
                    <p class="text-muted-custom">Administrar medicamentos</p>

                    <a href="{{ route('medicamento.index') }}" class="btn btn-primary-custom w-100">Gestionar</a>
                </div>
            </div>

            <!-- ADMINISTRADORES -->
            <div class="col-md-3">
                <div class="card-carrousel p-3 text-center">
                    <h5>Administradores</h5>
                    <p class="text-muted-custom">Gestionar admins</p>

                    <a href="{{ route('administrador.listar') }}" class="btn btn-primary-custom w-100">Gestionar</a>
                </div>
            </div>

            <!-- USUARIOS -->
            <div class="col-md-3">
                <div class="card-carrousel p-3 text-center">
                    <h5>Usuarios</h5>
                    <p class="text-muted-custom">Ver todos los perfiles</p>

                    <a href="#" class="btn btn-primary-custom w-100">Ver perfiles</a>
                </div>
            </div>

        </div>
    </div>

@endsection