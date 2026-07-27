<?php

namespace App\Http\Requests;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class WorkEntryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $startOfMonth = now()->startOfMonth()->format('Y-m-d');
        $today        = now()->format('Y-m-d');

        $startTime = $this->input('start_time');
        $endTime   = $this->input('end_time');
        $maxPause  = 0;

        if ($startTime && $endTime) {
            $start    = Carbon::parse($startTime);
            $end      = Carbon::parse($endTime);
            $maxPause = max(0, $start->diffInMinutes($end));
        }

        return [
            'date'  => [
                'required',
                'date',
                "after_or_equal:{$startOfMonth}",
                "before_or_equal:{$today}",
                'unique:work_entries'
            ],
            'start_time' => [
                'required',
                'date_format:H:i',
                'before:end_time',
            ],
            'end_time'   => [
                'required',
                'date_format:H:i',
                'after:start_time',
                function ($attribute, $value, $fail) {
                    $start = Carbon::parse($this->input('start_time'));
                    $end   = Carbon::parse($value);
                    if ($end->lessThanOrEqualTo($start)) {
                        $fail('Die Endzeit muss nach der Startzeit liegen.');
                    }
                },
            ],
            'break_minutes'  => [
                'required',
                'integer',
                'min:0',
                "max:{$maxPause}",
                function ($attribute, $value, $fail) use ($maxPause) {
                    if ($this->input('break_minutes') == $maxPause) {
                        $fail('Die Pausenzeit darf nicht gleich der Arbeitszeit sein.');
                    }
                }
            ],
            'location'     => [
                'required',
                Rule::in(['Office', 'Homeoffice', 'Remote']),
            ],
            'activity' => ['required', 'string', 'max:255', 'min:3'],
            'note'     => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'date.required'          => 'Das Datum ist erforderlich.',
            'date.after_or_equal'    => 'Das Datum muss im aktuellen Monat liegen.',
            'date.before_or_equal'   => 'Das Datum darf nicht in der Zukunft liegen.',
            'start_time.required'    => 'Die Startzeit ist erforderlich.',
            'start_time.date_format' => 'Die Startzeit muss im Format HH:MM sein.',
            'start_time.before'      => 'Die Startzeit muss vor der Endzeit liegen.',
            'end_time.required'      => 'Die Endzeit ist erforderlich.',
            'end_time.date_format'   => 'Die Endzeit muss im Format HH:MM sein.',
            'end_time.after'         => 'Die Endzeit muss nach der Startzeit liegen.',
            'break_minutes.required' => 'Die Pause ist erforderlich.',
            'break_minutes.min'      => 'Die Pause darf nicht negativ sein.',
            'break_minutes.max'      => "Die Pause darf die Gesamtarbeitszeit von {$this->input('start_time')} bis {$this->input('end_time')} nicht überschreiten.",
            'location.required'      => 'Der Arbeitsort ist erforderlich.',
            'location.in'            => 'Der Arbeitsort muss Büro, Homeoffice oder Remote sein.',
            'activity.required'      => 'Das Projekt / die Tätigkeit ist erforderlich.',
            'activity.min'           => 'Das Projekt / die Tätigkeit muss mindestens 3 Buchstaben haben.',
        ];
    }
}
