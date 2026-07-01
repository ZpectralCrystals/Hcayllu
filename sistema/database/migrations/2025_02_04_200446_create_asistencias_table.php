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
        Schema::create('asistencias', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('empleado_id');
            $table->dateTime('fecha')->nullable();
            $table->unsignedBigInteger('guardiania_estado_id')->nullable();            
            $table->unsignedBigInteger('empleado_programacion_id')->nullable();            
            $table->text('observaciones')->nullable();
            $table->tinyInteger('generado')->default(1);//1:generado automaticamente, 0:ingreso manual
            $table->unsignedBigInteger('user_id')->nullable();
            $table->timestamps();

            $table->foreign('empleado_id')->references('id')->on('empleados');
            $table->foreign('guardiania_estado_id')->references('id')->on('guardiania_estados');
            $table->foreign('user_id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asistencias');
    }
};
