<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
    * Crea la tabla con el detalle de cada pedido: producto, cantidad y el precio que se pagó.
    */
    public function up(): void
    {
        Schema::create('detalles_pedido', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pedido_fk')->constrained('pedidos', 'id');
            $table->foreignId('producto_fk')->constrained('productos', 'id');
            $table->unsignedSmallInteger('cantidad');
            $table->unsignedInteger('precio_pagado');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detalles_pedido');
    }
};
