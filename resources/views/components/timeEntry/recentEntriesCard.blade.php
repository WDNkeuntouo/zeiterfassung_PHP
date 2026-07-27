@php
    use Carbon\Carbon;
    $entries = $entries ?? collect();
    $totalHours = $totalHours ?? 0;
@endphp

<div class='order-3 bg-white border border-[#e4ebf7] rounded-[18px] p-6 shadow-[0_1px_3px_rgba(10,31,77,0.05)] flex flex-col'>
    <div class="font-bricolage text-[16px] font-semibold mb-1">Letzte Einträge</div>
    <div class="text-[13px] text-[#516391] mb-5">Ihre zuletzt erfassten Zeiten.</div>

    <div class="space-y-3 max-h-95 overflow-y-auto pr-1" id="recentEntriesList">
        @forelse($entries as $entry)
            @php
                $entryDate = Carbon::parse($entry->date);
                $dateLabel = $entryDate->isToday() ? 'Heute' : ($entryDate->isYesterday() ? 'Gestern' : $entryDate->locale('de')->translatedFormat('d. F Y'));
            @endphp

            <div class="p-4 rounded-[14px] bg-[#f1f6ff] border border-[#e3edff] flex items-center justify-between gap-4 hover:border-blue-200 transition-all">
                <div class="min-w-0">
                    <div class="font-semibold text-[#0a1f4d] text-[14.5px] truncate">
                        {{ $entry->activity ?? 'Keine Angabe' }}
                    </div>
                    <div class="text-[12.5px] text-[#516391] mt-0.5">
                        {{ $dateLabel }} • {{ $entry->start_time }} - {{ $entry->end_time }} ({{ $entry->break_minutes }} min Pause)
                    </div>
                </div>

                <div class="text-right shrink-0 flex items-center gap-3">
                    <span class="bg-[#e3edff] text-[#11337f] font-bold px-3 py-1 rounded-[10px] text-[13.5px]">
                        {{ $timeEntryHelper->minutesToClock($entry->work_hours) }} Std.
                    </span>

                    <span class="flex gap-2">
                        <button onclick="window.location.href='{{route('zeiteingabe.geben', [$date->year, $date->locale('de')->monthName, $entryDate->format('Y-m-d')])}}'" class="text-[#516391] hover:text-blue-600 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                        </button>
                        <button onclick="deleteEntry('{{$date->year}}', '{{$date->locale('de')->monthName}}', '{{$entryDate}}')" class="text-[#516391] hover:text-red-600 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M3 6h18M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                        </button>
                    </span>
                </div>
            </div>
        @empty
            <div class="text-center py-8 text-[#516391] text-[14px]">Keine Einträge für diesen Monat gefunden.</div>
        @endforelse
    </div>

    <div class="flex justify-between items-center mt-4 border-t border-[#e4ebf7] pt-4 text-[14px]">
        <span class="text-[#516391] font-medium">Gesamtstunden diesen Monat:</span>
        <span class="font-bold text-[#0a1f4d] text-[16px]">{{ $timeEntryHelper->minutesToClock($totalHours) }} Std.</span>
    </div>
</div>
