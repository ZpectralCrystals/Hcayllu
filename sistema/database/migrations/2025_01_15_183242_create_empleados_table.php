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
        Schema::create('empleados', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 50)->nullable();
            $table->tinyInteger('asoc_tipo');//0:empresa, 1:proveedor, 2:visitante
            $table->unsignedBigInteger('proveedor_id')->nullable();
            $table->unsignedBigInteger('identidad_documento_id')->nullable();
            $table->string('nro_documento', 20)->nullable();
            $table->string('nombre');
            $table->string('apaterno')->nullable();
            $table->string('amaterno')->nullable();
            $table->string('telefono')->nullable();
            $table->string('tel_referencia')->nullable();
            $table->string('correo')->nullable();
            $table->unsignedBigInteger('departamento_id')->nullable();
            $table->unsignedBigInteger('provincia_id')->nullable();
            $table->unsignedBigInteger('distrito_id')->nullable();
            $table->string('direccion')->nullable();
            $table->string('dir_referencia')->nullable();
            $table->char('sexo', 1)->nullable();
            $table->char('civil', 1)->nullable();
            $table->dateTime('nacimiento')->nullable();   
            $table->unsignedBigInteger('proyecto_id')->nullable();         
            $table->unsignedBigInteger('sede_id')->nullable();
            $table->unsignedBigInteger('area_id')->nullable();
            $table->unsignedBigInteger('categoria_id')->nullable();
            $table->string('cargo')->nullable();
            $table->unsignedBigInteger('turno_id')->nullable();
            $table->unsignedBigInteger('guardiania_id')->nullable();
            $table->dateTime('fecha_inicio')->nullable();   
            $table->dateTime('fecha_fin')->nullable();   
            $table->unsignedBigInteger('user_id')->nullable();
            $table->tinyInteger('estado')->default(1);
            $table->timestamps();

            $table->foreign('proveedor_id')->references('id')->on('proveedores');
            $table->foreign('identidad_documento_id')->references('id')->on('identidad_documentos');
            $table->foreign('departamento_id')->references('id')->on('departamentos');
            $table->foreign('provincia_id')->references('id')->on('provincias');
            $table->foreign('distrito_id')->references('id')->on('distritos');
            $table->foreign('proyecto_id')->references('id')->on('proyectos');
            $table->foreign('sede_id')->references('id')->on('sedes');
            $table->foreign('area_id')->references('id')->on('areas');
            $table->foreign('categoria_id')->references('id')->on('categorias');
            $table->foreign('turno_id')->references('id')->on('turnos');
            $table->foreign('guardiania_id')->references('id')->on('guardianias');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('empleados');
    }
};
