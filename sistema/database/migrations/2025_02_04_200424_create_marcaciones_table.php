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
        Schema::create('marcaciones', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('empleado_id');
            $table->unsignedBigInteger('empleado_programacion_id')->nullable();
            $table->tinyInteger('asoc_tipo');//0:empresa, 1:proveedor, 2:visitante            
            $table->unsignedBigInteger('servicio_tipo_id')->nullable();
            $table->unsignedBigInteger('proveedor_id')->nullable();            
            $table->unsignedBigInteger('sede_id')->nullable();
            $table->dateTime('fecha')->nullable();
            $table->decimal('valor_referencial', $precision = 9, $scale = 2)->nullable();
            $table->text('observaciones')->nullable();
            $table->string('imagen_referencial')->nullable();
            $table->unsignedBigInteger('horario_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->tinyInteger('estado')->default(1);//1:dentro de los parametros esperados (APP), 0:excepcional (WEB MANUAL)
            $table->timestamps();

            $table->foreign('empleado_id')->references('id')->on('empleados');
            $table->foreign('servicio_tipo_id')->references('id')->on('servicio_tipos');
            $table->foreign('proveedor_id')->references('id')->on('proveedores');
            $table->foreign('sede_id')->references('id')->on('sedes');
            $table->foreign('user_id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('marcaciones');
    }
};
