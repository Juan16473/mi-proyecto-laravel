<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tratamientos', function (Blueprint $table) {
    $table->id();
    $table->foreignId('cerdo_id')->constrained()->onDelete('cascade');
    $table->foreignId('veterinario_id')->constrained()->onDelete('cascade');
    $table->text('descripcion');
    $table->date('fecha');
    $table->string('resultado')->nullable();
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tratamientos');
    }
};
