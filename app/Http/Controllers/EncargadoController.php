<?php

namespace App\Http\Controllers;

class EncargadoController extends Controller
{
    public function index()
    {
        return view('encargado.index');
    }

    public function reportes()
    {
        return view('encargado.reportes');
    }

    public function empleados()
    {
        return view('encargado.empleados');
    }

    public function productos()
    {
        return view('encargado.productos');
    }
}