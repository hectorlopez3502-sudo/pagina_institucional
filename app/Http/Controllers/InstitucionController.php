<?php

namespace App\Http\Controllers;

use App\Services\InformacionInstitucional;

class InstitucionController extends Controller
{
    // Muestra la vista donde se carga React
    public function index()
    {
        return view('institucion.index');
    }

    public function inicio()
    {
        $info = new InformacionInstitucional();
        return response()->json($info->inicio());
    }

    public function institucional()
    {
        $info = new InformacionInstitucional();
        return response()->json($info->institucional());
    }

    public function carreras()
    {
        $info = new InformacionInstitucional();
        return response()->json($info->carreras());
    }

    public function galeria()
    {
        $info = new InformacionInstitucional();
        return response()->json($info->galeria());
    }

    public function contacto()
    {
        $info = new InformacionInstitucional();
        return response()->json($info->contacto());
    }
}
