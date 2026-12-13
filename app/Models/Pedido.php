<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


/**
* Representa un pedido realizado por un usuario.
* La fecha del pedido se registra con created_at.
*/
class Pedido extends Model
{
    protected $fillable = ['user_fk', 'fecha_entrega', 'estado', 'total'];

    
    // Un pedido pertenece a un usuario
    
    public function user(){
        return $this->belongsTo(User::class, 'user_fk', 'id');
    }

    /**
     * Un pedido tiene muchos detalles / ítems (uno por cada producto del pedido).
     */
    public function detalles(){
        return $this->hasMany(DetallePedido::class, 'pedido_fk', 'id');
    }
}
