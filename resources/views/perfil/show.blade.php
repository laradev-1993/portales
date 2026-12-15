<x-layouts.main>
    <x-slot:title>Mi perfil</x-slot:title>

    <section class="productos py-5">
        <div class="container">

            <h1 class="text-center mb-5">Mi perfil</h1>

            <article class="producto-card p-4 rounded-4 mx-auto perfil-caja">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Nombre</dt>
                    <dd class="col-sm-8">{{ $usuario->name }}</dd>

                    <dt class="col-sm-4">Email</dt>
                    <dd class="col-sm-8">{{ $usuario->email }}</dd>

                    <dt class="col-sm-4">Miembro desde</dt>
                    <dd class="col-sm-8">{{ $usuario->created_at->format('d/m/Y') }}</dd>
                </dl>
                
               <div class="d-flex flex-wrap align-items-center justify-content-between mt-4">
                    <a href="{{ route('pedidos.index') }}" class="boton-canela btn btn-primary">
                        <i class="bi bi-bag" aria-hidden="true"></i> Ver mis pedidos
                    </a>
                    <a href="{{ route('perfil.edit') }}" class="link-secondary text-decoration-underline">Editar perfil</a>
                </div>
            </article>

        </div>
    </section>
</x-layouts.main>