@extends('layouts.base')

@section('title', 'zeiteingabe')
@section('container')
    <div class="h-screen overflow-hidden flex flex-col p-6 md:pt-26px md:px-40px md:pb-40px">

        <div class="flex items-center justify-between mb-24px shrink-0">
            <div>
                <h1 class="font-bricolage text-[27px] font-bold text-[#0a1f4d] tracking-[-0.02em] m-0 leading-none">
                    Zeiteingabe
                </h1>
                <div class="text-[13.5px] text-[#516391] mt-8px font-medium">{{$datum}}</div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 flex-1 overflow-hidden">

            <div class="bg-white border border-[#e4ebf7] rounded-[18px] p-6 md:p-28px shadow-[0_1px_3px_rgba(10,31,77,0.05)] flex flex-col overflow-hidden">
                <div class="mb-5 shrink-0">
                    <h3 id="formTitle" class="font-bricolage text-[21px] font-bold text-[#0a1f4d] tracking-[-0.02em] m-0 leading-none">
                        Neue Zeiterfassung
                    </h3>
                </div>

                <form id="timeForm" action="{{route("timeEntrycreate")}}" method="post" class="flex-1 flex flex-col overflow-hidden">
                    @csrf
                    <div class="flex-1 overflow-y-auto space-y-4 pr-1 pb-2">
                        {{-- Pas de value serveur : c'est le JS qui préremplit avec l'heure du navigateur --}}
                        <x-input type="date" label="Datum" name="datum" id="inpDate"
                                 min="{{ now()->startOfMonth()->format('Y-m-d') }}"
                                 max="{{ now()->format('Y-m-d') }}" required />
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <x-input type="time" label="Beginn" name="beginn" id="inpStart" required />
                            <x-input type="time" label="Ende" name="ende" id="inpEnd" value="" required />
                            <x-input type="number" label="Pause (Min.)" name="pause" id="inpPause" min="{{0}}" value="" placeholder="60" required />
                        </div>
                        <x-input type="text" label="Projekt / Tätigkeit" name="projekt" id="inpProj" placeholder="z. B. CRM-Implementierung" required />
                        <div>
                            <label class="block text-[13px] font-semibold mb-7px text-[#0a1f4d]">Notiz (optional)</label>
                            <textarea id="inpNote" name="notiz" rows="2" class="w-full bg-[#f1f6ff] border border-[#e4ebf7] rounded-[13px] p-3 text-[14.5px] outline-none focus:ring-4 focus:ring-[#e3edff]"></textarea>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 mt-4 border-t border-[#e4ebf7] pt-4 shrink-0">
                        <button type="button"
                                id="cancelBtn" onclick="cancelEdit()"
                                class="cancel-btn px-5 py-12px rounded-12px font-semibold text-[14px] text-[#516391] bg-white border border-[#e4ebf7] hover:bg-[#f1f6ff] transition-colors">
                            Abbrechen
                        </button>

                        <x-button title="Erfassen & speichern" type="submit" />
                    </div>
                </form>
            </div>

            <div class="flex flex-col gap-6 flex-1 overflow-hidden">

                <div class="bg-white border border-[#e4ebf7] rounded-[18px] p-6 shadow-[0_1px_3px_rgba(10,31,77,0.05)] shrink-0">
                    <div class="font-bricolage text-[16px] font-semibold mb-1">Erfasste Zeit</div>
                    <div class="text-[13px] text-[#516391] mb-5">Automatisch berechnet aus Ihren Angaben.</div>

                    <div class="bg-linear-to-br from-blue-600 to-[#11337f] text-white rounded-[14px] p-5 flex items-center justify-between">
                        <div>
                            <div class="text-[12.5px] text-[#bcd3ff] font-medium" id="dateDisplay"> erfasst</div>
                            <div class="font-bricolage text-[30px] font-bold" id="calcVal">00:00 Std.</div>
                        </div>
                        <svg viewBox="0 0 24 24" fill="none" stroke="#bcd3ff" stroke-width="2" class="w-10 h-10">
                            <circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>
                        </svg>
                    </div>
                </div>

                <div class="bg-white border border-[#e4ebf7] rounded-[18px] p-6 shadow-[0_1px_3px_rgba(10,31,77,0.05)] flex-1 flex flex-col overflow-hidden">

                    <div class="font-bricolage text-[16px] font-semibold mb-1 shrink-0">Letzte Einträge</div>
                    <div class="text-[13px] text-[#516391] mb-5 shrink-0">Ihre zuletzt erfassten Zeiten.</div>

                    <div class="flex-1 overflow-y-auto space-y-3 pr-1" id="recentList">

                        @forelse($eintraege as $eintrag)
                            @php
                                $carbon = \Carbon\Carbon::parse($eintrag->datum);

                                if ($carbon->isToday()) {
                                    $dateLabel = 'Heute';
                                } elseif ($carbon->isYesterday()) {
                                    $dateLabel = 'Gestern';
                                } else {
                                    $dateLabel = $carbon->locale('de')->translatedFormat('d. F Y');
                                }
                            @endphp

                            <div class="p-4 rounded-[14px] bg-[#f1f6ff] border border-[#e3edff] flex items-center justify-between gap-4 transition-all hover:border-blue-200">
                                <div class="min-w-0">
                                    <div class="font-semibold text-[#0a1f4d] text-[14.5px] truncate">
                                        {{ $eintrag->projekt }}
                                    </div>
                                    <div class="text-[12.5px] text-[#516391] mt-0.5">
                                        {{ $dateLabel }} • {{ $eintrag->beginn}} - {{ $eintrag->ende }} ({{ $eintrag->pause }} Min. Pause)
                                    </div>
                                </div>
                                <div class="text-right shrink-0">
                                    <span class="inline-flex items-center justify-center bg-[#e3edff] text-[#11337f] font-bold px-3 py-1 rounded-[10px] text-[13.5px]">
                                        {{ $eintrag->stunden }} Std.
                                    </span>
                                </div>
                            </div>

                        @empty
                            <div class="text-center py-8 text-[#516391] text-[14px]">
                                Keine Einträge für diesen Monat gefunden.
                            </div>
                        @endforelse

                    </div>

                    <div class="flex justify-between items-center mt-4 border-t border-[#e4ebf7] pt-4 shrink-0 text-[14px]">
                        <span class="text-[#516391] font-medium">Gesamtstunden diesen Monat:</span>
                        <span class="font-bold text-[#0a1f4d] text-[16px]">21.5 Std.</span>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Sélection par "name" : attribut toujours transmis par x-input
            const startEl = document.querySelector('[name="beginn"]');
            const endEl   = document.querySelector('[name="ende"]');
            const pauseEl = document.querySelector('[name="pause"]');
            const dateEl  = document.querySelector('[name="datum"]');

            const calcVal     = document.getElementById('calcVal');
            const dateDisplay = document.getElementById('dateDisplay');

            const pad = (n) => String(n).padStart(2, '0');

            // Date + heure locales DU NAVIGATEUR (automatique, suit le fuseau de l'utilisateur)
            const localNow = () => {
                const d = new Date();
                return {
                    date: `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`,
                    time: `${pad(d.getHours())}:${pad(d.getMinutes())}`
                };
            };

            // Durée Beginn -> Ende (moins la pause) au format HH:MM
            function calcHours() {
                if (!calcVal) return;
                const start = startEl ? startEl.value : '';
                const end   = endEl ? endEl.value : '';
                const pause = pauseEl ? (Number(pauseEl.value) || 0) : 0;

                if (start && end) {
                    const [sh, sm] = start.split(':').map(Number);
                    const [eh, em] = end.split(':').map(Number);
                    let mins = (eh * 60 + em) - (sh * 60 + sm) - pause;
                    if (mins < 0) mins = 0;

                    const h = Math.floor(mins / 60);
                    const m = mins % 60;
                    calcVal.textContent = pad(h) + ':' + pad(m) + ' Std.';  // ex : 08:00 Std.
                } else {
                    calcVal.textContent = '00:00 Std.';
                }
            }

            // Date du champ -> affichage DD.MM.YYYY
            function updateDateDisplay() {
                if (!dateDisplay) return;
                const dateVal = dateEl ? dateEl.value : '';
                if (dateVal) {
                    const parts = dateVal.split('-');
                    if (parts.length === 3) {
                        dateDisplay.textContent = parts[2] + '.' + parts[1] + '.' + parts[0] + ' erfasst';
                    }
                } else {
                    dateDisplay.textContent = '--.--.---- erfasst';
                }
            }

            // Écoute des changements
            if (startEl) startEl.addEventListener('input', calcHours);
            if (endEl)   endEl.addEventListener('input', calcHours);
            if (pauseEl) pauseEl.addEventListener('input', calcHours);
            if (dateEl)  dateEl.addEventListener('input', updateDateDisplay);

            // --- Préremplissage avec l'heure du navigateur ---
            // On ne remplit QUE si le champ est vide, pour ne pas écraser
            // un old() réaffiché après une erreur de validation.
            const now = localNow();
            if (dateEl  && !dateEl.value)  dateEl.value  = now.date;
            if (dateEl) dateEl.max = now.date; // borne "aujourd'hui" selon le navigateur

            // Initialisation
            calcHours();
            updateDateDisplay();
        });
    </script>
@endsection

