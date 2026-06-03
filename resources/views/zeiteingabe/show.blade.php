@extends('layouts.base')

@section('title', 'start')
@section('container')
    <div class="h-screen overflow-hidden flex flex-col p-6 md:pt-[26px] md:px-[40px] md:pb-[40px]">

        <div class="flex items-center justify-between mb-[24px] shrink-0">
            <div>
                <h1 class="font-bricolage text-[27px] font-bold text-[#0a1f4d] tracking-[-0.02em] m-0 leading-none">
                    Zeiteingabe
                </h1>
                <div class="text-[13.5px] text-[#516391] mt-[8px] font-medium">
                    {{ $datum }}
                </div>
            </div>
        </div>

        <div class="bg-white border border-[#e4ebf7] rounded-[18px] p-6 md:p-[28px] shadow-[0_1px_3px_rgba(10,31,77,0.05)] max-w-3xl flex-1 flex flex-col overflow-hidden">

            <div class="mb-5 shrink-0">
                <h3 class="font-bricolage text-[21px] font-bold text-[#0a1f4d] tracking-[-0.02em] m-0 leading-none">
                    Neue Zeiterfassung
                </h3>
                <div class="text-[13.5px] text-[#516391] mt-[8px] font-medium">
                    Tragen Sie Ihre Arbeitszeit für den ausgewählten Tag ein.
                </div>
            </div>

            <form id="timeForm" action="#" method="POST" class="flex-1 flex flex-col overflow-hidden">
                @csrf

                <div class="flex-1 overflow-y-auto space-y-4 pr-1 pb-2">
                    <x-input
                        type="date"
                        label="Datum"
                        name="datum"
                        value="{{ old('datum', now()->format('Y-m-d')) }}"
                        required>
                    </x-input>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <x-input
                            type="time"
                            label="Beginn"
                            name="beginn"
                            value="{{ old('beginn', '08:00') }}"
                            required>
                        </x-input>

                        <x-input
                            type="time"
                            label="Ende"
                            name="ende"
                            value="{{ old('ende', '17:00') }}"
                            required>
                        </x-input>

                        <x-input
                            type="number"
                            label="Pause (Min.)"
                            name="pause"
                            value="{{ old('pause', '60') }}"
                            placeholder="0"
                            required>
                        </x-input>
                    </div>

                    <x-input
                        type="text"
                        label="Projekt / Tätigkeit"
                        name="projekt"
                        value="{{ old('projekt') }}"
                        placeholder="z. B. CRM-Implementierung"
                        required>
                    </x-input>

                    <div class="mb-2">
                        <label for="notiz" class="block text-[13px] font-semibold mb-[7px] @error('notiz') text-red-600 @else text-[#0a1f4d] @enderror">
                            Notiz (optional)
                        </label>
                        <div class="relative flex items-center border-[1.5px] rounded-[13px] transition-all duration-[0.18s]
                    @error('notiz') border-red-500 bg-[#fef2f2] @else bg-[#f1f6ff] border-[#e4ebf7] focus-within:border-blue-400 focus-within:bg-white focus-within:ring-4 focus-within:ring-[#e3edff] @enderror">
                        <textarea
                            id="notiz"
                            name="notiz"
                            rows="2"
                            placeholder="Kurze Beschreibung der Tätigkeit…"
                            class="flex-1 bg-transparent border-none outline-none py-[11px] px-[14px] text-[14.5px] w-full resize-none min-h-[60px] @error('notiz') text-red-600 placeholder-red-300 @else text-[#0a1f4d] placeholder-[#9fb0d4] @enderror"
                        >{{ old('notiz') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-3 mt-4 border-t border-[#e4ebf7] pt-4 shrink-0">
                    <button type="button" onclick="clearAllFields()" class="px-5 py-[12px] rounded-[12px] font-semibold text-[14px] text-[#516391] bg-white border border-[#e4ebf7] transition duration-150 hover:bg-[#f1f6ff] hover:text-[#11337f]">
                        Abbrechen
                    </button>
                    <x-buton title="Erfassen & speichern"/>
                </div>
            </form>
        </div>

    </div>
@endsection


    <script>
        function clearAllFields() {
            // Remplace par '' pour vider complètement, ou une valeur par défaut si nécessaire
            document.getElementById('datum').value = '';
            document.getElementById('beginn').value = '';
            document.getElementById('ende').value = '';
            document.getElementById('pause').value = '';
            document.getElementById('projekt').value = '';
            document.getElementById('notiz').value = '';
        }
    </script>
