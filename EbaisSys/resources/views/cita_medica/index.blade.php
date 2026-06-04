<div>
    <div class="row mt-4 align-items-center">
        <div class="col-md-8">
            <h3 class="text-center">Citas</h3>
        </div>
        <div class="col-md-4">
            <a href="{{ route('cita_medica.create') }}" class="btn create-btn  btn-sm" title="Agendar una cita">
                <i class="bi bi-plus-circle"></i>
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Fecha y Hora</th>
                    <th>Fecha de creación</th>
                    <th>Motivo</th>
                    <th>Estado de la cita</th>
                    <th>Doctor</th>
                </tr>
            </thead>
            <tbody>
                @forelse($citas as $cita)
                    <tr>
                        <td>{{ $cita->id }}</td>
                        <td>{{ $cita->fechaHoraCita }}</td>
                        <td>{{ $cita->created_at }}</td>
                        <td>{{ $cita->motivo }}</td>
                        <td>{{ $cita->estadoCM  ? 'Disponible' : 'No disponible'}}</td>
                        <td>{{ $cita->doctor->persona->nombre }} {{ $cita->doctor->persona->apellido1 }} {{ $cita->doctor->persona->apellido2 }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">No hay citas registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>