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
        
        <div class="justify-content-center">
            <h3 class="text-center mb-4">Expediente: #{{ $expediente->id }}</h3>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <p>Nombre completo: {{ $persona->nombre }} {{ $persona->apellido1 }} {{ $persona->apellido2 }}</p>
                <p>Cedula: {{ $persona->cedula }}</p>
                <p>Fecha de nacimiento: {{ $persona->fecha_nacimiento }}</p>
                <p>Tipo de sangre: {{ $persona->tipoSangre }}</p>
            </div>
            <div class="col-md-6">
                <p>Fecha de creación: {{ $persona->created_at }}</p>
                <p>Correo: {{ $persona->correo->correo }}</p>
                <p>Telefono: {{ $persona->telefono->numeroTelefono }}</p>
            </div>
        </div>
        
        <div class="my-4 border-top border-2 border-secondary opacity-60"></div>
        
        @include('cita_medica.index', ['citas' => $citas])
    </div>

@endsection