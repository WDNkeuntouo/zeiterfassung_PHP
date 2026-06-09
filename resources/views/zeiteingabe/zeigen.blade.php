@php use Carbon\Carbon; @endphp
@extends('layouts.base')

@section('title', 'zeiteingabe')
@section('container')
    <div class="min-h-screen flex flex-col p-6 md:pt-[26px] md:px-[40px] md:pb-[40px]">

        <div class="flex items-center justify-between mb-[24px] shrink-0">
            <div>
                <h1 class="font-bricolage text-[27px] font-bold text-[#0a1f4d] tracking-[-0.02em] m-0 leading-none">
                    Zeiteingabe
                </h1>
                <div class="text-[13.5px] text-[#516391] mt-[8px] font-medium">{{ $datum }}</div>
            </div>
        </div>

        @if(session('success'))
            <div id='success' class="bg-[#ecfdf5] border border-[#d1fae5] rounded-[14px] p-4 flex gap-[12px] mb-6 animate-[fade_0.3s_ease_both]">
                <div class="w-[34px] h-[34px] rounded-[10px] bg-[#d1fae5] flex items-center justify-center flex-none text-[#059669]">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="w-[18px] h-[18px]">
                        <path d="M20 6L9 17l-5-5"/>
                    </svg>
                </div>
                <p class="text-[13px] leading-[1.55] text-[#065f46] m-0 font-medium">
                    {{session('success')}}
                </p>
            </div>
        @endif

        {{--
            Flat grid — all 3 blocks are direct children so CSS order works freely.
            Mobile  (1 col): Erfasste Zeit → Formulaire → Letzte Einträge  (order 1, 2, 3)
            Desktop (2 cols): Formulaire spans left col (rows 1+2), right col has Erfasste Zeit then Letzte Einträge
        --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 lg:grid-rows-[auto_1fr] gap-6">

            {{-- [MOBILE: 2nd] [DESKTOP: left col, spans both rows] — Time entry form --}}
            <div class="order-2 lg:order-1 lg:row-span-2 bg-white border border-[#e4ebf7] rounded-[18px] p-6 md:p-[28px] shadow-[0_1px_3px_rgba(10,31,77,0.05)] flex flex-col">
                <div class="mb-5">
                    <h3 id="formTitle" class="font-bricolage text-[21px] font-bold text-[#0a1f4d] tracking-[-0.02em] m-0 leading-none">
                        Neue Zeiterfassung
                    </h3>
                </div>

                {{-- Global validation error banner --}}
                @if ($errors->any())
                    <div class="mb-4 bg-red-50 border border-red-200 rounded-[12px] px-4 py-3">
                        <div class="text-[13px] font-semibold text-red-700 mb-1">Bitte korrigieren Sie die folgenden Fehler:</div>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li class="text-[12.5px] text-red-600">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form id="timeEntryForm" action="{{ route('zeiteingabe.erstellen') }}" method="POST" class="flex flex-col gap-4">
                    @csrf
                    {{-- Datum --}}
                    <div>
                        <label class="block text-[13px] font-semibold mb-[7px] text-[#0a1f4d]">Datum</label>
                        <x-input type="date" name="datum" id="inputDate"
                               value="{{ old('datum') }}"
                               min="{{ now()->startOfMonth()->format('Y-m-d') }}"
                               max="{{ now()->format('Y-m-d') }}"/>
                    </div>
                    {{-- Beginn / Ende / Pause --}}
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        {{-- Beginn --}}
                        <div>
                            <label class="block text-[13px] font-semibold mb-[7px] text-[#0a1f4d]">Beginn</label>
                            <x-input type="time" name="beginn" id="inputStartTime"
                                   value="{{ old('beginn') }}"/>
                        </div>
                        {{-- Ende --}}
                        <div>
                            <label class="block text-[13px] font-semibold mb-[7px] text-[#0a1f4d]">Ende</label>
                            <x-input type="time" name="ende" id="inputEndTime"
                                   value="{{ old('ende') }}" />
                        </div>
                        {{-- Pause --}}
                        <div>
                            <label class="block text-[13px] font-semibold mb-[7px] text-[#0a1f4d]">Pause (Min.)</label>
                            <x-input type="number" name="pause" id="inputBreakMinutes"
                                   value="{{ old('pause') }}"
                                   min="0" placeholder="60" />
                        </div>
                    </div>
                    {{-- Ort --}}
                    <div>
                        <label class="block text-[13px] font-semibold mb-[7px] text-[#0a1f4d]">Arbeitsort</label>
                        <select name="ort" id="inputOrt"
                                class="w-full bg-[#f1f6ff] border rounded-[13px] p-3 text-[14.5px] outline-none focus:ring-4 focus:ring-[#e3edff] cursor-pointer {{ $errors->has('ort') ? 'border-red-400 bg-red-50' : 'border-[#e4ebf7]' }}">
                            <option value="" disabled {{ old('ort') ? '' : 'selected' }}>Ort wählen...</option>
                            <option value="Büro"       {{ old('ort') === 'Büro'       ? 'selected' : '' }}>🏢 Büro</option>
                            <option value="Homeoffice" {{ old('ort') === 'Homeoffice' ? 'selected' : '' }}>🏠 Homeoffice</option>
                            <option value="Remote"     {{ old('ort') === 'Remote'     ? 'selected' : '' }}>🌍 Remote</option>
                        </select>
                        @error('ort')
                        <x-error/>
                        @enderror
                    </div>

                    {{-- Projekt / Tätigkeit --}}
                    <div>
                        <label class="block text-[13px] font-semibold mb-[7px] text-[#0a1f4d]">Projekt / Tätigkeit</label>
                        <x-input type="text" name="taetigkeit" id="inputProject"
                               value="{{ old('projekt') }}"
                               placeholder="z. B. CRM-Implementierung" />
                    </div>

                    {{-- Notiz --}}
                    <div>
                        <label class="block text-[13px] font-semibold mb-[7px] text-[#0a1f4d]">Notiz (optional)</label>
                        <textarea id="inputNote" name="notiz" rows="3"
                                  class="w-full bg-[#f1f6ff] border rounded-[13px] p-3 text-[14.5px] outline-none focus:ring-4 focus:ring-[#e3edff] {{ $errors->has('notiz') ? 'border-red-400 bg-red-50' : 'border-[#e4ebf7]' }}">{{ old('notiz') }}</textarea>
                        @error('notiz')
                        <x-error/>
                        @enderror
                    </div>

                    <div class="flex justify-end gap-3 border-t border-[#e4ebf7] pt-4">
                        <button type="button" id="cancelButton" onclick="cancelEdit()"
                                class="px-5 py-[12px] rounded-[12px] font-semibold text-[14px] text-[#516391] bg-white border border-[#e4ebf7] hover:bg-[#f1f6ff] transition-colors">
                            Abbrechen
                        </button>
                        <x-button title="Erfassen & speichern" type="submit" />
                    </div>
                </form>
            </div>

            {{-- [MOBILE: 1st] [DESKTOP: right col, row 1] — Calculated work time card --}}
            <div class="order-1 lg:order-2 bg-white border border-[#e4ebf7] rounded-[18px] p-6 shadow-[0_1px_3px_rgba(10,31,77,0.05)]">
                <div class="font-bricolage text-[16px] font-semibold mb-1">Erfasste Zeit</div>
                <div class="text-[13px] text-[#516391] mb-5">Automatisch berechnet aus Ihren Angaben.</div>

                <div class="bg-gradient-to-br from-blue-600 to-[#11337f] text-white rounded-[14px] p-5 flex items-center justify-between">
                    <div>
                        <div class="text-[12.5px] text-[#bcd3ff] font-medium" id="selectedDateLabel"> erfasst</div>
                        <div class="font-bricolage text-[30px] font-bold" id="calculatedHours">00:00 Std.</div>
                    </div>
                    <svg viewBox="0 0 24 24" fill="none" stroke="#bcd3ff" stroke-width="2" class="w-10 h-10 shrink-0">
                        <circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>
                    </svg>
                </div>
            </div>

            {{-- [MOBILE: 3rd] [DESKTOP: right col, row 2] — Recent entries list --}}
            <div class='order-3 bg-white border border-[#e4ebf7] rounded-[18px] p-6 shadow-[0_1px_3px_rgba(10,31,77,0.05)] flex flex-col'>
                <div class="font-bricolage text-[16px] font-semibold mb-1">Letzte Einträge</div>
                <div class="text-[13px] text-[#516391] mb-5">Ihre zuletzt erfassten Zeiten.</div>

                <div class="space-y-3 max-h-[380px] overflow-y-auto pr-1" id="recentEntriesList">
                    @forelse($eintraege as $entry)
                        @php
                            $entryDate = Carbon::parse($entry->datum);
                            if ($entryDate->isToday())         $dateLabel = 'Heute';
                            elseif ($entryDate->isYesterday()) $dateLabel = 'Gestern';
                            else                               $dateLabel = $entryDate->locale('de')->translatedFormat('d. F Y');
                        @endphp

                        <div class="p-4 rounded-[14px] bg-[#f1f6ff] border border-[#e3edff] flex items-center justify-between gap-4 hover:border-blue-200 transition-all">
                            <div class="min-w-0">
                                <div class="font-semibold text-[#0a1f4d] text-[14.5px] truncate">
                                    {{ $entry->taetigkeit ?? 'Keine Angabe' }}
                                </div>
                                <div class="text-[12.5px] text-[#516391] mt-0.5">
                                    {{ $dateLabel }} • {{ $entry->beginn }} - {{ $entry->ende }} ({{ $entry->pause }} Pause)
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                            <span class="inline-flex items-center justify-center bg-[#e3edff] text-[#11337f] font-bold px-3 py-1 rounded-[10px] text-[13.5px]">
                                {{ $entry->arbeit_stunden }} Std.
                            </span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8 text-[#516391] text-[14px]">
                            Keine Einträge für diesen Monat gefunden.
                        </div>
                    @endforelse
                </div>

                <div class="flex justify-between items-center mt-4 border-t border-[#e4ebf7] pt-4 text-[14px]">
                    <span class="text-[#516391] font-medium">Gesamtstunden diesen Monat:</span>
                    <span class="font-bold text-[#0a1f4d] text-[16px]">{{ $gesamtstunden }} Std.</span>
                </div>
            </div>

        </div>
    </div>

    <script>
        // Attend que la page soit totalement chargée
        document.addEventListener('DOMContentLoaded', function() {
            const alert = document.getElementById('@yield('infoId')');

            // Si l'alerte existe sur la page
            if (alert) {
                // Démarre un chrono de 5000 millisecondes (5 secondes)
                setTimeout(() => {
                    // Ajoute une transition douce pour la rendre transparente
                    alert.style.transition = 'opacity 0.5s ease';
                    alert.style.opacity = '0';

                    // La supprime complètement de la page après le fondu (500ms)
                    setTimeout(() => alert.remove(), 500);
                }, 5000);
            }
        });
        document.addEventListener('DOMContentLoaded', function () {

            const startTimeInput    = document.querySelector('[name="beginn"]');
            const endTimeInput      = document.querySelector('[name="ende"]');
            const breakMinutesInput = document.querySelector('[name="pause"]');
            const dateInput         = document.querySelector('[name="datum"]');

            const calculatedHoursDisplay = document.getElementById('calculatedHours');
            const selectedDateLabel      = document.getElementById('selectedDateLabel');

            const padToTwoDigits = (n) => String(n).padStart(2, '0');

            function getCurrentLocalDateTime() {
                const now = new Date();
                return {
                    date: `${now.getFullYear()}-${padToTwoDigits(now.getMonth() + 1)}-${padToTwoDigits(now.getDate())}`,
                    time: `${padToTwoDigits(now.getHours())}:${padToTwoDigits(now.getMinutes())}`
                };
            }

            function updateCalculatedHours() {
                if (!calculatedHoursDisplay) return;

                const startValue     = startTimeInput  ? startTimeInput.value  : '';
                const endValue       = endTimeInput    ? endTimeInput.value    : '';
                const breakInMinutes = breakMinutesInput ? (Number(breakMinutesInput.value) || 0) : 0;

                if (startValue && endValue) {
                    const [startHour, startMin] = startValue.split(':').map(Number);
                    const [endHour,   endMin  ] = endValue.split(':').map(Number);

                    let netMinutes = (endHour * 60 + endMin) - (startHour * 60 + startMin) - breakInMinutes;
                    if (netMinutes < 0) netMinutes = 0;

                    const hours   = Math.floor(netMinutes / 60);
                    const minutes = netMinutes % 60;
                    calculatedHoursDisplay.textContent = padToTwoDigits(hours) + ':' + padToTwoDigits(minutes) + ' Std.';
                } else {
                    calculatedHoursDisplay.textContent = '00:00 Std.';
                }
            }

            function updateSelectedDateLabel() {
                if (!selectedDateLabel) return;
                const selectedDate = dateInput ? dateInput.value : '';
                if (selectedDate) {
                    const [year, month, day] = selectedDate.split('-');
                    selectedDateLabel.textContent = `${day}.${month}.${year} erfasst`;
                } else {
                    selectedDateLabel.textContent = '--.--.---- erfasst';
                }
            }

            if (startTimeInput)    startTimeInput.addEventListener('input',    updateCalculatedHours);
            if (endTimeInput)      endTimeInput.addEventListener('input',      updateCalculatedHours);
            if (breakMinutesInput) breakMinutesInput.addEventListener('input', updateCalculatedHours);
            if (dateInput)         dateInput.addEventListener('input',         updateSelectedDateLabel);

            const currentDateTime = getCurrentLocalDateTime();
            if (dateInput && !dateInput.value) dateInput.value = currentDateTime.date;
            if (dateInput) dateInput.max = currentDateTime.date;

            updateCalculatedHours();
            updateSelectedDateLabel();
        });
    </script>
@endsection

