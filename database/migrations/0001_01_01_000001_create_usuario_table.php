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
        Schema::create('usuario', function (Blueprint $table) {
            $table->id('id_usuario');
            $table->string('nombre', 120);
            $table->string('apellido', 120)->nullable();
            $table->string('email', 180)->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->string('telefono', 30)->nullable();
            $table->string('direccion', 200)->nullable();
            $table->enum('rol', [
                'ADMINISTRADOR',
                'COCINERO',
                'RECEPCIONISTA',
                'ENCARGADO',
                'CLIENTE',
            ]);
            $table->enum('estado', ['activo', 'licencia', 'inactivo'])->default('activo');
            $table->timestamp('fecha_registro')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuario');
    }
};