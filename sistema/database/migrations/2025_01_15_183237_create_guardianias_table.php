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
        Schema::create('guardianias', function (Blueprint $table) {
            $table->unsignedBigInteger('id');//tipo de guardiania
            $table->string('nombre');
            $table->string('abreviatura',10);//A,B,C,D,...
            $table->text('descripcion')->nullable();
            $table->integer('cantidad');//cantidad guaridanias
            $table->integer('intervalo');//espacio de tiempo entre guardianias / dias de descanso
            $table->dateTime('fecha_inicio');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->tinyInteger('estado')->default(1);
            $table->timestamps();

            $table->primary('id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('guardianias');
    }
};
