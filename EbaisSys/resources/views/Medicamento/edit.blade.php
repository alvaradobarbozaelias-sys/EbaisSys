@extends('layouts.app')

@section('content')

    <div class="card-login mx-auto">

        <h3 class="mb-4 text-center">Editar medicamento</h3>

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
        <form action="{{ route('medicamento.update', $medicamento->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div>
                <div class="mb-4">
                    <input type="text" name="nombreMedicamento" value="{{ old('nombreMedicamento', $medicamento->nombreMedicamento) }}" class="form-control form-control-custom" placeholder="Nombre del medicamento">
                </div>
                <div class="mb-3">
                    <input type="text" name="descripMedi" value="{{ old('descripMedi', $medicamento->descripMedi) }}" class="form-control form-control-custom" placeholder="Descripción o notas">
                </div>
                <div class="mb-3">
                    <select name="estado" class="form-control form-control-custom">
                        <option disabled>Seleccione estado</option>
                        <option value="1" {{ old('estado', $medicamento->estado) == 1 ? 'selected' : '' }}>
                            Disponible
                        </option>
                        <option value="0" {{ old('estado', $medicamento->estado) == 0 ? 'selected' : '' }}>
                            No disponible
                        </option>
                    </select>
                </div>
            </div>
            
            <!-- BOTONES -->
            <div class="d-flex justify-content-center mt-4 gx-3">
                <div class="row">
                    <div class="col-auto">
                        <a href="{{ route('medicamento.index') }}" class="btn btn-secondary">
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