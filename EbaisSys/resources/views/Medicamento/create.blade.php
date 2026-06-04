@extends('layouts.app')

@section('content')

    <div class="card-login mx-auto">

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

            <div>
                <div class="text-center mb-4">
                    <h3 class="fw-bold">HealthSys</h3>
                    <p class="text-muted-custom mb-0">Agregar medicamento</p>
                </div>
                <form method="POST" action="{{ route('medicamento.store') }}">
                    @csrf
                    <div class="align-items-center">
                        <div class="mb-4">
                            <input type="text" name="nombreMedicamento" value="{{ old('nombreMedicamento') }}" class="form-control form-control-custom" placeholder="Nombre del medicamento" required>
                        </div>
                        <div class="mb-3">
                            <input type="text" name="descripMedi" value="{{ old('descripMedi') }}" class="form-control form-control-custom" placeholder="Descripción o notas" required>
                        </div>
                    </div>

                    <!-- Botón -->
                    <div class="d-flex justify-content-center mt-4 gx-3">
                        <div class="row">
                            <div class="col-auto">
                                <a href="{{ route('medicamento.index') }}" class="btn btn-secondary">
                                    Volver
                                </a>
                            </div>
                            <div class="col-auto">
                                <button type="submit" class="btn btn-primary-custom">
                                    Agregar medicamento
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
    </div>
    
@endsection