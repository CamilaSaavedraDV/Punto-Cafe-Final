<?php

namespace App\Http\Controllers;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.index');
    }

    public function usuarios()
    {
        return view('admin.usuarios');
    }

    public function productos()
    {
        return view('admin.productos');
    }

    public function pedidos()
    {
        return view('admin.pedidos');
    }

    public function reportes()
    {
        return view('admin.reportes');
    }

    public function configuracion()
    {
        return view('admin.configuracion');
    }
}