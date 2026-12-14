<?php

namespace App\Http\Controllers;
use App\Models\Producto;
use Illuminate\Http\Request;

class CarritoController extends Controller
{
    /**
     * Agrega un producto al carrito guardado en la sesión.
     *
     * @param Request $request
     * @param Producto $producto
     * 
     */
    public function add(Request $request, Producto $producto)
    {
        $request->validate([
            'cantidad' => ['required', 'integer', 'min:1', 'max:10'],
        ], [
            'cantidad.required' => 'Indicá la cantidad.',
            'cantidad.integer' => 'La cantidad debe ser un número entero.',
            'cantidad.min' => 'La cantidad mínima es 1.',
            'cantidad.max' => 'La cantidad máxima por producto es 10.',
        ]);

        $carrito = [];

        if (session()->has('carrito')) {
            $carrito = session()->get('carrito');
        }


        if (isset($carrito[$producto->id])) {
            $carrito[$producto->id] = $carrito[$producto->id] + $request->input('cantidad');
        } else {
            $carrito[$producto->id] = $request->input('cantidad');
        }

        session()->put('carrito', $carrito);

        return to_route('productos.show', ['producto' => $producto->id])
            ->with('feedback.message', 'Producto agregado al carrito.')
            ->with('feedback.status', 'success');
    }

    /**
     * Sirve para mostrar los productos del carrito con sus subtotales y el total.
     *
     */
    public function index()
    {
        $carrito = [];

        if (session()->has('carrito')) {
            $carrito = session()->get('carrito');
        }

        $items = [];
        $total = 0;

        foreach ($carrito as $productoId => $cantidad) {
            $producto = Producto::find($productoId);

            if ($producto != null) {
                $subtotal = $producto->precio * $cantidad;

                $items[] = [
                    'producto' => $producto,
                    'cantidad' => $cantidad,
                    'subtotal' => $subtotal,
                ];

                $total = $total + $subtotal;
            }
        }

        return view('carrito.index', [
            'items' => $items,
            'total' => $total,
        ]);
    }


    /**
    * Sacar un producto del carrito guardado en la sesión.
    *
    * @param Producto $producto
    * 
    */
        public function remove(Producto $producto)
        {
            $carrito = [];

            if (session()->has('carrito')) {
                $carrito = session()->get('carrito');
            }

            if (isset($carrito[$producto->id])) {
                unset($carrito[$producto->id]);
            }

            session()->put('carrito', $carrito);

            return to_route('carrito.index')
                ->with('feedback.message', 'Producto eliminado del carrito.')
                ->with('feedback.status', 'success');
        }
}
