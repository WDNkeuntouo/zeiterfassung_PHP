@props(['title', 'type' => 'submit', 'wide' => false])

<button type="{{ $type }}"
        class="rounded-[13px] text-white font-semibold text-[15px] bg-gradient-to-br from-blue-500 to-[#11337f] shadow-[0_10px_22px_rgba(26,86,219,0.30)] transition-all duration-200 hover:-translate-y-0.5 hover:shadow-[0_16px_30px_rgba(26,86,219,0.38)] active:translate-y-0 mt-1.5
    {{ $wide ? 'block w-full text-center py-[14px]' : 'inline-block px-6 py-[11px]' }}">
    {{ $title }}
</button>
