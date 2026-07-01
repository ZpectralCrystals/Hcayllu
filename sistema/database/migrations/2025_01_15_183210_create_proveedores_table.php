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
        Schema::create('proveedores', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('servicio_tipo_id');
            $table->string('nro_documento', 20)->nullable();
            $table->string('razon_social');
            $table->string('telefono')->nullable();
            $table->string('correo')->nullable();
            $table->string('web')->nullable();
            $table->string('direccion')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->tinyInteger('estado')->default(1);
            $table->timestamps();

            $table->foreign('servicio_tipo_id')->references('id')->on('servicio_tipos');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proveedores');
    }
};
