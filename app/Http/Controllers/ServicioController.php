<?php

namespace App\Http\Controllers;

class ServicioController
{
    public function index(){
        $servicios="aqui todos los datos de mis servicios";
        return view('servicios.index',compact('servicios'));
    }
}
