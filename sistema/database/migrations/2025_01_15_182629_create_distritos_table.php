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
        Schema::create('distritos', function (Blueprint $table) {
            $table->unsignedBigInteger('id');
            $table->unsignedBigInteger('provincia_id');
            $table->unsignedBigInteger('departamento_id');
            $table->string('codigo', 6);//ubigeo
            $table->string('abreviatura', 20)->nullable();
            $table->string('nombre');            
            $table->tinyInteger('estado')->default(1);
            $table->timestamps();

            $table->primary('id');
            $table->foreign('provincia_id')->references('id')->on('provincias');
            $table->foreign('departamento_id')->references('id')->on('departamentos');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('distritos');
    }
};
