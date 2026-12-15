<x-layouts.main>
    <x-slot:title>Pago exitoso</x-slot:title>

    <section class="productos py-5">
        <div class="container">

            <article class="producto-card p-4 p-md-5 rounded-4 text-center">

                <i class="bi bi-check-circle-fill text-success display-3 mb-3" aria-hidden="true"></i>

                <h1 class="mb-3">¡Pago realizado con éxito!</h1>

                <p class="mb-4">
                    Gracias por tu compra. Tu pago fue procesado correctamente.
                </p>

                <a href="{{ route('pedidos.index') }}" class="boton-canela btn btn-primary">
                    Ver mis pedidos
                </a>

            </article>

        </div>
    </section>
</x-layouts.main>
