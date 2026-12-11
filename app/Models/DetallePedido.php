<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


/**
 * Almacena el detalle de los productos incluidos en un pedido.
 */
class DetallePedido extends Model
{
    protected $table = 'detalles_pedido';

    protected $fillable = ['pedido_fk', 'producto_fk', 'cantidad', 'precio_pagado'];

    /**
     * Un detalle pertenece a un pedido.
     */
    public function pedido(){
        return $this->belongsTo(Pedido::class, 'pedido_fk', 'id');
    }

    /**
     * Un detalle pertenece a un producto.
     */
    public function producto(){
        return $this->belongsTo(Producto::class, 'producto_fk', 'id');
    }
}
