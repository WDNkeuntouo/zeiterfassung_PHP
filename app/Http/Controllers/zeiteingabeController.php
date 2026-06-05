<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class zeiteingabeController extends Controller
{
    public function fillTimeEntry(){
        $eintraege = collect([
            (object)[
                'datum'   => now()->format('Y-m-d'), // Aujourd'hui
                'projekt' => 'CRM-Implementierung',
                'beginn'  => '08:00',
                'ende'    => '17:00',
                'pause'   => 60,
                'stunden' => '08.00'
            ],
            (object)[
                'datum'   => now()->subDay()->format('Y-m-d'), // Hier
                'projekt' => 'Meeting mit Chef / Dokumentation',
                'beginn'  => '09:00',
                'ende'    => '15:30',
                'pause'   => 30,
                'stunden' => '06.00'
            ],
            (object)[
                'datum'   => '2026-06-02',
                'projekt' => 'Fehlerbehebung & Refactoring',
                'beginn'  => '08:00',
                'ende'    => '16:30',
                'pause'   => 60,
                'stunden' => '07.50'
            ]
        ]);

        // 2. On calcule automatiquement le total des heures de la collection (21.5)
        $gesamtstunden = $eintraege->sum('stunden');

        // 3. La date pour la topbar (ex: "Juni 2026")
        $datum = now()->locale('de')->translatedFormat('l, d. F Y');
        return view('zeiteingabe.show', compact('eintraege', 'gesamtstunden', 'datum'));
       /* return view('zeiteingabe.show')->with([
            'datum' => now()->locale('de')->translatedFormat('l, d. F Y'),
        ]);*/
    }

    public function createTimeEntry(Request $request){

        dd(now()->locale('de'));
    }
}
