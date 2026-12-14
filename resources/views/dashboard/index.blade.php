<x-layouts.main>
    <x-slot:title>Dashboard</x-slot:title>

    <section class="productos py-5">
        <div class="container">

            <h1 class="text-center mb-5">Dashboard</h1>

            <div class="d-flex flex-wrap justify-content-center gap-3 mb-5">
                <a href="{{ route('entradas.index') }}" class="boton-canela btn btn-primary">
                    <i class="bi bi-journal-text" aria-hidden="true"></i> Administrar Blog
                </a>
                <a href="{{ route('admin.usuarios.index') }}" class="boton-canela btn btn-primary">
                    <i class="bi bi-people" aria-hidden="true"></i> Administrar Usuarios
                </a>
            </div>

            <div class="row g-4">
                <div class="col-md-6">
                    <section class="producto-card p-4 rounded-4 h-100">
                        <h2 class="fs-4">Productos más comprados</h2>
                        @if (count($unidades) > 0)
                            <ol class="mb-0">
                                @foreach ($unidades as $nombre => $cantidad)
                                    <li>{{ $nombre }}: {{ $cantidad }} unidades</li>
                                @endforeach
                            </ol>
                        @else
                            <p class="mb-0">Todavía no hay compras registradas.</p>
                        @endif
                    </section>
                </div>

                <div class="col-md-6">
                    <section class="producto-card p-4 rounded-4 h-100">
                        <h2 class="fs-4">Mes con mayor facturación:</h2>

                        @if ($mejorMes != null)
                            <p class="fs-5 mb-3">{{ $mejorMes }}: ${{ number_format($mejorTotal, 0, ',', '.') }}</p>

                            <hr>
                            <h3 class="fs-6">Detalle de facturación por mes:</h3>
                            <ul>
                                @foreach ($facturacion as $mes => $total)
                                    <li>{{ $mes }}: ${{ number_format($total, 0, ',', '.') }}</li>
                                @endforeach
                            </ul>
                        @else
                            <p>Todavía no hay facturación registrada.</p>
                        @endif
                    </section>
                </div>
            </div>

        </div>
    </section>
</x-layouts.main>