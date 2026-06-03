<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class zeiteingabeController extends Controller
{
    public function zeiteingabe(){

        return view('zeiteingabe.show')->with([
            'datum' => now()->locale('de')->translatedFormat('l, d. F Y'),
        ]);
    }
}
