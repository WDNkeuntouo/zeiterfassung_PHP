<?php

namespace App\Http\Controllers;

use App\Helpers\TimeHelper;
use App\Http\Requests\WorkEntryRequest;
use App\Models\Month;
use App\Models\WorkEntry;
use App\Models\Year;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Log;
use Psy\Readline\Hoa\Console;

class TimeEntryController extends Controller
{
    public function showTimeEntry()
    {
        try {
            $currentYear  = now()->year;
            $monthName = now()->locale('de')->monthName;

            $monthModel = Month::where('name', ucfirst($monthName))->first();
            $yearModel  = Year::where('name', $currentYear)->first();
            $timeHelper = new TimeHelper();

            if ($yearModel == null || $monthModel == null) {
                return view('timeEntry.show', [
                    'entries'       => [],
                    'totalHours'    => 0,
                    'date'          => now()->locale('de')->translatedFormat('l, d. F Y'),
                    'timeEntryHelper' => $timeHelper,
                ]);
            }

            // Fetch this month's work entries ordered by date descending
            $entries = WorkEntry::where('year_id', $yearModel->id)
                ->where('month_id', $monthModel->id)
                ->orderBy('date', 'desc')
                ->limit(3)
                ->get();
            $totalHours = $yearModel->months()
                ->where('months.id', $monthModel->id)
                ->first()
                ?->pivot
                ?->month_hours ?? 0;
            return view('timeEntry.show', [
                'entries'       => $entries,
                'totalHours'    => $totalHours,
                'date'          => now(),
                'timeEntryHelper' => $timeHelper,
            ]);

        } catch (ModelNotFoundException $e) {
            return back()->withErrors(['general' => 'Jahr oder Monat wurde nicht gefunden.']);
        } catch (\Exception $e) {
            report($e);
            return back()->withErrors(['general' => 'Ein unerwarteter Fehler ist aufgetreten.']);
        }
    }

    public function createTimeEntry(WorkEntryRequest $request)
    {

        try {
            $workEntry = new WorkEntry($request->validated());
            $start     = Carbon::parse($workEntry->start_time);
            $end       = Carbon::parse($workEntry->end_time);

            $workEntry->work_hours = $start->diffInMinutes($end) - (int) $workEntry->break_minutes;

            $date      = Carbon::parse($workEntry->date);
            $monthName = $date->locale('de')->translatedFormat('F');

            $yearModel  = Year::where('name', $date->year)->first();
            $monthModel = Month::where('name', ucfirst($monthName))->firstOrCreate(['name' => ucfirst($monthName),]);

            $workEntry->month_id = $monthModel->id;
            $workEntry->year_id  = $yearModel->id;
            $workEntry->save();

            $updatedMonthMinutes = WorkEntry::where('year_id', $yearModel->id)
                ->where('month_id', $monthModel->id)
                ->sum('work_hours');

            $yearModel->months()->syncWithoutDetaching([
                $monthModel->id => ['month_hours' => $updatedMonthMinutes]
            ]);
            // Recalculate year total from DB
            $updatedYearMinutes = WorkEntry::where('year_id', $yearModel->id)
                ->sum('work_hours');

            $yearModel->update(['year_hours' => $updatedYearMinutes]);

            return to_route('zeiteingabe.einzeigen')
                ->with('success', 'Die Daten wurden erfolgreich erfasst.');

        } catch (ModelNotFoundException $e) {
            return back()
                ->withInput()
                ->withErrors(['datum' => 'Jahr oder Monat wurde in der Datenbank nicht gefunden.']);

        } catch (\Exception $e) {
            report($e);
            return back()
                ->withInput()
                ->withErrors(['general' => 'Ein unerwarteter Fehler ist aufgetreten. Bitte versuchen Sie es erneut.']);
        }
    }

    public function getWorkEntryByDate(string $year, string $month, string $date){
        try{
            $yearModel  = Year::where('name', $year)->firstOrFail();
            $monthModel = Month::where('name', $month)->firstOrFail();

            $workEntry = WorkEntry::where('year_id', $yearModel->id)
                ->where('month_id', $monthModel->id)
                ->where('date', $date)
                ->firstOrFail();
            return view('timeEntry.update', [
                'workEntry' => $workEntry,
            ]);

        }catch (ModelNotFoundException $e){
            return back()
                ->withInput()
                ->withErrors(['datum' => 'Jahr oder Monat wurde in der Datenbank nicht gefunden.']);

        } catch (\Exception $e) {
            report($e);
            return back()
                ->withInput()
                ->withErrors(['general' => 'Ein unerwarteter Fehler ist aufgetreten. Bitte versuchen Sie es erneut.']);
        }
    }

    public function updateWorkEntry(WorkEntryRequest $request, WorkEntry $workEntry)
    {
        $oldWorkEntry = $request->workEntry;
//        dd($oldWorkEntry, $workEntry);
        $updateWorkEntry = $request->validated();
        $start     = Carbon::parse($updateWorkEntry->start_time);
        $end       = Carbon::parse($updateWorkEntry->end_time);
        $updateWorkEntry->work_hours = $start->diffInMinutes($end) - (int) $updateWorkEntry->break_minutes;
        $workEntry->update($updateWorkEntry);

//        $updatedMonthMinutes = WorkEntry::where('year_id', $yearModel->id)
//            ->where('month_id', $monthModel->id)
//            ->sum('work_hours');

//        $yearModel->months()->syncWithoutDetaching([
//            $monthModel->id => ['month_hours' => $updatedMonthMinutes]
//        ]);
//        // Recalculate year total from DB
//        $updatedYearMinutes = WorkEntry::where('year_id', $yearModel->id)
//            ->sum('work_hours');
//
//        $yearModel->update(['year_hours' => $updatedYearMinutes]);

    }

    public function deleteWorkEntry(string $year, string $month, string $date)
    {
        try {
            $yearModel  = Year::where('name', $year)->firstOrFail();
            $monthModel = Month::where('name', $month)->firstOrFail();

            $workEntry = WorkEntry::where('year_id', $yearModel->id)
                ->where('month_id', $monthModel->id)
                ->where('date', $date)
                ->firstOrFail();

            $workEntry->delete();

            $updatedMonthMinutes = WorkEntry::where('year_id', $yearModel->id)
                ->where('month_id', $monthModel->id)
                ->sum('work_hours');

            $yearModel->months()->updateExistingPivot($monthModel->id, [
                'month_hours' => $updatedMonthMinutes
            ]);

            $updatedYearMinutes = WorkEntry::where('year_id', $yearModel->id)->sum('work_hours');
            $yearModel->update(['year_hours' => $updatedYearMinutes]);

            return response()->json(['data' => []])
               /* ->with('success', 'Die Zeiteingabe wurde erfolgreich gelöscht.')*/;

        } catch (ModelNotFoundException $e) {
            return response()->json(['error' => 'Eintrag nicht gefunden.'], 404);

        } catch (\Exception $e) {
            report($e);
            return response()->json(['error' => 'Ein unerwarteter Fehler ist aufgetreten.'], 500);
        }
    }
}
