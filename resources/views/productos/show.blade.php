<x-layouts.main>
    <x-slot:title>{{ $producto->nombre }}</x-slot:title>

    <section class="productos py-5">
        <div class="container">
            <article class="producto-card p-4 p-md-5 rounded-4">
                <div class="row g-4 align-items-center">

                    <div class="col-md-6">
                        <img src="{{ asset('img/' . $producto->imagen) }}" alt="{{ $producto->nombre }}" class="producto-imagen-detalle rounded-3">
                    </div>

                    <div class="col-md-6">
                        
                        <h1 class="producto-nombre mb-3">{{ $producto->nombre }}</h1>

                        <p class="producto-precio mb-4">${{ number_format($producto->precio, 0, ',', '.') }}</p>

                        <p class="producto-descripcion">{{ $producto->descripcion }}</p>

                        <h2 class="fs-5">Características</h2>
                        <p>{{ $producto->caracteristicas }}</p>

                        <div class="d-flex flex-wrap gap-2 mt-4">
                            <a href="{{ route('productos') }}" class="boton-canela-contorno btn btn-secondary">Volver a productos</a>
                            <a href="{{ route('contacto') }}" class="boton-canela btn btn-primary">Encargar</a>
                        </div>
                    </div>

                </div>
            </article>
        </div>
    </section>
</x-layouts.main>