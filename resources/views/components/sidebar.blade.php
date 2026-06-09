@php
    // --- Styles de navigation (identiques au fichier d'origine) ---
    $navBase     = 'flex items-center gap-[13px] py-[12px] px-[14px] rounded-[12px] w-full text-left text-[14.5px] transition-all duration-[0.16s]';
    $navActive   = 'bg-white/[0.14] text-white font-semibold shadow-[inset_3px_0_0_#fff]';
    $navInactive = 'text-[#c4d4f7] font-medium hover:bg-white/[0.08] hover:text-white';
@endphp

<aside class="fixed top-0 left-0 z-40 hidden md:flex flex-col w-62 h-screen overflow-hidden text-white py-6.5 px-4.5 border-r border-[#0a1f4d]
              bg-linear-to-b from-[#11337f] to-[#0a1f4d]">

    {{-- Logo / marque --}}
    <div class="flex items-center gap-3 mb-9">
        <div class="w-10.5 h-10.5 rounded-xl bg-linear-to-br from-blue-500 to-[#11337f] flex items-center justify-center text-white shadow-[0_8px_18px_rgba(26,86,219,.35)] shrink-0">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" class="w-5.5 h-5.5"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
        </div>
        <div>
            <div class="font-bricolage font-bold text-[19px] leading-tight text-white">Zeiterfassung</div>
            <div class="text-[12px] text-[#9fb8f0] font-medium">Mitarbeiterportal</div>
        </div>
    </div>

    {{-- Navigation --}}
    <nav class="flex flex-col gap-1 flex-1">

        <a href="{{ route('zeiteingabe.einzeigen') }}"
           class="{{ $navBase }} {{ request()->routeIs('zeiteingabe*') ? $navActive : $navInactive }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4.75 h-4.75"><path d="M12 5v14M5 12h14"/></svg>
            Zeiteingabe
        </a>

        <a href="{{ route('uebersicht.anzeigen') }}"
           class="{{ $navBase }} {{ request()->routeIs('uebersicht*') ? $navActive : $navInactive }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4.75 h-4.75"><path d="M3 3v18h18"/><rect x="7" y="10" width="3" height="7"/><rect x="13" y="6" width="3" height="11"/></svg>
            Übersicht
        </a>

        {{--        <a href="{{ route('profil.index') }}"--}}
        {{--           class="{{ $navBase }} {{ request()->routeIs('profil.*') ? $navActive : $navInactive }}">--}}
        {{--            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4.75 h-4.75"><circle cx="12" cy="8" r="4"/><path d="M4 21v-1a6 6 0 0 1 12 0v1"/></svg>--}}
        {{--            Profil--}}
        {{--        </a>--}}

    </nav>

    {{-- Pied : utilisateur + déconnexion --}}
    <div class="border-t border-white/12 pt-4 mt-2.5">

        <div class="flex items-center gap-2.75 py-1.5 px-1">
            <div class="w-9.5 h-9.5 rounded-full bg-linear-to-br from-white to-[#cfe0ff] text-[#11337f] font-bold flex items-center justify-center text-[15px] shrink-0">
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
            <button type="submit" class="mt-3 flex items-center gap-2.25 text-[#9fb8f0] text-[13px] py-2 px-1 hover:text-white transition-colors w-full text-left outline-none">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4.25 h-4.25"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>
                Abmelden
            </button>
        </form>

    </div>
</aside>
