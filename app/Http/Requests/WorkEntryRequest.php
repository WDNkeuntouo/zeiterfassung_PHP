<?php

namespace App\Http\Requests;

use Carbon\Carbon;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\Arbeitszeit;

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
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $startOfMonth = now()->startOfMonth()->format('Y-m-d');
        $today        = now()->format('Y-m-d');

        // Calculate the difference in minutes between beginn and ende
        // to validate that pause doesn't exceed the total duration
        $beginTime = $this->input('beginn');
        $endTime   = $this->input('ende');
        $maxPause  = 0;

        if ($beginTime && $endTime) {
            $start    = Carbon::parse($beginTime);
            $end      = Carbon::parse($endTime);
            $maxPause = max(0, $start->diffInMinutes($end));
        }

        return [
            'datum'  => [
                'required',
                'date',
                "after_or_equal:{$startOfMonth}",
                "before_or_equal:{$today}",
                'unique:arbeitszeits'
            ],
            'beginn' => [
                'required',
                'date_format:H:i',
                'before:ende',
            ],
            'ende'   => [
                'required',
                'date_format:H:i',
                'after:beginn',
                // Ende must stay on the same day — no overnight shifts
                function ($attribute, $value, $fail) {
                    $begin = Carbon::parse($this->input('beginn'));
                    $end   = Carbon::parse($value);
                    if ($end->lessThanOrEqualTo($begin)) {
                        $fail('Die Endzeit muss nach der Startzeit liegen.');
                    }
                },
            ],
            'pause'  => [
                'required',
                'integer',
                'min:0',
                "max:{$maxPause}",
                function ($attribute, $value, $fail) use ($maxPause) {
                    if ($this->input('pause') == $maxPause){
                        $fail('Die Pausenzeit darf nicht gleich der Arbeitszeit sein.');
                    }
                }
            ],
            'ort'     => [
                'required',
                Rule::in(['Büro', 'Homeoffice', 'Remote']),
            ],
            'taetigkeit' => ['required', 'string', 'max:255', 'min:3'],
            'notiz'   => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'datum.required'          => 'Das Datum ist erforderlich.',
            'datum.after_or_equal'    => 'Das Datum muss im aktuellen Monat liegen.',
            'datum.before_or_equal'   => 'Das Datum darf nicht in der Zukunft liegen.',
            'beginn.required'         => 'Die Startzeit ist erforderlich.',
            'beginn.date_format'      => 'Die Startzeit muss im Format HH:MM sein.',
            'beginn.before'           => 'Die Startzeit muss vor der Endzeit liegen.',
            'ende.required'           => 'Die Endzeit ist erforderlich.',
            'ende.date_format'        => 'Die Endzeit muss im Format HH:MM sein.',
            'ende.after'              => 'Die Endzeit muss nach der Startzeit liegen.',
            'pause.required'          => 'Die Pause ist erforderlich.',
            'pause.min'               => 'Die Pause darf nicht negativ sein.',
            'pause.max'               => "Die Pause darf die Gesamtarbeitszeit von {$this->input('beginn')} bis {$this->input('ende')} nicht überschreiten.",
            'ort.required'            => 'Der Arbeitsort ist erforderlich.',
            'ort.in'                  => 'Der Arbeitsort muss Büro, Homeoffice oder Remote sein.',
            'taetigkeit.required'        => 'Das Projekt / die Tätigkeit ist erforderlich.',
            'taetigkeit.min'        => 'Das Projekt / die Tätigkeit muss mindesten 3 Bushtabe haben.',
        ];
    }
}
