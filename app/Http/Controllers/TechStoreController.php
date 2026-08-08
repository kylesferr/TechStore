<?php

namespace App\Http\Controllers;

class TechStoreController extends Controller
{
    public function inicio()
    {
        return view('inicio');
    }

    public function nosotros()
    {
        return view('nosotros');
    }

    public function productos()
    {
        return view('productos');
    }

    public function contacto()
    {
        return view('contacto');
    }
}