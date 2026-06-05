@extends("layouts.auth")

{{--@section("title")--}}
{{--    Login--}}
{{--@endsection--}}

{{--@section("container")--}}
{{--    <div class="bg-white shadow-lg max-w-md w-full p-8 rounded-lg">--}}
{{--    <h1 class="text-2xl font-bold text-gray-800 mb-6 text-center">Passwort Zurücksetzen</h1>--}}

{{--    <div class="bg-blue-50 border-l-4 border-blue-500 text-blue-700 p-4 mb-6 rounded text-sm text-justify">--}}
{{--        <p>--}}
{{--            <strong>Hinweis:</strong> Bitte geben Sie Ihre E-Mail-Adresse ein. Ihre Anfrage wird an den Administrator gesendet. Dieser wird Ihr Passwort manuell zurücksetzen und Ihnen die neuen Zugangsdaten mitteilen.--}}
{{--        </p>--}}
{{--    </div>--}}

{{--    <form action="{{ route('auth.onPassword.reset') }}" method="POST">--}}
{{--        @csrf--}}

{{--        @if($errors->has('formError'))--}}
{{--            <div id="formError" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6 text-sm text-center transition-opacity duration-500">--}}
{{--                {{ $errors->first() }}--}}
{{--            </div>--}}
{{--        @endif--}}
{{--        <x-input--}}
{{--            type="email"--}}
{{--            label="Email"--}}
{{--            name="email"--}}
{{--            valeur="{{old('email')}}"--}}
{{--            placeholder="beispiel@kbit.business"--}}
{{--            required--}}
{{--        />--}}

{{--        <button type="submit" class="bg-blue-500 text-white font-bold px-4 py-2 rounded hover:bg-blue-600 w-full transition duration-200">--}}
{{--            Anfrage senden--}}
{{--        </button>--}}

{{--        <div class="mt-4 text-center">--}}
{{--            <a href="{{ route('auth.login') }}" class="text-sm font-medium text-gray-500 hover:text-gray-700 hover:underline transition duration-200">--}}
{{--                Zurück zum Login--}}
{{--            </a>--}}
{{--        </div>--}}
{{--    </form>--}}
{{--    </div>--}}


{{--    <script>--}}
{{--        // 2. Logique pour le formError global (Disparaît après 5 secondes)--}}
{{--        const formError = document.getElementById('formError');--}}
{{--        if (formError) {--}}
{{--            setTimeout(function() {--}}
{{--                formError.style.opacity = '0';--}}
{{--                setTimeout(function() {--}}
{{--                    if (formError.parentNode) formError.remove();--}}
{{--                }, 500); // Temps de l'animation CSS--}}
{{--            }, 5000); // 5000 ms = 5 secondes--}}
{{--        }--}}
{{--    </script>--}}
{{--@endsection--}}

@section('title', 'Auth/passwort vergessen')
@section('appName', 'Zeiterfassung')
@section('appSubtitle','Mitarbeiterportal')
@section('pageTitle','Passwort vergessen')
@section('pageMessage', 'Geben Sie Ihre E-Mail-Adresse ein, um eine Zurücksetzung anzufordern.')
@section('infoId', 'success')

@section('content')
    <div class="bg-[#f1f6ff] border border-[#e3edff] rounded-[14px] p-4 flex gap-[12px] mb-6">
        <div class="w-[34px] h-[34px] rounded-[10px] bg-[#e3edff] flex items-center justify-center flex-none text-blue-600">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-[18px] h-[18px]">
                <circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/>
            </svg>
        </div>
        <p class="text-[13px] leading-[1.55] text-[#11337f] m-0">
            Aus Sicherheitsgründen setzen Sie Ihr Passwort <strong class="text-[#0a1f4d]">nicht selbst</strong> zurück. Nach dem Absenden wird ein <strong class="text-[#0a1f4d]">Administrator</strong> Ihre Anfrage prüfen und Ihnen die neuen Zugangsdaten per E-Mail zusenden.
        </p>
    </div>
    <!-- Formulaire / Content -->
    <form action="{{ route('auth.onPassword.reset') }}" method="POST">
        @csrf
        <x-input
            type="email"
            label="E-Mail-Adresse"
            name="email"
            valeur="{{old('email')}}"
            placeholder="beispiel@kbit.business"
            required>
            <x-slot name="icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-full h-full">
                    <rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>
                </svg>
            </x-slot>
        </x-input>
        <x-button title="Anfrage an Administrator senden"/>
        @section('changeLink')
            <a href="{{ route('auth.login') }}" class="text-sm font-medium text-blue-600 hover:text-blue-800 hover:underline transition duration-200">
                ← Zurück zur Anmeldung
            </a>
        @endsection
    </form>
    @endsection
