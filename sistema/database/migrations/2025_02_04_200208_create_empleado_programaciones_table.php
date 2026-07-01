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
        Schema::create('empleado_programaciones', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('empleado_id');
            $table->tinyInteger('asoc_tipo');//0:empresa, 1:proveedor, 2:visitante            
            $table->unsignedBigInteger('guardiania_id')->nullable();
            $table->unsignedBigInteger('guardiania_estado_id')->nullable();
            $table->dateTime('fecha_inicio')->nullable();
            $table->dateTime('fecha_fin')->nullable();
            $table->string('servicios')->nullable();            
            $table->tinyInteger('asiste')->default(1);//labora 
            $table->tinyInteger('esperado')->default(1);//se ajusta a la programacion
            $table->unsignedBigInteger('user_id')->nullable();
            $table->timestamps();

            $table->foreign('empleado_id')->references('id')->on('empleados');            
            $table->foreign('guardiania_id')->references('id')->on('guardianias');
            $table->foreign('guardiania_estado_id')->references('id')->on('guardiania_estados');            
            $table->foreign('user_id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('empleado_programaciones');
    }
};
