<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
    * Sirve para mostrar el dashboard del administrador.
    *
    * @return \Illuminate\View\View
    */
    public function index()
    {
        return view('dashboard.index');
    }
}
