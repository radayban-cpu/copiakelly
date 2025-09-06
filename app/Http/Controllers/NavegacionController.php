<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\DatoPersonal;

class NavegacionController extends Controller
{
    public function inicio()
    {
        return view('inicio');
    }

    public function acercaDe()
    {
        // Tomamos el primer registro de la tabla datos_personales
        $dato = DatoPersonal::first();

        // Pasamos el objeto completo a la vista
        return view('acerca-de', compact('dato'));
    }

    public function resumen()
    {
        return view('resumen');
    }

    public function servicio()
    {
        return view('servicio');
    }

    public function portafolio()
    {
        return view('portafolio');
    }

    public function contacto()
    {
        return view('contacto');
    }
}
