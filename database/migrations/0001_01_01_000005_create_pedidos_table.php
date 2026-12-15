<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')
                ->nullable()
                ->constrained('usuario', 'id_usuario')
                ->nullOnDelete();
            $table->string('origen', 30)->default('cliente'); // cliente | recepcion
            $table->enum('estado', [
                'pendiente',
                'en_preparacion',
                'disponible',
                'entregado',
                'cancelado',
            ])->default('pendiente');
            $table->string('observaciones', 255)->nullable();
            $table->unsignedInteger('total')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};