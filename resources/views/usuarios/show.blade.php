<x-layouts.main>
    <x-slot:title>Detalle de {{ $usuario->name }}</x-slot:title>

    <section class="entradas-admin py-5">
        <div class="container">

           <div class="card shadow-sm mx-auto mb-5 usuario-detalle-card">
                <div class="card-body text-center p-4">
                    <h1 class="entradas-admin-titulo mb-4">
                        {{ $usuario->name }}
                    </h1>
                
                   <dl class="d-flex flex-row justify-content-start gap-5 text-start">
                        <div>
                            <dt>Email</dt>
                            <dd>{{ $usuario->email }}</dd>
                        </div>

                        <div>
                            <dt>Rol</dt>
                            <dd>{{ $usuario->rol->nombre }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

           <div class="card shadow-sm usuario-detalle-encargados">
                <div class="card-body p-4">
                    <h2 class="fs-4 mb-3">Pedidos realizados</h2>

                    @forelse ($pedidos as $pedido)
                        <article class="mb-4">
                            <h3 class="fs-5">Pedido #{{ $pedido->id }}</h3>

                            <dl class="d-flex flex-row flex-wrap gap-5">
                                <div>
                                    <dt>Fecha del pedido</dt>
                                    <dd>{{ $pedido->created_at->format('d/m/Y') }}</dd>
                                </div>
                                <div>
                                    <dt>Fecha de entrega</dt>
                                    <dd>{{ $pedido->fecha_entrega }}</dd>
                                </div>
                                <div>
                                    <dt>Estado</dt>
                                    <dd>{{ $pedido->estado }}</dd>
                                </div>
                                <div>
                                    <dt>Total</dt>
                                    <dd>${{ number_format($pedido->total, 0, ',', '.') }}</dd>
                                </div>
                            </dl>

                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead>
                                        <tr>
                                            <th scope="col">Producto</th>
                                            <th scope="col">Cantidad</th>
                                            <th scope="col">Precio pagado</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($pedido->detalles as $detalle)
                                            <tr>
                                                <td>{{ $detalle->producto->nombre }}</td>
                                                <td>{{ $detalle->cantidad }}</td>
                                                <td>${{ number_format($detalle->precio_pagado, 0, ',', '.') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </article>
                    @empty
                        <p class="fst-italic mb-0">
                            Este usuario todavía no realizó pedidos.
                        </p>
                    @endforelse

                    <a href="{{ route('admin.usuarios.index') }}"
                    class="boton-canela-contorno btn btn-secondary mt-4">
                        Volver al listado
                    </a>
                </div>
            </div>

    </section>
</x-layouts.main>