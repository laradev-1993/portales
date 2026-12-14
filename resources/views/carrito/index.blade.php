<x-layouts.main>
    <x-slot:title>Carrito</x-slot:title>

    <section class="productos py-5">
        <div class="container">

            <h1 class="text-center mb-5">Mi carrito</h1>

            @if (count($items) > 0)
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th scope="col">Producto</th>
                                <th scope="col">Precio</th>
                                <th scope="col">Cantidad</th>
                                <th scope="col">Subtotal</th>
                                <th scope="col"><span class="visually-hidden">Acciones</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($items as $item)
                                <tr>
                                    <td>
                                        <a href="{{ route('productos.show', ['producto' => $item['producto']->id]) }}" class="enlace-canela">
                                            {{ $item['producto']->nombre }}
                                        </a>
                                    </td>
                                    <td>${{ number_format($item['producto']->precio, 0, ',', '.') }}</td>
                                    <td>{{ $item['cantidad'] }}</td>
                                    <td>${{ number_format($item['subtotal'], 0, ',', '.') }}</td>
                                    <td>
                                        <form action="{{ route('carrito.remove', ['producto' => $item['producto']->id]) }}" method="post">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-danger btn-sm" aria-label="Quitar {{ $item['producto']->nombre }} del carrito">
                                                <i class="bi bi-trash" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <p class="text-end fs-4">Total: ${{ number_format($total, 0, ',', '.') }}</p>

                <form action="{{ route('pedidos.store') }}" method="post" class="mt-4">
                    @csrf
                    <div class="row g-3 align-items-end justify-content-end">
                        <div class="col-12 col-md-auto me-5">

                            <label for="fecha_entrega" class="form-label">Elegir fecha de entrega</label>

                            <input type="date" name="fecha_entrega" id="fecha_entrega" class="form-control"
                                value="{{ old('fecha_entrega') }}" min="{{ date('Y-m-d', strtotime('+2 days')) }}"
                                @error('fecha_entrega') aria-describedby="error-fecha" @enderror>

                            @error('fecha_entrega')
                                <p class="text-danger mb-0" id="error-fecha">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="col-12 col-md-auto">
                            <button type="submit" class="boton-canela btn btn-primary">Confirmar pedido</button>
                        </div>
                    </div>
                </form>
            @else
                <p class="text-center"><i class="bi bi-cart-x fs-4 me-2"></i>Tu carrito está vacío...</p>
                <p class="text-center">
                    <a href="{{ route('productos') }}" class="boton-canela btn btn-primary">Ver productos</a>
                </p>
            @endif

        </div>
    </section>
</x-layouts.main>