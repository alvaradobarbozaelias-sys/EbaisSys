@extends('layouts.app')

@section('content')

    @if(session('deleteMed'))
        <div id="alertError" class="mensajeError position-relative text-center">
            <span>
                {{ session('deleteMed') }}
            </span>
            <button id="closeAlert" class="btn-cerrar position-absolute top-0 end-0 m-2">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    @endif

    <div class="card-layout">
        <h2 class="mb-3">Bienvenido, {{ Auth::user()->username }}</h2>

        <div class="row mb-4">
            <div class="col-md-11">
                <h3 class="text-center mb-4">Gestionar medicamentos</h3>
            </div>
            <div class="col-md-1">
                <div class="col-6">
                    <a href="{{ route('medicamento.create') }}" class="btn create-btn btn-sm" title="Agregar un medicamento">
                        <i class="bi bi-shield-plus"></i>
                    </a>
                </div>
            </div>
        </div>
        

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre del medicamento</th>
                        <th>Descripción</th>
                        <th>Estado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($medicamentos as $medicamento)
                        <tr>
                            <td>{{ $medicamento->id }}</td>
                            <td>{{ $medicamento->nombreMedicamento }}</td>
                            <td>{{ $medicamento->descripMedi }}</td>
                            <td>{{ $medicamento->estado ? 'Disponible' : 'No disponible' }}</td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('medicamento.edit', $medicamento->id) }}" class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('medicamento.destroy', $medicamento->id) }}" method="POST" onsubmit="return confirm('¿Seguro que desea eliminar este medicamento?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">No hay administradores registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection