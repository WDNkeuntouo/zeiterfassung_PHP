@php
    // --- Styles de navigation (identiques au fichier d'origine) ---
    $navBase     = 'flex items-center gap-[13px] py-[12px] px-[14px] rounded-[12px] w-full text-left text-[14.5px] transition-all duration-[0.16s]';
    $navActive   = 'bg-white/[0.14] text-white font-semibold shadow-[inset_3px_0_0_#fff]';
    $navInactive = 'text-[#c4d4f7] font-medium hover:bg-white/[0.08] hover:text-white';
@endphp

<aside class="fixed top-0 left-0 z-40 hidden md:flex flex-col w-[248px] h-screen overflow-hidden text-white py-[26px] px-[18px] border-r border-[#0a1f4d]
              bg-linear-to-b from-[#11337f] to-[#0a1f4d]">

    {{-- Logo / marque --}}
    <div class="flex items-center gap-[12px] mb-[36px]">
        <div class="w-[42px] h-[42px] rounded-[12px] bg-linear-to-br from-blue-500 to-[#11337f] flex items-center justify-center text-white shadow-[0_8px_18px_rgba(26,86,219,.35)] shrink-0">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" class="w-[22px] h-[22px]"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
        </div>
        <div>
            <div class="font-bricolage font-bold text-[19px] leading-tight text-white">Zeiterfassung</div>
            <div class="text-[12px] text-[#9fb8f0] font-medium">Mitarbeiterportal</div>
        </div>
    </div>

    {{-- Navigation --}}
    <nav class="flex flex-col gap-1 flex-1">

        <a href="{{ route('timeEntryshow') }}"
           class="{{ $navBase }} {{ request()->routeIs('timeEntry*') ? $navActive : $navInactive }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-[19px] h-[19px]"><path d="M12 5v14M5 12h14"/></svg>
            Zeiteingabe
        </a>

        <a href="{{ route('year.show') }}"
           class="{{ $navBase }} {{ request()->routeIs('year.show') ? $navActive : $navInactive }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-[19px] h-[19px]"><path d="M3 3v18h18"/><rect x="7" y="10" width="3" height="7"/><rect x="13" y="6" width="3" height="11"/></svg>
            Übersicht
        </a>

        {{--        <a href="{{ route('profil.index') }}"--}}
        {{--           class="{{ $navBase }} {{ request()->routeIs('profil.*') ? $navActive : $navInactive }}">--}}
        {{--            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-[19px] h-[19px]"><circle cx="12" cy="8" r="4"/><path d="M4 21v-1a6 6 0 0 1 12 0v1"/></svg>--}}
        {{--            Profil--}}
        {{--        </a>--}}

    </nav>

    {{-- Pied : utilisateur + déconnexion --}}
    <div class="border-t border-white/[0.12] pt-[16px] mt-[10px]">

        <div class="flex items-center gap-[11px] py-[6px] px-[4px]">
            <div class="w-[38px] h-[38px] rounded-full bg-linear-to-br from-white to-[#cfe0ff] text-[#11337f] font-bold flex items-center justify-center text-[15px] shrink-0">
                {{ substr(Auth::user()->name ?? 'Lisa', 0, 1) }}{{ substr(Auth::user()->last_name ?? 'Muster', 0, 1) }}
            </div>
            <div>
                <div class="text-[13.5px] font-semibold text-white leading-tight">
                    {{ Auth::user()->name ?? 'Lisa' }} {{ Auth::user()->last_name ?? 'Muster' }}
                </div>
                <div class="text-[11.5px] text-[#9fb8f0]">
                    {{ Auth::user()->role ?? 'Mitarbeiterin' }}
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="mt-[12px] flex items-center gap-[9px] text-[#9fb8f0] text-[13px] py-[8px] px-[4px] hover:text-white transition-colors w-full text-left outline-none">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-[17px] h-[17px]"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>
                Abmelden
            </button>
        </form>

    </div>
</aside>
