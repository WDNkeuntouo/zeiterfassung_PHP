@extends("layouts.auth")

{{--@section("title")--}}
{{--    Login--}}
{{--@endsection--}}

{{--@section("container")--}}
{{--    <div class="bg-white shadow-lg max-w-md w-full p-8 rounded-lg">--}}

{{--        <h1 class="text-2xl font-bold text-gray-800 mb-6 text-center">Anmeldung</h1>--}}

{{--        <form action="{{route('auth.onLogin')}}" method="POST">--}}
{{--            @csrf--}}

{{--            @if($errors->has('formError'))--}}
{{--                <div id="formError" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6 text-sm text-center transition-opacity duration-500">--}}
{{--                    {{ $errors->first() }}--}}
{{--                </div>--}}
{{--            @endif--}}
{{--            <x-input--}}
{{--                type="email"--}}
{{--                label="Email"--}}
{{--                name="email"--}}
{{--                valeur="{{old('email')}}"--}}
{{--                placeholder="beispiel@kbit.business"--}}
{{--                required--}}
{{--            />--}}

{{--            <x-input--}}
{{--                type="password"--}}
{{--                label="Passwort"--}}
{{--                name="password"--}}
{{--                required--}}
{{--            />--}}

{{--            <div class="mb-6 flex items-center">--}}
{{--                <input type="checkbox" id="show_password" class="mr-2 rounded border-gray-300 text-blue-600 focus:ring-blue-500 cursor-pointer">--}}
{{--                <label for="show_password" class="text-sm text-gray-600 cursor-pointer select-none">--}}
{{--                    Passwort anzeigen--}}
{{--                </label>--}}
{{--            </div>--}}

{{--            <div class="text-right mb-6">--}}
{{--                <a href="/auth/password/reset" class="text-sm font-medium text-blue-600 hover:text-blue-800 hover:underline transition duration-200">--}}
{{--                    Passwort vergessen?--}}
{{--                </a>--}}
{{--            </div>--}}

{{--            <div class="flex justify-center mb-6">--}}
{{--                <button type="submit" class="bg-blue-500 text-white font-bold px-10 py-2 rounded hover:bg-blue-600 transition duration-200">--}}
{{--                    Anmelden--}}
{{--                </button>--}}
{{--            </div>--}}
{{--        </form>--}}

{{--        <script>--}}
{{--            document.addEventListener('DOMContentLoaded', function() {--}}

{{--                // 1. Logique pour afficher/masquer le mot de passe--}}
{{--                const checkbox = document.getElementById('show_password');--}}
{{--                const passwordField = document.getElementById('password');--}}

{{--                if (checkbox && passwordField) {--}}
{{--                    checkbox.addEventListener('change', function() {--}}
{{--                        if (this.checked) {--}}
{{--                            passwordField.type = 'text';--}}
{{--                        } else {--}}
{{--                            passwordField.type = 'password';--}}
{{--                        }--}}
{{--                    });--}}
{{--                }--}}
{{--                // 2. Logique pour le formError global (Disparaît après 5 secondes)--}}
{{--                const formError = document.getElementById('formError');--}}
{{--                if (formError) {--}}
{{--                    setTimeout(function() {--}}
{{--                        formError.style.opacity = '0';--}}
{{--                        setTimeout(function() {--}}
{{--                            if (formError.parentNode) formError.remove();--}}
{{--                        }, 500); // Temps de l'animation CSS--}}
{{--                    }, 5000); // 5000 ms = 5 secondes--}}
{{--                }--}}

{{--                // 3. Logique pour donner le focus au premier champ en erreur--}}
{{--                const firstErrorFieldId = "{!! $errors->keys()[0] ?? '' !!}";--}}
{{--                if (firstErrorFieldId) {--}}
{{--                    const firstInput = document.getElementById(firstErrorFieldId);--}}
{{--                    if (firstInput) {--}}
{{--                        firstInput.focus();--}}
{{--                    }--}}
{{--                }--}}

{{--                // 4. Logique pour faire disparaître les erreurs de champ à la saisie--}}
{{--                // On récupère tous les champs (sauf la case à cocher)--}}
{{--                const allInputs = document.querySelectorAll('input:not([type="checkbox"])');--}}

{{--                allInputs.forEach(function(input) {--}}
{{--                    input.addEventListener('input', function() {--}}
{{--                        // On remonte au parent (la div qui contient l'input et l'erreur)--}}
{{--                        const parentDiv = this.parentElement;--}}

{{--                        if (parentDiv) {--}}
{{--                            // On cherche le message d'erreur (le paragraphe avec le texte rouge)--}}
{{--                            const errorMessage = parentDiv.querySelector('.text-red-500');--}}

{{--                            if (errorMessage) {--}}
{{--                                // On ajoute une petite transition douce pour qu'il ne disparaisse pas d'un coup sec--}}
{{--                                errorMessage.style.transition = 'opacity 0.3s ease';--}}
{{--                                errorMessage.style.opacity = '0';--}}

{{--                                setTimeout(function() {--}}
{{--                                    errorMessage.remove();--}}
{{--                                }, 300);--}}
{{--                            }--}}
{{--                        }--}}
{{--                    }, { once: true }); // "once: true" fait que l'événement ne se déclenche qu'à la première lettre tapée--}}
{{--                });--}}

{{--            });--}}
{{--        </script>--}}
{{--@endsection--}}
@section('title', 'Auth/login')
@section('appName', 'Zeiterfassung')
@section('appSubtitle','MitarbeiterPortal')
@section('pageTitle','Willkommen zurück')
@section('pageMessage', 'Melden Sie sich an, um Ihre Arbeitszeiten zu erfassen und Ihre Übersicht einzusehen.')

<!-- Formulaire / Content -->
@section('content')
    <form action="{{route('auth.onLogin')}}" method="POST">
        @csrf
        @if($errors->has('formError'))
            @section('infoId', 'formError')
            <div id="formError" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6 text-sm text-center transition-opacity duration-500">
                {{ $errors->first() }}
            </div>
        @else
            @section('infoId', 'success')
        @endif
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
        <x-input
            type="password"
            label="Passwort"
            name="password"
            placeholder="********"
            required>
            <x-slot name="icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-full h-full">
                    <rect x="4" y="11" width="16" height="9" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/>
                </svg>
            </x-slot>
        </x-input>
        <x-button title="Anmelden"/>
        @section('changeLink')

            <a href="/auth/password/reset" class="text-sm font-medium text-blue-600 hover:text-blue-800 hover:underline transition duration-200">
                Passwort vergessen?
            </a>
        @endsection
    </form>
@endsection

