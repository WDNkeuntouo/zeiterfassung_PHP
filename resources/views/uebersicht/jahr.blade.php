@extends('layouts.base')

@section('title', 'übersicht')
@section('container')
    <div class="min-h-screen flex flex-col p-6 md:pt-6.5 md:px-10 md:pb-10">

        {{-- Topbar --}}
        <div class="mb-6 shrink-0">
            <h1 class="font-bricolage text-[27px] font-bold text-[#0a1f4d] tracking-[-0.02em] m-0 leading-none">
                Übersicht
            </h1>
            <div class="text-[13.5px] text-[#516391] mt-2 font-medium">
                Wählen Sie zuerst ein Jahr und dann einen Monat, um Ihre Stunden zu sehen
            </div>
        </div>

        {{-- Year / Month selectors --}}
        <div class="bg-white border border-[#e4ebf7] rounded-[18px] py-6.5 px-7 shadow-[0_1px_3px_rgba(10,31,77,0.05)] mb-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4.5 mb-6">
                <div>
                    <label class="block text-[13px] font-semibold text-[#0a1f4d] mb-1.75">Jahr</label>
                    <select id="yearSelect" onchange="handleYearChange()" class="w-full bg-[#f1f6ff] border border-[#e4ebf7] rounded-[13px] p-3 text-[14.5px] outline-none focus:ring-4 focus:ring-[#e3edff] cursor-pointer">
                        <option value="">Jahr wählen...</option>
                        @foreach ($jahresDaten as $jahr)
                            <option value="{{ $jahr['name'] }}">{{ $jahr['name'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[13px] font-semibold text-[#0a1f4d] mb-1.75">Monat</label>
                    <select id="monthSelect" onchange="handleMonthChange()" class="w-full bg-[#f1f6ff] border border-[#e4ebf7] rounded-[13px] p-3 text-[14.5px] outline-none focus:ring-4 focus:ring-[#e3edff] disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer" disabled>
                        <option value="">Erst Jahr wählen...</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- Empty state --}}
        <div id="emptyState" class="bg-white border border-[#e4ebf7] rounded-[18px] shadow-[0_1px_3px_rgba(10,31,77,0.05)] text-center py-13.5 px-7 flex flex-col items-center gap-1.5">
            <div class="w-16 h-16 rounded-[18px] bg-[#f1f6ff] text-[#3b82f6] flex items-center justify-center mb-2.5">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="w-7.5 h-7.5">
                    <rect x="3" y="4" width="18" height="18" rx="2"/>
                    <path d="M3 10h18M8 2v4M16 2v4"/>
                </svg>
            </div>
            <div class="font-bricolage font-semibold text-[17px] text-[#0a1f4d]">Noch keine Auswahl getroffen</div>
            <div class="text-[13.5px] text-[#516391] max-w-90 leading-[1.55]">
                Wählen Sie oben ein Jahr und anschließend einen Monat aus, um die erfassten Stunden anzuzeigen.
            </div>
        </div>

        {{-- Year + Month summary cards --}}
        <div class="flex flex-col lg:flex-row gap-6">

            {{-- Annual hours card --}}
            <div id="yearSummaryCard" hidden class="flex-1">
                <div class="h-full rounded-[18px] py-6 px-6.5 bg-linear-to-br from-[#1a56db] to-[#0a1f4d] text-white shadow-lg flex flex-col justify-between">
                    <div class="flex items-baseline gap-2 text-[12.5px] font-semibold text-[#bcd3ff] uppercase tracking-[0.04em]">
                        <span>Stunden im Jahr</span>
                        <span id="selectedYearLabel"></span>
                    </div>
                    <div class="font-bricolage text-[38px] font-bold mt-2">
                        <span id="annualHoursTotal">0</span>
                        <span class="text-[15px] text-[#bcd3ff] ml-1">Std.</span>
                    </div>
                    <div class="text-[12.5px] text-[#cfe0ff] mt-1.5">über <span id="monthCount">0</span> Monaten erfasst</div>
                </div>
            </div>

            {{-- Monthly hours card --}}
            <div id="monthSummaryCard" hidden class="flex-1">
                <div class="h-full rounded-[18px] py-6 px-6.5 bg-linear-to-br from-[#1a56db] to-[#0a1f4d] text-white shadow-lg flex flex-col justify-between">
                    <div class="flex items-baseline gap-2 text-[12.5px] font-semibold text-[#bcd3ff] uppercase tracking-[0.04em]">
                        <span>Erfasste Stunden im</span>
                        <span id="selectedMonthLabel">—</span>
                    </div>
                    <div class="font-bricolage text-[38px] font-bold mt-2">
                        <span id="monthlyHoursTotal">0</span>
                        <span class="text-[15px] text-[#bcd3ff] ml-1">Std.</span>
                    </div>
                    <div class="text-[12.5px] text-[#cfe0ff] mt-1.5">in <span id="workDayCount">0</span> Tagen erfasst</div>
                </div>
            </div>
        </div>

        {{-- API error banner --}}
        <div id="apiErrorBanner" hidden class="bg-red-50 text-red-800 border border-red-200 rounded-[12px] px-5 py-3 text-[13px] mt-6"></div>

        {{-- Work entries table --}}
        <div id="workEntriesTable" hidden class="mt-6">
            <div class="bg-white border border-[#e4ebf7] rounded-[18px] overflow-hidden shadow-[0_1px_3px_rgba(10,31,77,0.05)]">
                <div class="overflow-x-auto">
                    <table class="w-full text-[13px] border-collapse" style="table-layout:fixed">
                        <thead>
                        <tr class="bg-[#f7faff] border-b border-[#e4ebf7]">
                            <th class="text-left px-4 py-3 text-[11px] font-semibold text-[#516391] uppercase tracking-wider w-[100px]">Datum</th>
                            <th class="text-left px-4 py-3 text-[11px] font-semibold text-[#516391] uppercase tracking-wider w-[75px]">Beginn</th>
                            <th class="text-left px-4 py-3 text-[11px] font-semibold text-[#516391] uppercase tracking-wider w-[75px]">Ende</th>
                            <th class="text-left px-4 py-3 text-[11px] font-semibold text-[#516391] uppercase tracking-wider w-[75px]">Pause</th>
                            <th class="text-left px-4 py-3 text-[11px] font-semibold text-[#516391] uppercase tracking-wider w-[120px]">Ort</th>
                            <th class="text-left px-4 py-3 text-[11px] font-semibold text-[#516391] uppercase tracking-wider w-[95px]">Arbeit Std.</th>
                            <th class="text-left px-4 py-3 text-[11px] font-semibold text-[#516391] uppercase tracking-wider w-[140px]">Tätigkeit</th>
                            <th class="text-left px-4 py-3 text-[11px] font-semibold text-[#516391] uppercase tracking-wider">Notiz</th>
                        </tr>
                        </thead>
                        <tbody id="tableBody">
                        <tr>
                            <td colspan="8" class="text-center py-12 text-[#8fa3c8] text-[13px]">
                                Wählen Sie ein Jahr und einen Monat aus
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Dataset passed from the controller
        const yearDataset = @json($jahresDaten);

        // DOM references — selectors
        const yearSelect  = document.getElementById('yearSelect');
        const monthSelect = document.getElementById('monthSelect');

        // DOM references — state panels
        const emptyState       = document.getElementById('emptyState');
        const yearSummaryCard  = document.getElementById('yearSummaryCard');
        const monthSummaryCard = document.getElementById('monthSummaryCard');
        const workEntriesTable = document.getElementById('workEntriesTable');
        const apiErrorBanner   = document.getElementById('apiErrorBanner');

        // DOM references — dynamic text targets
        const selectedYearLabel  = document.getElementById('selectedYearLabel');
        const annualHoursTotal   = document.getElementById('annualHoursTotal');
        const monthCount         = document.getElementById('monthCount');
        const selectedMonthLabel = document.getElementById('selectedMonthLabel');
        const monthlyHoursTotal  = document.getElementById('monthlyHoursTotal');
        const workDayCount       = document.getElementById('workDayCount');
        const tableBody          = document.getElementById('tableBody');

        // Triggered when the user picks a year
        function handleYearChange() {
            monthSelect.innerHTML = '<option value="">Monat wählen...</option>';
            monthSummaryCard.hidden = true;
            workEntriesTable.hidden = true;
            apiErrorBanner.hidden   = true;
            emptyState.hidden       = false;

            if (yearSelect.value !== '') {
                monthSelect.disabled   = false;
                yearSummaryCard.hidden = false;
                emptyState.hidden      = true;

                const selectedYear = yearDataset.find(y => String(y.name) === yearSelect.value);
                annualHoursTotal.innerText  = selectedYear['jahr_stunden'];
                selectedYearLabel.innerText = selectedYear['name'];
                monthCount.innerText        = selectedYear['monat'].length;

                if (selectedYear?.monat) {
                    selectedYear.monat.forEach(m => monthSelect.add(new Option(m.name, m.name)));
                }
            } else {
                monthSelect.disabled   = true;
                yearSummaryCard.hidden = true;
                emptyState.hidden      = false;
            }
        }

        // Triggered when the user picks a month
        function handleMonthChange() {
            monthSummaryCard.hidden = true;
            workEntriesTable.hidden = true;
            apiErrorBanner.hidden   = true;

            if (monthSelect.value !== '') {
                monthSummaryCard.hidden  = false;
                selectedMonthLabel.innerText = monthSelect.value;

                const selectedYear = yearDataset.find(y => String(y.name) === yearSelect.value);
                if (selectedYear) {
                    const selectedMonth = selectedYear.monat.find(m => m.name === monthSelect.value);
                    if (selectedMonth) monthlyHoursTotal.innerText = selectedMonth.monat_stunden ?? '—';
                }

                workEntriesTable.hidden = false;
                fetchWorkEntries(yearSelect.value, monthSelect.value);
            }
        }

        // Render skeleton rows while the API call is in flight
        function showTableSkeleton() {
            let skeletonRows = '';
            for (let i = 0; i < 5; i++) {
                skeletonRows += '<tr class="border-b border-[#f0f4fb]">';
                [80, 45, 45, 45, 90, 60, 100, 120].forEach(width => {
                    skeletonRows += `<td class="px-4 py-3">
                    <div class="h-3 rounded bg-[#eef2fb] animate-pulse" style="width:${width}px"></div>
                </td>`;
                });
                skeletonRows += '</tr>';
            }
            tableBody.innerHTML = skeletonRows;
        }

        // Fetch work entries from the API for the selected year and month
        async function fetchWorkEntries(year, month) {
            showTableSkeleton();
            apiErrorBanner.hidden = true;

            try {
                const response = await fetch(`/api/arbeitszeiten/${encodeURIComponent(year)}/${encodeURIComponent(month)}`);
                if (!response.ok) throw new Error(`Bitte versuchen Sie es später noch einmal.`);
                const json = await response.json();
                renderWorkEntries(json.data ?? json);
            } catch (error) {
                apiErrorBanner.hidden       = false;
                apiErrorBanner.textContent  = 'Fehler beim Laden: ' + error.message;
                tableBody.innerHTML = `<tr><td colspan="8" class="text-center py-10 text-[#8fa3c8]">Daten konnten nicht geladen werden.</td></tr>`;
            }
        }

        // Render the fetched work entries into the table
        function renderWorkEntries(entries) {
            workDayCount.innerText = entries.length;

            if (!entries || entries.length === 0) {
                tableBody.innerHTML = `<tr><td colspan="8" class="text-center py-12 text-[#8fa3c8] text-[13px]">Keine Einträge für diesen Monat</td></tr>`;
                return;
            }

            const emptyCell = `<span class="text-[#b0bcda] italic">Keine Angabe</span>`;

            tableBody.innerHTML = entries.map(entry => {
                const formattedDate = entry.datum
                    ? new Date(entry.datum).toLocaleDateString('de-DE', { day: '2-digit', month: '2-digit', year: 'numeric' })
                    : '—';

                return `
            <tr class="border-b border-[#f0f4fb] hover:bg-[#f7faff] transition-colors">
                <td class="px-4 py-3 font-medium text-[#0a1f4d] whitespace-nowrap">${formattedDate}</td>
                <td class="px-4 py-3 text-[#0a1f4d] tabular-nums">${entry.beginn || '—'}</td>
                <td class="px-4 py-3 text-[#0a1f4d] tabular-nums">${entry.ende || '—'}</td>
                <td class="px-4 py-3 text-[#516391] tabular-nums">${entry.pause || '—'}</td>
                <td class="px-4 py-3">
                    <span class="inline-flex items-center gap-1.5 bg-[#e8f0fe] text-[#1a56db] text-[12px] font-medium rounded-[7px] px-2.5 py-1">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-3 h-3"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/><circle cx="12" cy="9" r="2.5"/></svg>
                        ${entry.ort || '—'}
                    </span>
                </td>
                <td class="px-4 py-3">
                    <span class="inline-flex items-center gap-1.5 bg-[#eaf3de] text-[#3b6d11] text-[12px] font-medium rounded-[7px] px-2.5 py-1">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-3 h-3"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                        ${entry.arbeit_stunden || '0:00'}
                    </span>
                </td>
                <td class="px-4 py-3 text-[#2d3f6b]">${entry.taetigkeit || emptyCell}</td>
                <td class="px-4 py-3 text-[#516391] text-[12.5px]">${entry.notiz || emptyCell}</td>
            </tr>`;
            }).join('');
        }
    </script>
@endsection
