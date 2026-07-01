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
        Schema::create('guardiania_estados', function (Blueprint $table) {
            $table->unsignedBigInteger('id');
            $table->string('nombre');
            $table->string('abreviatura',10);
            $table->string('color',10);
            $table->text('descripcion')->nullable();
            $table->tinyInteger('asiste')->default(1);//labora 
            $table->tinyInteger('cuenta')->default(1);//cuenta para el calculo de la asistencia 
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
        Schema::dropIfExists('guardiania_estados');
    }
};
