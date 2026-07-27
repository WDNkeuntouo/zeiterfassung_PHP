<?php

namespace App\Http\Controllers;

use App\Helpers\TimeHelper;
use App\Http\Requests\WorkEntryRequest;
use App\Models\Month;
use App\Models\WorkEntry;
use App\Models\Year;
use Illuminate\Database\Eloquent\ModelNotFoundException;
class OverviewController extends Controller
{
    public function showAllYears()
    {
        try {
            $timeHelper = new TimeHelper();
            $results = Year::with(['months' => function ($query) {
                $query->wherePivot('month_hours', '!=', 0);
            }])
                ->orderByDesc('name')
                ->get()
                ->map(fn($year) => [
                    'name'          => $year->name,
                    'yearly_hours'  => $year->year_hours,
                    'months'        => $year->months->map(fn($month) => [
                        'name'          => $month->name,
                        'month_hours' => $month->pivot->month_hours,
                    ]),
                ]);

            return view('overview.showYear', ['yearlyData' => $results, 'timeHelper' => $timeHelper]);

        } catch (\Exception $e) {
            report($e);
            return back()->withErrors(['general' => 'Fehler beim Laden der Übersicht.']);
        }
    }

    public function getWorkHours(string $year, string $month)
    {
        try {
            $timeHelper = new TimeHelper();
            $yearModel  = Year::where('name', $year)->firstOrFail();
            $monthModel = Month::where('name', $month)->firstOrFail();

            $workEntries = WorkEntry::where('year_id', $yearModel->id)
                ->where('month_id', $monthModel->id)
                ->orderBy('date')
                ->get(['date', 'start_time', 'location', 'end_time', 'break_minutes', 'activity', 'note', 'work_hours']);
//            dd($workEntries);
            return response()->json(['data' => $workEntries, 'timeHelper' => $timeHelper]);

        } catch (ModelNotFoundException $e) {
            return response()->json(['data' => [], 'error' => 'Jahr oder Monat nicht gefunden.'], 404);

        } catch (\Exception $e) {
            report($e);
            return response()->json(['data' => [], 'error' => 'Ein unerwarteter Fehler ist aufgetreten.'], 500);
        }
    }


}
