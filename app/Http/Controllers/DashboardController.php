<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pedido;

class DashboardController extends Controller
{
        /**
        * Muestra el dashboard con estadísticas del administrador
        *
        * @return \Illuminate\View\View
        */
        public function index()
        {
            $pedidos = Pedido::where('estado', '!=', 'pendiente')->orderBy('created_at')->get();

            
            $unidades = [];  // --> unidades vendidas por producto

            foreach ($pedidos as $pedido) {
                foreach ($pedido->detalles as $detalle) {
                    $nombre = $detalle->producto->nombre;

                    if (isset($unidades[$nombre])) {
                        $unidades[$nombre] = $unidades[$nombre] + $detalle->cantidad;
                    } else {
                        $unidades[$nombre] = $detalle->cantidad;
                    }
                }
            }

            arsort($unidades);

            // Facturación mensual
            $facturacion = [];

            foreach ($pedidos as $pedido) {
                $mes = $pedido->created_at->format('m/Y');

                if (isset($facturacion[$mes])) {
                    $facturacion[$mes] = $facturacion[$mes] + $pedido->total;
                } else {
                    $facturacion[$mes] = $pedido->total;
                }
            }

         //mes con mayor facturación
            $mejorMes = null;
            $mejorTotal = 0;

            foreach ($facturacion as $mes => $total) {
                if ($total > $mejorTotal) {
                    $mejorMes = $mes;
                    $mejorTotal = $total;
                }
            }

            

            return view('dashboard.index', [
                'unidades' => $unidades,
                'facturacion' => $facturacion,
                'mejorMes' => $mejorMes,
                'mejorTotal' => $mejorTotal,
              
            ]);
        }
            
}
