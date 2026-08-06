<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pedido extends Model
{
    use HasFactory;

    protected $table = 'pedidos';

    public const ESTADOS = ['pendiente', 'en_preparacion', 'disponible', 'entregado', 'cancelado'];

    protected $fillable = [
        'usuario_id',
        'origen',
        'estado',
        'observaciones',
        'total',
    ];

    protected $casts = [
        'total' => 'integer',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(DetallePedido::class, 'pedido_id');
    }

    public function pedidoMesa(): HasOne
    {
        return $this->hasOne(PedidoMesa::class, 'pedido_id');
    }

    public function getMesaAttribute(): ?Mesa
    {
        return $this->pedidoMesa?->mesa;
    }
}