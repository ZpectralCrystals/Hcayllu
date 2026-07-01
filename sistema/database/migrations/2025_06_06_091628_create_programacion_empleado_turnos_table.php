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
        Schema::create('programacion_empleado_turnos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('empleado_programacion_id')->nullable();
            $table->unsignedBigInteger('turno_id')->nullable();
            $table->dateTime('fecha_inicio')->nullable();
            $table->dateTime('fecha_fin')->nullable();           
            $table->unsignedBigInteger('user_id')->nullable();            
            $table->timestamps();

            $table->foreign('empleado_programacion_id')->references('id')->on('empleado_programaciones');       
            $table->foreign('turno_id')->references('id')->on('turnos'); 
            $table->foreign('user_id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('programacion_empleado_turnos');
    }
};
