<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PerfilController extends Controller
{
    /**
     * Mostrar el perfil del usuario autenticado.
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function show(Request $request)
    {
        return view('perfil.show', [
            'usuario' => $request->user(),
        ]);
    }

    /**
     * Mostrar el formulario para EDITAR los datos del usuario autenticado
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function edit(Request $request)
    {
        return view('perfil.edit', [
            'usuario' => $request->user(),
        ]);
    }

    /**
    * Valida y guarda los cambios del perfil del usuario autenticado.
    * La contraseña solo se modifica si se completa el campo. Si queda vacío, queda igual
    *
    * @param Request $request
    * 
    */
    public function update(Request $request)
    {
        $usuario = $request->user();

        $request->validate([
            'name' => ['required'],
            'email' => ['required', 'email', 'unique:users,email,' . $usuario->id],
            'password' => ['nullable', 'min:8'],
        ], [
            'name.required' => 'El nombre es obligatorio.',
            'email.required' => 'El email es obligatorio.',
            'email.email' => 'El email no tiene un formato válido.',
            'email.unique' => 'Ya existe una cuenta con ese email.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
        ]);

        $data = $request->only(['name', 'email']);

        if ($request->input('password') != null) {
            $data['password'] = Hash::make($request->input('password'));
        }

        $usuario->update($data);

        return to_route('perfil.show')
            ->with('feedback.message', 'Tus datos se actualizaron correctamente.')
            ->with('feedback.status', 'success');
    }
}
