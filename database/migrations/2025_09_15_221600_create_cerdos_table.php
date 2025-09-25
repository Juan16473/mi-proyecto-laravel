<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up()
{
    Schema::create('cerdos', function (Blueprint $table) {
        $table->id();
        $table->string('nombre');
        $table->string('raza');
        $table->float('peso')->nullable();
        $table->date('fecha_nacimiento')->nullable();
        $table->text('estado_salud')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cerdos');
    }
};
