<x-layouts.main>
    <x-slot:title>Editar perfil</x-slot:title>

    <section class="productos py-5">
        <div class="container">

            <h1 class="text-center mb-5">Editar perfil</h1>

            <form action="{{ route('perfil.update') }}" method="post" class="producto-card p-4 rounded-4 mx-auto perfil-caja">
                @csrf

                <div class="mb-3">

                    <label for="name" class="form-label">Nombre</label>

                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $usuario->name) }}" @error('name') aria-describedby="error-name" @enderror>

                    @error('name')
                        <p class="text-danger" id="error-name">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>

                    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email', $usuario->email) }}" @error('email') aria-describedby="error-email" @enderror>
                    @error('email')
                        <p class="text-danger" id="error-email">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Nueva contraseña</label>

                    <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror"
                        aria-describedby="ayuda-password">
                    <p class="form-text" id="ayuda-password">Dejalo vacío si querés mantener la contraseña actual.</p>
                    @error('password')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <button type="submit" class="boton-canela btn btn-primary">Guardar cambios</button>
                    <a href="{{ route('perfil.show') }}" class="boton-canela-contorno btn btn-secondary">Cancelar</a>
                </div>
            </form>

        </div>
    </section>
</x-layouts.main>