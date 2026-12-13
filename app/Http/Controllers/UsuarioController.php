<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Pedido;


class UsuarioController extends Controller
{
   /**
     *  Mostrar el listado de usuarios registrados con su rol
     *
     */

     public function index()
    {
        $usuarios = User::with(['rol'])->get();

        return view('usuarios.index', [
            'usuarios' => $usuarios,
        ]);
    }


       /**
        * Muestra el detalle de un usuario, con el rol y los pedidos que realizó.
        *
        * @param User $usuario Usuario obtenido por Route Model Binding.
        * 
        */
        public function show(User $usuario)
        {
            $pedidos = Pedido::where('user_fk', $usuario->id)->latest()->get();

            return view('usuarios.show', [
                'usuario' => $usuario,
                'pedidos' => $pedidos,
            ]);
        }
}
