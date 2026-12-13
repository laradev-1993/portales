<?php

namespace App\Http\Controllers;
use App\Models\Producto;


// También hereda de la clase Controller con --extends--

class InicioController extends Controller{
   
    /**
    * Muestra en la página de inicio dos productos destacados subidos más recientemente.
    *
    */
    public function index()
    {
        $destacados = Producto::latest()->take(2)->get();

        return view('welcome', [
            'destacados' => $destacados,
        ]);
    }

   
}