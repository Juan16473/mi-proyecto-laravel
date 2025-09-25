@extends('layouts.app')

@section('title', 'Dashboard — Registros de Cerdos')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            {{-- Tarjeta de bienvenida --}}
            <div class="card mb-4 shadow-sm">
                <div class="card-body">
                    <h2 class="card-title">🐖 Bienvenido, {{ auth()->user()->name }}</h2>
                    <p class="card-text text-muted">Estas en tu dashboard principal. Aquí puedes ver estadísticas rápidas y acceder a funciones según tu rol.</p>
                </div>
            </div>

            {{-- Estadísticas rápidas --}}
            <div class="row">
                {{-- Total de animales --}}
                <div class="col-md-4 mb-3">
                    <div class="card text-white bg-primary h-100 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">Total de Animales</h5>
                            <p class="card-text display-4">{{ $totalAnimales ?? 0 }}</p>
                        </div>
                    </div>
                </div>

                {{-- Animales activos --}}
                <div class="col-md-4 mb-3">
                    <div class="card text-white bg-success h-100 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">Activos</h5>
                            <p class="card-text display-4">{{ $animalesActivos ?? 0 }}</p>
                        </div>
                    </div>
                </div>

                {{-- Animales inactivos --}}
                <div class="col-md-4 mb-3">
                    <div class="card text-white bg-danger h-100 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">Inactivos</h5>
                            <p class="card-text display-4">{{ $animalesInactivos ?? 0 }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Acciones rápidas --}}
            <div class="mt-4">
                <div class="d-grid gap-2 d-md-flex justify-content-md-start">
                    <a href="{{ route('animales.index') }}" class="btn btn-outline-primary me-md-2">Ver Animales</a>
                    @if(auth()->user()->role === 'admin' || auth()->user()->role === 'empleado')
                        <a href="{{ route('animales.create') }}" class="btn btn-primary">Agregar Animal</a>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
