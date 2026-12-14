<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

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
}
