<x-layouts.main>
    <x-slot:title>Mis pedidos</x-slot:title>

    <section class="productos py-5">
        <div class="container">

            <h1 class="text-center mb-5">Mis pedidos</h1>

            @forelse ($pedidos as $pedido)
                <article class="producto-card p-4 rounded-4 mb-4">
                    <h2 class="fs-4 mb-3">Pedido N.º {{ $pedido->id }}</h2>

                    <dl class="row mb-3">
                        <dt class="col-sm-3">Fecha del pedido</dt>
                        <dd class="col-sm-9">{{ $pedido->created_at->format('d/m/Y') }}</dd>

                        <dt class="col-sm-3">Fecha de entrega</dt>
                        <dd class="col-sm-9">{{ $pedido->fecha_entrega }}</dd>

                        <dt class="col-sm-3">Estado</dt>
                        <dd class="col-sm-9">{{ $pedido->estado }}</dd>

                        <dt class="col-sm-3">Total</dt>
                        <dd class="col-sm-9">${{ number_format($pedido->total, 0, ',', '.') }}</dd>
                    </dl>

                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th scope="col">Producto</th>
                                    <th scope="col">Cantidad</th>
                                    <th scope="col">Precio pagado</th>
                                    <th scope="col">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pedido->detalles as $detalle)
                                    <tr>
                                        <td>
                                            <a href="{{ route('productos.show', ['producto' => $detalle->producto->id]) }}" class="enlace-canela">
                                                {{ $detalle->producto->nombre }}
                                            </a>
                                        </td>
                                        <td>{{ $detalle->cantidad }}</td>
                                        <td>${{ number_format($detalle->precio_pagado, 0, ',', '.') }}</td>
                                        <td>${{ number_format($detalle->precio_pagado * $detalle->cantidad, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </article>
            @empty
                <p class="text-center"><i class="bi bi-bag-x fs-4 me-2"></i>Todavía no realizaste ningún pedido.</p>
                <p class="text-center">
                    <a href="{{ route('productos') }}" class="boton-canela btn btn-primary">Ver productos</a>
                </p>
            @endforelse

        </div>
    </section>
</x-layouts.main>