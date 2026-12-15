<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pedido;
use Illuminate\Support\Facades\Auth;

class MercadoPagoController extends Controller
{
    /**
     * Mostrar la página de pago de un pedido
     */
    public function checkout(Request $request, Pedido $pedido)
        {

            if ($pedido->user_fk != $request->user()->id) { //el usuario solo puede pagar sus propios pedidos
                abort(403);
            }
      

            //Un pedido que ya no está pendiente no se vuelve a cobrar.
            if ($pedido->estado != 'pendiente') {
                return to_route('pedidos.index')
                    ->with('feedback.message', 'Ese pedido ya no está pendiente de pago.')
                    ->with('feedback.status', 'danger');
            }
            
            //Preparar el payload (carga de información) para hacer la petición a Mercado Pago 
            $payload = [
                'type' => 'online',
                'processing_mode' => 'manual',
                'total_amount' => (string) $pedido->total,
                //esto se puede vincular al id del carrito de compras.
                'external_reference' => 'canela_' . $pedido->id,
                //registrar el mail del comprador
                'payer' =>[
                    'email' => Auth::user()->email,
                ],
                'items' => $pedido->detalles->map(fn ($detalle) => [
                    'title' => $detalle->producto->nombre,
                    'unit_price' => (string) $detalle->precio_pagado,
                    'quantity' => $detalle->cantidad,
                ])->all(),
            //configurar las URLs de retorno. 
                'config' => [
                    'online' => [
                        'success_url' => route('mp.checkout.success', ['pedido' => $pedido->id]),
                        'auto_return' => 'approved',
                    ],
                ],

            ];

            $ch = curl_init('https://api.mercadopago.com/v1/orders'); // ch: curl handle | curl_init() recibe la url a dónde realizar la petición del fetch
            
            curl_setopt_array($ch, [
               
                CURLOPT_RETURNTRANSFER => true,  //el browser recibe la respuesta como texto plano
                CURLOPT_POST => true,
                CURLOPT_HTTPHEADER => [
                    //1° encabezado: el token de autenticación
                    'Authorization: Bearer ' . config('mercadopago.access_token'),
                    'Content-Type: application/json',
                    //3°encabezado: token para "seguridad" para prevenir que una compra se ejecuta dos o más veces.
                    //se crea la clave usando un UUID.
                    'X-Idempotency-Key: ' . bin2hex(random_bytes(16)),
                ],
                CURLOPT_POSTFIELDS => json_encode($payload),
                CURLOPT_SSL_VERIFYPEER => false,
            ]);

            //Ejecutar la petición de curl usando la función curl_excec($ch) {con el handler}
            $response = curl_exec($ch); 
            $response = json_decode($response, true);
            $checkout_url = $response['checkout_url'];

         
            return view('mercadopago.checkout', [
                'pedido' => $pedido,
                'checkout_url' => $checkout_url
            ]);
        }


    public function success(Request $request)
    {

    }   



    public function paymentConfirmation(Request $request)
    {

    }
}
