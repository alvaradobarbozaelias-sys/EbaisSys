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

<div class="container card-main">

    <div class="text-center mb-4">
        <h3 class="fw-bold">HealthSys</h3>
        <p class="text-muted-custom mb-0">Agendar cita médica</p>
    </div>

    <form method="POST" action="{{ route('cita_medica.store') }}">
        @csrf
        <div class="row g-5 align-items-center">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Doctor</label>
                    <select name="doctor_codigoMedico" class="form-control form-control-custom" required>
                        <option value="">Seleccione un doctor</option>
                        @foreach($doctores as $doctor)
                            <option value="{{ $doctor->codigoMedico }}">
                                {{ $doctor->persona->nombre }}
                                {{ $doctor->persona->apellido1 }}
                                - {{ $doctor->especialidad }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Fecha y hora de cita</label>
                    <input type="datetime-local" name="fechaHoraCita" value="{{ old('fechaHoraCita') }}" class="form-control form-control-custom" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Motivo</label>
                    <input type="text" name="motivo" value="{{ old('motivo') }}" class="form-control form-control-custom" placeholder="Motivo de la cita" required>
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Fecha de creación</label>
                    <input type="text" value="{{ now()->format('Y-m-d') }}" class="form-control form-control-custom" disabled>
                </div>
                <div class="mb-3">
                    <label class="form-label">Estado</label>
                    <select name="estadoCM" class="form-control form-control-custom" disabled>
                        <option value="0" {{ old('estadoCM', '0') == '0' ? 'selected' : '' }}>
                            Pendiente
                        </option>
                        <option value="1" {{ old('estadoCM') == '1' ? 'selected' : '' }}>
                            Atendida
                        </option>
                    </select>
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
                        Agendar cita
                    </button>
                </div>
            </div>
        </div>

    </form>
</div>

@endsection