<x-layouts.main>
    <x-slot:title>{{ $producto->nombre }}</x-slot:title>

    <section class="productos py-5">
        <div class="container">
            <article class="producto-card p-4 p-md-5 rounded-4">
                <div class="row g-4 align-items-start">

                    
                   <div class="col-md-6">
                        <a href="{{ route('productos') }}" class="enlace-volver d-inline-block mb-5">
                            <i class="bi bi-arrow-left" aria-hidden="true"></i> Volver a productos
                        </a>
                        <img src="{{ asset('img/' . $producto->imagen) }}" alt="{{ $producto->nombre }}" class="producto-imagen-detalle rounded-3">
                    </div>

                    <div class="col-md-6">

                        <h1 class="producto-nombre mb-3">{{ $producto->nombre }}</h1>

                        <p class="producto-precio mb-4">${{ number_format($producto->precio, 0, ',', '.') }}</p>

                        <p class="producto-descripcion">{{ $producto->descripcion }}</p>

                        <h2 class="fs-5">Características</h2>
                        <p>{{ $producto->caracteristicas }}</p>

                        <form action="{{ route('carrito.add', ['producto' => $producto->id]) }}" method="post" class="mt-4">
                            @csrf
                            <div class="row g-3 align-items-end">
                                <div class="col-12 col-md-auto">
                                    <label for="cantidad" class="form-label">Cantidad</label>
                                    <input type="number" name="cantidad" id="cantidad" class="form-control producto-cantidad"
                                        value="{{ old('cantidad', 1) }}" @error('cantidad') aria-describedby="error-cantidad" @enderror>
                                    @error('cantidad')
                                        <p class="text-danger mb-0" id="error-cantidad">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="col-12 col-md-auto">
                                    <button type="submit" class="boton-canela btn btn-primary">
                                         Agregar al carrito
                                    </button>
                                </div>
                            </div>
                        </form>

                        

                    </div>

                </div>
            </article>
        </div>
    </section>
</x-layouts.main>