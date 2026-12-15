<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reportes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')
                ->nullable()
                ->constrained('usuario', 'id_usuario')
                ->nullOnDelete();
            $table->string('nombre', 120)->nullable();
            $table->string('apellido', 120)->nullable();
            $table->string('email', 180)->nullable();
            $table->text('mensaje');
            $table->enum('estado', ['pendiente', 'atendido'])->default('pendiente');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reportes');
    }
};