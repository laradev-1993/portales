<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DetallePedido;
use App\Models\Pedido;
use App\Models\Producto;
use Illuminate\Support\Facades\DB;

class PedidoController extends Controller
{
    /**
     * Crea el pedido con los productos del carrito y vacía el carrito
     *
     * @param Request $request
     * 
     */
    public function store(Request $request)
    {
        $minimo = date('Y-m-d', strtotime('+2 days')); //que el pedido se realiza con 48hs de anticipación.

        $request->validate([
            'fecha_entrega' => ['required', 'date', 'after_or_equal:' . $minimo],
        ], [
            'fecha_entrega.required' => 'Elegí una fecha de entrega.',
            'fecha_entrega.date' => 'La fecha de entrega no es válida.',
            'fecha_entrega.after_or_equal' => 'La fecha de entrega debe ser al menos 2 días después de hoy.',
        ]);

        $carrito = [];

        if (session()->has('carrito')) {
            $carrito = session()->get('carrito');
        }

        if (count($carrito) == 0) {
            return to_route('carrito.index')
                ->with('feedback.message', 'Tu carrito está vacío.')
                ->with('feedback.status', 'danger');
        }

            $items = [];
            $total = 0;
            $hayFaltantes = false;

                foreach ($carrito as $productoId => $cantidad) {
                    $producto = Producto::find($productoId);

                    if ($producto == null) {
                        // si el producto ya no existe: se saca del carrito
                        unset($carrito[$productoId]);
                        $hayFaltantes = true;
                    } else {
                        $items[] = ['producto' => $producto, 'cantidad' => $cantidad];
                        $total = $total + ($producto->precio * $cantidad);
                    }
                }

                if ($hayFaltantes) {
                    session()->put('carrito', $carrito);

                    return to_route('carrito.index')
                        ->with('feedback.message', 'Algunos productos del carrito ya no están disponibles. Revisá tu carrito y confirmá de nuevo.')
                        ->with('feedback.status', 'danger');
                }

            $pedido = DB::transaction(function () use ($request, $items, $total) {
                    $pedido = Pedido::create([
                        'user_fk' => $request->user()->id,
                        'fecha_entrega' => $request->input('fecha_entrega'),
                        'estado' => 'pendiente',
                        'total' => $total,
                    ]);

                    foreach ($items as $item) {
                        DetallePedido::create([
                            'pedido_fk' => $pedido->id,
                            'producto_fk' => $item['producto']->id,
                            'cantidad' => $item['cantidad'],
                            'precio_pagado' => $item['producto']->precio,
                        ]);
                    }

                    return $pedido;
                });

            session()->put('carrito', []);

                return to_route('mp.checkout', ['pedido' => $pedido->id])
                    ->with('feedback.message', 'Pedido registrado. Completá el pago para confirmarlo.')
                    ->with('feedback.status', 'success');
    }
              

    /**
     * Mostrar el historial de pedidos del usuario autenticado.
     *
     * @param Request $request
     * 
     */
    public function index(Request $request)
    {
        $pedidos = Pedido::where('user_fk', $request->user()->id)->latest()->get();

        return view('pedidos.index', ['pedidos' => $pedidos]);
    }
}
