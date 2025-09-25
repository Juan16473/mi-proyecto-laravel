@extends('layouts.app')

@section('title', 'Animales — Registros de Cerdos')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-12">

            {{-- Encabezado con botón para agregar nuevo animal --}}
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0">Lista de Animales</h2>
                <a href="{{ route('animales.create') }}" class="btn btn-primary">+ Nuevo Animal</a>
            </div>

            {{-- Mensajes flash (éxito / error) --}}
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Tabla de animales --}}
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Código</th>
                            <th>Raza</th>
                            <th>Sexo</th>
                            <th>Peso (kg)</th>
                            <th>Fecha Nacimiento</th>
                            <th>Estado</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($animales as $animal)
                            <tr>
                                <td>{{ $animal->id }}</td>
                                <td>{{ $animal->codigo }}</td>
                                <td>{{ $animal->raza }}</td>
                                <td>{{ ucfirst($animal->sexo) }}</td>
                                <td>{{ number_format($animal->peso, 2) }}</td>
                                <td>{{ optional($animal->fecha_nacimiento)->format('Y-m-d') }}</td>
                                <td>
                                    @if($animal->estado == 'activo')
                                        <span class="badge bg-success">Activo</span>
                                    @else
                                        <span class="badge bg-secondary">Inactivo</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('animales.show', $animal->id) }}" class="btn btn-sm btn-info">Ver</a>
                                    <a href="{{ route('animales.edit', $animal->id) }}" class="btn btn-sm btn-warning">Editar</a>
                                    <form action="{{ route('animales.destroy', $animal->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('¿Estás seguro de eliminar este animal?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">No hay animales registrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Paginación --}}
            <div class="d-flex justify-content-center">
                {{ $animales->links() }}
            </div>

        </div>
    </div>
</div>
@endsection
