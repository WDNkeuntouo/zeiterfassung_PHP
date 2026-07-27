@php use Carbon\Carbon; @endphp
@extends('layouts.base')

@section('title', 'Zeiteingabe')
@section('container')
    <div class="min-h-screen flex flex-col p-6 md:pt-6.5 md:px-10 md:pb-10">

        <div class="flex items-center justify-between mb-6 shrink-0">
            <div>
                <h1 class="font-bricolage text-[27px] font-bold text-[#0a1f4d] tracking-[-0.02em] m-0 leading-none">
                    Zeiteingabe
                </h1>
                <div class="text-[13.5px] text-[#516391] mt-2 font-medium">{{ $date->locale('de')->translatedFormat('l, d. F Y') }}</div>
            </div>
        </div>

        @if(session('success'))
            <div id='success' class="bg-[#ecfdf5] border border-[#d1fae5] rounded-[14px] p-4 flex gap-3 mb-6 animate-[fade_0.3s_ease_both]">
                <div class="w-8.5 h-8.5 rounded-[10px] bg-[#d1fae5] flex items-center justify-center flex-none text-[#059669]">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="w-4.5 h-4.5">
                        <path d="M20 6L9 17l-5-5"/>
                    </svg>
                </div>
                <p class="text-[13px] leading-[1.55] text-[#065f46] m-0 font-medium">
                    {{ session('success') }}
                </p>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-2 lg:grid-rows-[auto_1fr] gap-6">
            <div class="order-2 lg:order-1 lg:row-span-2">
                <x-timeEntry.timeEntryForm
                    title="Neue Zeiterfassung"></x-timeEntry.timeEntryForm>
            </div>
            <x-timeEntry.timeSummaryCard
                title="Arbeitszeit"
                :hours="$totalHours"
                dateLabel="heute erfasst"/>
            <x-timeEntry.recentEntriesCard
                :entries="$entries"
                :totalHours="$totalHours"
                :timeEntryHelper="$timeEntryHelper"
                :date="$date"
            />
        </div>
    </div>
    <script>
       async function deleteEntry(year, month, date) {
           const dateOnly = date.split(' ')[0];
           const url = `/api/zeiteingabe/${year}/${month}/${dateOnly}`;

           Swal.fire({
               title: 'Sind Sie sicher?',
               text: "Dieser Eintrag wird dauerhaft gelöscht!",
               icon: 'warning',
               showCancelButton: true,
               reverseButtons: true,
               confirmButtonColor: '#3085d6',
               cancelButtonColor: '#d33',
               cancelButtonText: 'Abbrechen',
               confirmButtonText: 'Bestätigen'
           }).then((result) => {
               if (result.isConfirmed) {
                   fetch(url, {
                       method: 'DELETE',
                       headers: {
                           'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                           'Content-Type': 'application/json'
                       }
                   }).then(response => {
                       if (response.ok) {
                           Swal.fire(
                               'Gelöscht!',
                               'Die Zeiteingabe wurde erfolgreich gelöscht.',
                               'success'
                           ).then(() => {
                               location.reload();
                           });
                       } else {
                           Swal.fire('Fehler', 'Etwas ist schiefgelaufen.', 'error');
                       }
                   });
               }
           });
        }

        document.addEventListener('DOMContentLoaded', function() {
            const alert = document.getElementById('success');
            if (alert) {
                setTimeout(() => {
                    alert.style.transition = 'opacity 0.5s ease';
                    alert.style.opacity = '0';
                    setTimeout(() => alert.remove(), 500);
                }, 5000);
            }
        });
    </script>
@endsection
