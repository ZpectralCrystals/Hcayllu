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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger('asoc_tipo');//0:empresa, 1:proveedor, 2:visitante
            $table->unsignedBigInteger('rol_id')->nullable();
            $table->unsignedBigInteger('empleado_id')->nullable();
            $table->string('siglas');
            $table->string('apodo');
            $table->string('nombre');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->tinyInteger('estado')->default(1);
            $table->timestamps();

            $table->foreign('rol_id')->references('id')->on('roles');
            $table->foreign('empleado_id')->references('id')->on('empleados');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
