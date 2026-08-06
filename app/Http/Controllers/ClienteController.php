<?php

namespace App\Http\Controllers;

class ClienteController extends Controller
{
    public function index()
    {
        return view('cliente.index');
    }

    public function menu()
    {
        return view('cliente.menu');
    }

    public function carrito()
    {
        return view('cliente.carrito');
    }

    public function pedidos()
    {
        return view('cliente.pedidos');
    }

    public function perfil()
    {
        return view('cliente.perfil');
    }
}