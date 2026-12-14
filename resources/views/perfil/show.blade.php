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
                
                <a href="{{ route('perfil.edit') }}" class="boton-canela btn btn-primary mt-4">Editar perfil</a>
            </article>

        </div>
    </section>
</x-layouts.main>