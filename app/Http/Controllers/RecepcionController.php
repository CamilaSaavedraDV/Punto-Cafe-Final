<?php

namespace App\Http\Controllers;

class RecepcionController extends Controller
{
    public function index()
    {
        return view('recepcion.index');
    }

    public function pedidos()
    {
        return view('recepcion.pedidos');
    }

    public function reservas()
    {
        return view('recepcion.reservas');
    }
}