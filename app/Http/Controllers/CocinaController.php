<?php

namespace App\Http\Controllers;

class CocinaController extends Controller
{
    public function index()
    {
        return view('cocina.index');
    }

    public function pedidos()
    {
        return view('cocina.pedidos');
    }

    public function historial()
    {
        return view('cocina.historial');
    }
}