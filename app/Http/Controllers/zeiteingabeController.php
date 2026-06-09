<?php

namespace App\Http\Controllers;

use App\Http\Requests\WorkEntryRequest;
use App\Models\Arbeitszeit;
use App\Models\Jahr;
use App\Models\Monat;
use Carbon\Carbon;
use Illuminate\Http\Request;

class zeiteingabeController extends Controller
{
    public function fillTimeEntry(){
        $currentMonth = now()->month;
        $currentYear  = now()->year;


        $monatName = now()->locale('de')->monthName; // ex: "Juni"

        $monatModel = Monat::where('name', ucfirst($monatName))->first();
        $jahrModel  = Jahr::where('name', $currentYear)->first();

        // Fetch this month's work entries ordered by date descending
        $eintraege = Arbeitszeit::whereMonth('datum', $currentMonth)
            ->whereYear('datum', $currentYear)
            ->orderBy('datum', 'desc')
            ->limit(3)
            ->get();
        $gesamtstunden = $jahrModel->monats()
            ->wherePivot('monat_id', $monatModel->id)
            ->first()
            ?->pivot
            ?->monat_stunden ?? '0:00';

        // 3. La date pour la topbar (ex: "Juni 2026")
        $datum = now()->locale('de')->translatedFormat('l, d. F Y');
        return view('zeiteingabe.zeigen', compact('eintraege', 'gesamtstunden', 'datum'));
       /* return view('zeiteingabe.show')->with([
            'datum' => now()->locale('de')->translatedFormat('l, d. F Y'),
        ]);*/
    }

    public function createTimeEntry(WorkEntryRequest $request){

        $arbeitszeit = new Arbeitszeit($request->validated());
        $start        = Carbon::parse($arbeitszeit->beginn);
        $end          = Carbon::parse($arbeitszeit->ende);
        $netMinutes   = $start->diffInMinutes($end) - (int) $arbeitszeit->pause;
        $netHours     = floor($netMinutes / 60);
        $netMins      = $netMinutes % 60;
        $arbeitStunden = sprintf('%02d:%02d', $netHours, $netMins);
        $arbeitszeit->arbeit_stunden = $arbeitStunden;
        $datum      = Carbon::parse($arbeitszeit->datum);
        $monatName  = $datum->locale('de')->translatedFormat('F'); // ex: "Juni"
        $monatModel = Monat::where('name', ucfirst($monatName))->first();
        $jahrModel  = Jahr::where('name', $datum->year)->first();
        $arbeitszeit->monat_id= $monatModel->id;
        $arbeitszeit->jahr_id= $jahrModel->id;
        $arbeitszeit->save();
        $pivot = $jahrModel->monats()->where('monat_id', $monatModel->id)->first();
        if ($pivot) {
            // Découpe les heures du pivot (HH:MM) pour ajouter les nouvelles minutes
            list($h, $m) = explode(':', $pivot->pivot->monat_stunden);
            $totalMinutes = ($h * 60) + $m + $netMinutes;

            $newH = floor($totalMinutes / 60);
            $newM = $totalMinutes % 60;

            $jahrModel->monats()->updateExistingPivot($monatModel->id, [
                'monat_stunden' => sprintf('%02d:%02d', $newH, $newM)
            ]);
        }else {
            // Si le mois n'est pas encore lié à cette année, on le crée
            $jahrModel->monats()->attach($monatModel->id, [
                'monat_stunden' => $arbeitStunden
            ]);
        }
        list($yh, $ym) = explode(':', $jahrModel->jahr_stunden);
        $totalYearMinutes = ($yh * 60) + $ym + $netMinutes;

        $jahrModel->update([
            'jahr_stunden' => sprintf('%02d:%02d', floor($totalYearMinutes / 60), $totalYearMinutes % 60)
        ]);
        return to_route('zeiteingabe.einzeigen')->with('success',"Die Daten wurden erfolgreich erfasst.");
    }
}
