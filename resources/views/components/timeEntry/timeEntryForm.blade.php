@props(['title' => 'Erfasste Zeit', 'workEntry' => null, 'dateLabel' => 'erfasst', 'action'=>'Erfassen und Speichern', 'redirected' =>''])
<div class="form-container-wrapper grid grid-cols-1 gap-6">
    <div class="bg-white border border-[#e4ebf7] rounded-[18px] p-6 md:p-7 shadow-[0_1px_3px_rgba(10,31,77,0.05)] flex flex-col">
        <div class="mb-5">
            <h3 id="formTitle" class="font-bricolage text-[21px] font-bold text-[#0a1f4d] tracking-[-0.02em] m-0 leading-none">
                {{$title}}
            </h3>
        </div>
        @if ($errors->any())
            <div class="mb-4 bg-red-50 border border-red-200 rounded-xl px-4 py-3">
                <div class="text-[13px] font-semibold text-red-700 mb-1">Bitte korrigieren Sie die folgenden Fehler:</div>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li class="text-[12.5px] text-red-600">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="timeEntryForm" action="{{ route('zeiteingabe.erstellen') }}" method="POST" class="flex flex-col gap-4">
            @csrf
            <div>
                <label class="block text-[13px] font-semibold mb-1.75 text-[#0a1f4d]">Datum</label>
                <x-input type="date" name="date" id="inputDate"
                         value="{{ $workEntry->date ?? old('date') }}"
                         min="{{ now()->startOfMonth()->format('Y-m-d') }}"
                         max="{{ now()->format('Y-m-d') }}"/>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-[13px] font-semibold mb-1.75 text-[#0a1f4d]">Beginn</label>
                    <x-input type="time" name="start_time" id="inputStartTime"
                             value="{{ $workEntry->start_time ?? old('start_time') }}"/>
                </div>
                <div>
                    <label class="block text-[13px] font-semibold mb-1.75 text-[#0a1f4d]">Ende</label>
                    <x-input type="time" name="end_time" id="inputEndTime"
                             value="{{ $workEntry->end_time ?? old('end_time') }}" />
                </div>
                <div>
                    <label class="block text-[13px] font-semibold mb-1.75 text-[#0a1f4d]">Pause (Min.)</label>
                    <x-input type="number" name="break_minutes" id="inputBreakMinutes"
                             value="{{ $workEntry->break_minutes ?? old('break_minutes') }}"
                             min="0" placeholder="60" />
                </div>
            </div>

            <div>
                <label class="block text-[13px] font-semibold mb-1.75 text-[#0a1f4d]">Arbeitsort</label>
                <select name="location" id="inputLocation"
                        class="w-full bg-[#f1f6ff] border rounded-[13px] p-3 text-[14.5px] outline-none focus:ring-4 focus:ring-[#e3edff] cursor-pointer {{ $errors->has('location') ? 'border-red-400 bg-red-50' : 'border-[#e4ebf7]' }}">
                    <option value="" disabled {{ $workEntry->location ?? old('location') ? '' : 'selected' }}>Ort wählen...</option>
                    <option value="Office" {{ $workEntry->location ?? old('location') === 'Office' ? 'selected' : '' }}>🏢 Büro</option>
                    <option value="Homeoffice" {{ $workEntry->location ?? old('location') === 'Homeoffice' ? 'selected' : '' }}>🏠 Homeoffice</option>
                    <option value="Remote" {{ $workEntry->location ?? old('location') === 'Remote' ? 'selected' : '' }}>🌍 Remote</option>
                </select>
            </div>

            <div>
                <label class="block text-[13px] font-semibold mb-1.75 text-[#0a1f4d]">Projekt / Tätigkeit</label>
                <x-input type="text" name="activity" id="inputActivity"
                         value="{{ $workEntry->activity ?? old('activity') }}"
                         placeholder="z. B. CRM-Implementierung" />
            </div>

            <div>
                <label class="block text-[13px] font-semibold mb-1.75 text-[#0a1f4d]">Notiz (optional)</label>
                <textarea id="inputNote" name="note" rows="3"
                          class="w-full bg-[#f1f6ff] border rounded-[13px] p-3 text-[14.5px] outline-none focus:ring-4 focus:ring-[#e3edff] {{ $errors->has('note') ? 'border-red-400 bg-red-50' : 'border-[#e4ebf7]' }}">{{ $workEntry->note ?? old('note') }}</textarea>
            </div>

            <div class="flex justify-end gap-3 border-t border-[#e4ebf7] pt-4">
                <button type="button" id="cancelButton" onclick="cancelEdit('{{$redirected}}')"
                        class="px-5 py-3 rounded-xl font-semibold text-[14px] text-[#516391] bg-white border border-[#e4ebf7] hover:bg-[#f1f6ff] transition-colors">Abbrechen
                </button>
                <x-button title="{{$action}}" type="submit" />
            </div>
        </form>
    </div>
</div>

<script>

    function cancelEdit(redirected) {
        if(redirected){
            window.location.href = redirected;
        }else{
            location.reload();
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const alert = document.getElementById('@yield('infoId')');
        if (alert) {
            setTimeout(() => {
                alert.style.transition = 'opacity 0.5s ease';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            }, 5000);
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
        const startTimeInput = document.querySelector('[name="start_time"]');

        const endTimeInput = document.querySelector('[name="end_time"]');

        const breakMinutesInput = document.querySelector('[name="break_minutes"]');

        const dateInput = document.querySelector('[name="date"]');

        const calculatedHoursDisplay = document.getElementById('calculatedHours');

        const selectedDateLabel = document.getElementById('selectedDateLabel');

        const padToTwoDigits = (n) => String(n).padStart(2, '0');

        function getCurrentLocalDateTime() {

            const now = new Date();

            return {

                date: `${now.getFullYear()}-${padToTwoDigits(now.getMonth() + 1)}-${padToTwoDigits(now.getDate())}`,

                time: `${padToTwoDigits(now.getHours())}:${padToTwoDigits(now.getMinutes())}`

            };

        }



        function updateCalculatedHours() {

            if (!calculatedHoursDisplay) return;

            const startValue = startTimeInput ? startTimeInput.value : '';

            const endValue = endTimeInput ? endTimeInput.value : '';

            const breakInMinutes = breakMinutesInput ? (Number(breakMinutesInput.value) || 0) : 0;



            if (startValue && endValue) {

                const [startHour, startMin] = startValue.split(':').map(Number);

                const [endHour, endMin ] = endValue.split(':').map(Number);



                let netMinutes = (endHour * 60 + endMin) - (startHour * 60 + startMin) - breakInMinutes;

                if (netMinutes < 0) netMinutes = 0;



                const hours = Math.floor(netMinutes / 60);

                const minutes = netMinutes % 60;

                calculatedHoursDisplay.textContent = padToTwoDigits(hours) + ':' + padToTwoDigits(minutes) + ' Std.';

            } else {

                calculatedHoursDisplay.textContent = '00:00 Std.';

            }

        }

        function updateSelectedDateLabel() {

            if (!selectedDateLabel) return;

            const selectedDate = dateInput ? dateInput.value : '';

            if (selectedDate) {

                const [year, month, day] = selectedDate.split('-');

                selectedDateLabel.textContent = `${day}.${month}.${year} erfasst`;

            } else {

                selectedDateLabel.textContent = '--.--.---- erfasst';

            }

        }


        if (startTimeInput) startTimeInput.addEventListener('input', updateCalculatedHours);

        if (endTimeInput) endTimeInput.addEventListener('input', updateCalculatedHours);

        if (breakMinutesInput) breakMinutesInput.addEventListener('input', updateCalculatedHours);

        if (dateInput) dateInput.addEventListener('input', updateSelectedDateLabel);

        const currentDateTime = getCurrentLocalDateTime();

        if (dateInput && !dateInput.value) dateInput.value = currentDateTime.date;

        if (dateInput) dateInput.max = currentDateTime.date;

        updateCalculatedHours();

        updateSelectedDateLabel();

    });

</script>


