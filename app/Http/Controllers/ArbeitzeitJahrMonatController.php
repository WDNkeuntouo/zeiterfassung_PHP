<?php

namespace App\Http\Controllers;

use App\Models\Arbeitszeit;
use App\Models\Jahr;
use App\Models\Monat;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ArbeitzeitJahrMonatController extends Controller
{
    public function allYear(){
        $results = Jahr::with(['monats' =>
        function ($query) {
            $query->wherePivot('monat_stunden',"!=",'00:00');}])->orderByDesc('name')->get()->map(function ($jahr) {
//            return view('uebersicht.jahr',[
//                'jahresDaten' =>  Jahr::with(['monats'=> function ($query) {
//                    $query->wherePivot('monat_stunden',"!=",'00:00');
//                }])->orderByDesc('name')->get(),
//            ]);
            // On reconstruit un tableau propre à la volée
            return [
                'name' => $jahr->name,
                'jahr_stunden' => $jahr->jahr_stunden,
                'monat'  => $jahr->monats->map(function ($monat) {
                    return [
                        'name'          => $monat->name,
                        'monat_stunden' => $monat->pivot->monat_stunden
                    ];
                })
            ];
        });

        return view('uebersicht.jahr',[
            'jahresDaten' =>  $results
            ]);
    }

    public function workHour(string $jahr, string $monat)
    {

        $jahrModel  = Jahr::where('name', $jahr)->first();
        $monatModel = Monat::where('name', $monat)->first();

        if (!$jahrModel || !$monatModel) {
            return response()->json(['data' => []]);
        }

        $arbeitszeiten = Arbeitszeit::where('jahr_id', $jahrModel->id)
            ->where('monat_id', $monatModel->id)
            ->orderBy('datum')
            ->get(['datum', 'beginn', 'ort', 'ende', 'pause', 'taetigkeit', 'notiz', 'arbeit_stunden']);

        return response()->json(['data' => $arbeitszeiten]);
    }
}
