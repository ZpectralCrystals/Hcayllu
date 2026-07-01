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
        Schema::create('privilegios', function (Blueprint $table) {
            $table->unsignedBigInteger('rol_id');
            $table->unsignedBigInteger('submodulo_id');
            $table->unsignedBigInteger('modulo_id');
            $table->timestamps();

            $table->foreign('rol_id')->references('id')->on('roles');
            $table->foreign('submodulo_id')->references('id')->on('submodulos');
            $table->primary(['rol_id', 'submodulo_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('privilegios');
    }
};
