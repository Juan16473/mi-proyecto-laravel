<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Registros de Cerdo</title>
  @vite('resources/css/app.css')
</head>
<body class="antialiased">

  <!-- Hero / Splash “Registros de Cerdo” -->
  <section class="relative bg-cover bg-center h-screen" style="background-image: url('https://img.daisyui.com/images/stock/photo-1507358522600-9f71e620c44e.webp');">
    <div class="absolute inset-0 bg-black bg-opacity-60"></div>

    <nav class="absolute top-0 left-0 w-full z-20 px-6 py-4 flex justify-between items-center">
      <a href="{{ url('/') }}" class="text-white text-2xl font-bold">CerdoReg</a>
      <div class="space-x-4">
        <a href="#features" class="text-white hover:text-green-200 transition">Características</a>
        <a href="#registro" class="text-white hover:text-green-200 transition">Registro</a>
        <a href="{{ route('login') }}" class="border border-white text-white py-1 px-3 rounded hover:bg-white hover:text-black transition">Iniciar Sesión</a>
      </div>
    </nav>

    <div class="relative z-10 flex items-center justify-center h-full px-4">
      <div class="max-w-2xl text-center text-white">
        <h1 class="text-5xl md:text-6xl font-extrabold mb-6 leading-tight">Registros de Cerdo</h1>
        <p class="text-lg md:text-xl mb-8">Control total de peso, alimentación, salud y crecimiento de cada cerdo. Todo en una app práctica y confiable.</p>
        <div class="flex flex-col sm:flex-row justify-center gap-4">
          <a href="#registro" class="bg-green-600 hover:bg-green-700 text-white font-semibold px-8 py-3 rounded-lg transform hover:scale-105 transition">Comenzar Registro</a>
          <a href="#features" class="bg-secondary hover:bg-yellow-500 text-white font-semibold px-8 py-3 rounded-lg transform hover:scale-105 transition">Ver Características</a>
        </div>
      </div>
    </div>
  </section>

  <!-- Sección Características -->
  <section id="features" class="py-12 bg-white">
    <div class="container mx-auto px-4 max-w-4xl">
      <h3 class="text-3xl font-semibold text-gray-800 text-center mb-10">¿Por qué usar CerdoReg?</h3>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="flex items-start space-x-4">
          <svg class="w-8 h-8 text-green-600 mt-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
          </svg>
          <div>
            <h4 class="text-xl font-medium text-gray-700">Control de peso preciso</h4>
            <p class="mt-1 text-gray-600">Registra y visualiza cambios de peso con métricas fáciles de interpretar.</p>
          </div>
        </div>

        <div class="flex items-start space-x-4">
          <svg class="w-8 h-8 text-green-600 mt-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.333 0-4 1.333-4 4s2.667 4 4 4 4-2.667 4-4-2.667-4-4-4zm0 0V4m0 16v-4" />
          </svg>
          <div>
            <h4 class="text-xl font-medium text-gray-700">Salud y seguimiento veterinario</h4>
            <p class="mt-1 text-gray-600">Registra tratamientos, vacunas y observaciones para cada animal.</p>
          </div>
        </div>

        <div class="flex items-start space-x-4">
          <svg class="w-8 h-8 text-green-600 mt-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7a9 9 0 0118 0v0a9 9 0 01-18 0m18 0a9 9 0 01-9 9m0 0a9 9 0 01-9-9" />
          </svg>
          <div>
            <h4 class="text-xl font-medium text-gray-700">Reportes visuales</h4>
            <p class="mt-1 text-gray-600">Gráficas y exportación para ver la evolución de los animales.</p>
          </div>
        </div>

        <div class="flex items-start space-x-4">
          <svg class="w-8 h-8 text-green-600 mt-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
          </svg>
          <div>
            <h4 class="text-xl font-medium text-gray-700">Interfaz intuitiva</h4>
            <p class="mt-1 text-gray-600">Diseño limpio y navegación sencilla para que todos puedan usarlo sin dificultad.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  @vite('resources/js/app.js')
</body>
</html>
