<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <!-- Intégration de Tailwind via Vite -->
    @vite('resources/css/app.css')

    <!-- Polices[cite: 1] -->
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@400;500;600;700&family=Hanken+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Hanken Grotesk', sans-serif; }
        .font-bricolage { font-family: 'Bricolage Grotesque', sans-serif; }
        @keyframes rise {
            from { opacity: 0; transform: translateY(18px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="bg-[#f5f8ff] antialiased overflow-hidden h-screen">
<!-- Auth Background Wrap[cite: 1] -->


<div class="fixed inset-0 flex items-center justify-center p-6"
     style="background: radial-gradient(1200px 600px at 80% -10%, rgba(59,130,246,.18), transparent 60%), radial-gradient(900px 500px at -10% 110%, rgba(26,86,219,.16), transparent 55%), linear-gradient(160deg,#fbfdff,#eaf1ff);">

    <!-- Auth Card[cite: 1] -->
    <div class="w-full max-w-[430px] bg-white rounded-[26px] shadow-[0_24px_60px_rgba(15,46,128,.18)] px-[38px] pt-[42px] pb-[36px] border border-[#eef3fc] relative overflow-hidden animate-[rise_0.6s_cubic-bezier(0.16,1,0.3,1)_both]">

        <!-- Top Border gradient[cite: 1] -->
        <div class="absolute top-0 left-0 right-0 h-[5px] bg-gradient-to-r from-blue-600 via-blue-400 to-blue-600"></div>

        <!-- Brand Header[cite: 1] -->
        <div class="flex items-center gap-[12px] mb-[30px]">
            <div class="w-[42px] h-[42px] rounded-[12px] bg-gradient-to-br from-[#2563eb] to-[#11337f] flex items-center justify-center text-white shadow-[0_8px_18px_rgba(26,86,219,.35)] flex-none">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" class="w-[22px] h-[22px]"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
            </div>
            <div>
                <div class="font-bricolage font-bold text-[19px] leading-tight text-[#0a1f4d]"> @yield('appName')</div>
                <div class="text-[12px] text-[#516391] font-medium">@yield('appSubtitle') </div>
            </div>
        </div>
        <!-- Titre et Message Dynamiques[cite: 1] -->
        <h1 class="font-bricolage text-[26px] font-bold mb-[6px] text-[#0a1f4d] tracking-[-0.02em]">
            @yield('pageTitle')
        </h1>
        <p class="text-[#516391] text-[14.5px] leading-[1.55] mb-[26px]">
           @yield('pageMessage')
        </p>
        @if(session('success'))
            <div id='success' class="bg-[#ecfdf5] border border-[#d1fae5] rounded-[14px] p-4 flex gap-[12px] mb-6 animate-[fade_0.3s_ease_both]">
                <div class="w-[34px] h-[34px] rounded-[10px] bg-[#d1fae5] flex items-center justify-center flex-none text-[#059669]">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="w-[18px] h-[18px]">
                        <path d="M20 6L9 17l-5-5"/>
                    </svg>
                </div>
                <p class="text-[13px] leading-[1.55] text-[#065f46] m-0 font-medium">
                    {{session('success')}}
                </p>
            </div>
        @endif
            @yield("content")
        <div class="mt-[18px] text-center text-[13.5px]">
            @yield('changeLink')
        </div>

    </div>
</div>
<script>
    // Attend que la page soit totalement chargée
    document.addEventListener('DOMContentLoaded', function() {
        const alert = document.getElementById('@yield('infoId')');

        // Si l'alerte existe sur la page
        if (alert) {
            // Démarre un chrono de 5000 millisecondes (5 secondes)
            setTimeout(() => {
                // Ajoute une transition douce pour la rendre transparente
                alert.style.transition = 'opacity 0.5s ease';
                alert.style.opacity = '0';

                // La supprime complètement de la page après le fondu (500ms)
                setTimeout(() => alert.remove(), 500);
            }, 5000);
        }
    });
</script>
</body>
</html>
