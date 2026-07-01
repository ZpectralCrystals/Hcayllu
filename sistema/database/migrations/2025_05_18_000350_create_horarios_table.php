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
        Schema::create('horarios', function (Blueprint $table) {
            $table->id();     
            $table->unsignedBigInteger('turno_id')->nullable();          
            $table->unsignedBigInteger('servicio_tipo_id')->nullable();            
            $table->string('nombre');
            $table->string('abreviatura',20);
            $table->text('descripcion')->nullable();
            $table->time('hora_inicio', $precision = 0);
            $table->time('hora_fin', $precision = 0);
            $table->unsignedBigInteger('user_id')->nullable();            
            $table->tinyInteger('estado')->default(1);
            $table->timestamps();

            $table->foreign('turno_id')->references('id')->on('turnos');
            $table->foreign('servicio_tipo_id')->references('id')->on('servicio_tipos');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('horarios');
    }
};
