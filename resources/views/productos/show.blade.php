<x-layouts.main>
    <x-slot:title>{{ $producto->nombre }}</x-slot:title>

    <section class="productos py-5">
        <div class="container">
            <article class="producto-card p-4 p-md-5 rounded-4">
                <h1 class="producto-nombre mb-4 text-center">{{ $producto->nombre }}</h1>

                <img src="{{ asset('img/' . $producto->imagen) }}" alt="{{ $producto->nombre }}" class="producto-imagen rounded-3 mb-4">

                <p class="producto-descripcion">{{ $producto->descripcion }}</p>

                <h2 class="fs-5">Características</h2>
                <p>{{ $producto->caracteristicas }}</p>

                <p class="producto-precio text-center">${{ number_format($producto->precio, 0, ',', '.') }}</p>

                <div class="d-flex justify-content-center gap-2">
                    <a href="{{ route('productos') }}" class="boton-canela-contorno btn btn-secondary">Volver a productos</a>
                    <a href="{{ route('contacto') }}" class="boton-canela btn btn-primary">Encargar</a>
                </div>
            </article>
        </div>
    </section>
</x-layouts.main>