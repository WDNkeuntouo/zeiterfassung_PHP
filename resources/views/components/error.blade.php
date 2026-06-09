@props([
    'message' => null,
])
<p class="mt-1.5 text-[12px] text-red-500 flex items-center gap-1">
{{--    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-3.5 h-3.5 shrink-0"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>--}}
    {{ $message }}
</p>
