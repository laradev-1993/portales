<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pedido;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;


class MercadoPagoController extends Controller
{
    /**
     * Muestra la página de pago de un pedido pendiente del usuario autenticado.
     * Crea la orden en Mercado Pago y envía a la vista la URL de pago.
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
            if (!isset($response['checkout_url'])) {
            Log::error('Mercado Pago no devolvió checkout_url: ' . json_encode($response));

                return to_route('pedidos.index')
                    ->with('feedback.message', 'No pudimos iniciar el pago. Intentá de nuevo más tarde.')
                    ->with('feedback.status', 'danger');
            }

            $checkout_url = $response['checkout_url'];

            
                return view('mercadopago.checkout', [
                    'pedido' => $pedido,
                    'checkout_url' => $checkout_url
                ]);
            }

    /**
     * Muestra la página de pago exitoso y registra en el log los parámetros recibidos
     */
    public function success(Request $request)
    {
       
        // Registra que el usuario regresó a la página de éxito.
        Log::info('-----------------------------------------------');
        Log::info('✅ Confirmación del success.');

        // Registra los parámetros recibidos en la URL.
        Log::info('Parámetros recibidos:', $request->query());

        // Devuelve la vista de confirmación.
        return view('mercadopago.success');
        
    }   


    /**
     * Recibe y valida las notificaciones webhook enviadas por Mercado Pago.
     *
     * Registra los datos de la petición en el log y verifica su autenticidad
     * comparando el hash HMAC SHA-256 contra la firma recibida en los encabezados.
     * 
     */
    public function paymentConfirmation(Request $request)
    {
       
        // guradar en el log de Laravel los detalles de la peticiónque llegan.
        Log::info('-------------------------------------');
        Log::info('Notificación recibida desde Mercado Pago');
        Log::info('Datos del cierpo de la petición ' . json_encode($request->input(), JSON_PRETTY_PRINT));
        Log::info('Datos del query string ' . json_encode($request->query(), JSON_PRETTY_PRINT));
        Log::info('Encabezados de la petición ' . json_encode($request->header(), JSON_PRETTY_PRINT));
       
        try {
            // Validación de la autenticidad de la petición:
            $dataId = $request->query('data_id');
            $xRequestId = $request->header('x-request-id');
            $xSignature = $request->header('x-signature');
            $notificationSecret = config('mercadopago.notification_secret');

            //extraer las partes del signature
            $signatureParts = explode(',', $xSignature);
            $signatureTS = substr($signatureParts[0], 3); // extrae el ts, quitando los 1eros 3 caracteres
            $signatureV1 = substr($signatureParts[1], 3);

            //Manifest
            $manifest = "id:$dataId;request-id:$xRequestId;ts:$signatureTS;";

            //Hash de verificación, cálculo:
            $calculatedHash = hash_hmac('sha256', $manifest, $notificationSecret);

            if($signatureV1 == null || !hash_equals($calculatedHash, $signatureV1)){
                throw new \Exception("La notificación no se pudo verificar.");
            }

            Log::info('👍La notificación fue validada');

        } catch (\Throwable $th) {
            Log::info('👎 La notificación no se validó');
            abort(401);
        }

        

        
    }
}
