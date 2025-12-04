<?php

namespace App\Http\Controllers;
use Illuminate\http\Request;
use illuminate\support\facades\DB;
use View;

 class PeliculaController extends Controller
{
    public function cartelera(){
        //dump and die
        $datos=array();
        $datos['name']='johan';
       return view('test')->with($datos);
    }
}