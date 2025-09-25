@extends('layouts.app')

@section('title', 'Dashboard Veterinario — Registros de Cerdos')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10">

            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h2 class="card-title text-center mb-3" style="color: #E63946;">Dashboard Veterinario</h2>
                    <p class="text-center">Bienvenido/a, {{ auth()->user()->name }}. Esto es lo que puedes hacer como veterinario.</p>
                </div>
            </div>

            {{-- Aquí puedes colocar tarjetas rápidas con estadísticas que correspondan al rol --}}
            <div class="row">
                {{-- Ejemplo de tarjeta --}}
                <div class="col-md-4 mb-3">
                    <div class="card shadow-sm bg-light h-100">
                        <div class="card-body">
                            <h5 class="card-title">Animales a tu cargo</h5>
                            <p class="card-text display-4">{{ $misAnimales ?? 0 }}</p>
                        </div>
                    </div>
                </div>
                {{-- Otras tarjetas si tienes datos --}}
            </div>

            <div class="mt-4 text-center">
                <a href="{{ route('animales.index') }}" class="btn btn-primary">Ver todos los animales</a>
            </div>

        </div>
    </div>
</div>
@endsection
