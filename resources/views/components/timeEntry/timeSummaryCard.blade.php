@props(['title' => 'Erfasste Zeit', 'subtitle' => 'Automatisch berechnet aus Ihren Angaben.', 'hours' => '00:00 Std.', 'dateLabel' => 'erfasst'])

<div class="order-1 lg:order-2 bg-white border border-[#e4ebf7] rounded-[18px] p-3 shadow-[0_1px_3px_rgba(10,31,77,0.05)]">
    <div class="font-bricolage text-[16px] font-semibold mb-1">{{ $title }}</div>
    <div class="text-[13px] text-[#516391] mb-5">{{ $subtitle }}</div>

    <div class="bg-linear-to-br from-blue-600 to-[#11337f] text-white rounded-[14px] p-5 flex items-center justify-between">
        <div>
            <div class="text-[12.5px] text-[#bcd3ff] font-medium" id="selectedDateLabel">{{ $dateLabel }}</div>
            <div class="font-bricolage text-[30px] font-bold" id="calculatedHours">{{ $hours }}</div>
        </div>
        <svg viewBox="0 0 24 24" fill="none" stroke="#bcd3ff" stroke-width="2" class="w-10 h-10 shrink-0">
            <circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>
        </svg>
    </div>
</div>
