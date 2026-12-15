<x-layouts.main>
    <x-slot:title>Pagar pedido</x-slot:title>

    <section class="productos py-5">
        <div class="container">

            <h1 class="text-center mb-2">Pagar pedido N.º {{ $pedido->id }}</h1>
            <p class="text-center mb-5">Revisá el detalle antes de pagar con Mercado Pago.</p>

            <article class="producto-card p-4 rounded-4 mb-4">
                <dl class="row mb-4">
                    <dt class="col-sm-3">Fecha de entrega</dt>
                    <dd class="col-sm-9">{{ $pedido->fecha_entrega }}</dd>
                </dl>

                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th scope="col">Producto</th>
                                <th scope="col">Precio</th>
                                <th scope="col">Cantidad</th>
                                <th scope="col">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pedido->detalles as $detalle)
                                <tr>
                                    <td>{{ $detalle->producto->nombre }}</td>
                                    <td>${{ number_format($detalle->precio_pagado, 0, ',', '.') }}</td>
                                    <td>{{ $detalle->cantidad }}</td>
                                    <td>${{ number_format($detalle->precio_pagado * $detalle->cantidad, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th scope="row" colspan="3">Total</th>
                                <td>${{ number_format($pedido->total, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>

                </div>

                <form action="#" id="mpForm">
                    <button type="submit" class="boton-canela btn btn-primary">Pagar</button>
                </form>
            
            </article>
        </div>
    </section>

    <script>
        const checkOutUrl = '{{ $checkout_url }}';
        
        document.getElementById('mpForm').addEventListener('submit', function (e) {
            e.preventDefault();
            location.href = checkOutUrl;
        });

    </script>
</x-layouts.main>