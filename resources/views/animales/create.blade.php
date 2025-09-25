@extends('layouts.app')

@section('title', 'Registrar Animal — Registros de Cerdos')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-sm">
                <div class="card-body p-4">

                    <h2 class="card-title text-center mb-4" style="color: #E63946;">Registrar Animal</h2>

                    {{-- Mensajes flash --}}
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

                    {{-- Errores de validación --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>Hubo errores con los datos ingresados:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('animales.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="codigo" class="form-label">Código</label>
                            <input
                                type="text"
                                id="codigo"
                                name="codigo"
                                class="form-control @error('codigo') is-invalid @enderror"
                                value="{{ old('codigo') }}"
                                required
                            >
                            @error('codigo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="raza" class="form-label">Raza</label>
                            <input
                                type="text"
                                id="raza"
                                name="raza"
                                class="form-control @error('raza') is-invalid @enderror"
                                value="{{ old('raza') }}"
                                required
                            >
                            @error('raza')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="sexo" class="form-label">Sexo</label>
                            <select
                                id="sexo"
                                name="sexo"
                                class="form-select @error('sexo') is-invalid @enderror"
                                required
                            >
                                <option value="" disabled selected>Seleccione sexo</option>
                                <option value="macho" {{ old('sexo') == 'macho' ? 'selected' : '' }}>Macho</option>
                                <option value="hembra" {{ old('sexo') == 'hembra' ? 'selected' : '' }}>Hembra</option>
                            </select>
                            @error('sexo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="peso" class="form-label">Peso (kg)</label>
                            <input
                                type="number"
                                id="peso"
                                name="peso"
                                class="form-control @error('peso') is-invalid @enderror"
                                value="{{ old('peso') }}"
                                min="0"
                                step="0.01"
                                required
                            >
                            @error('peso')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento</label>
                            <input
                                type="date"
                                id="fecha_nacimiento"
                                name="fecha_nacimiento"
                                class="form-control @error('fecha_nacimiento') is-invalid @enderror"
                                value="{{ old('fecha_nacimiento') }}"
                                required
                            >
                            @error('fecha_nacimiento')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="estado" class="form-label">Estado</label>
                            <select
                                id="estado"
                                name="estado"
                                class="form-select @error('estado') is-invalid @enderror"
                                required
                            >
                                <option value="" disabled selected>Seleccione estado</option>
                                <option value="activo" {{ old('estado') == 'activo' ? 'selected' : '' }}>Activo</option>
                                <option value="inactivo" {{ old('estado') == 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                            </select>
                            @error('estado')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Guardar Animal</button>
                        </div>
                    </form>

                    <div class="mt-4 text-center">
                        <a href="{{ route('animales.index') }}" class="btn btn-secondary">Volver a la lista de animales</a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
