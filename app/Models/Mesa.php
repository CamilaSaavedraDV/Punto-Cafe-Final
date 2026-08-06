<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mesa extends Model
{
    use HasFactory;

    protected $table = 'mesas';

    protected $fillable = [
        'numero',
        'estado',
    ];

    public function pedidoMesas(): HasMany
    {
        return $this->hasMany(PedidoMesa::class, 'mesa_id');
    }

    public function getPedidoActivoAttribute(): ?Pedido
    {
        $vinculo = $this->pedidoMesas()
            ->whereHas('pedido', fn ($q) => $q->whereNotIn('estado', ['entregado', 'cancelado']))
            ->latest()
            ->first();

        return $vinculo?->pedido;
    }
}