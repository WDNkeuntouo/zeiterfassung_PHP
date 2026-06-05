<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ArbeitzeitJahrMonatController extends Controller
{
    //
    public function allYear(){
        return view('uebersicht.years');
    }
}
