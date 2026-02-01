<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="view-transition" content="same-origin" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.css"/>
    
    @vite('resources/css/app.css')
    
    <style>
        .no-scrollbar::-webkit-scrollbar { display:none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .sheet-transition { transition: height 0.4s cubic-bezier(0.25, 0.8, 0.25, 1); }
        
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        .animate-float { animation: float 6s ease-in-out infinite; }
    </style>
    <title>{{ $title ?? 'Admin Dashboard' }}</title>
</head>

<body class="m-0 relative bg-gray-900 font-sans overflow-hidden">
    <div class="hidden lg:block h-screen w-full">
        @yield('content')
        @include('partials.logoutModal')
    </div>
    <div class="flex lg:hidden fixed inset-0 z-[9999] bg-gray-900 flex-col items-center justify-center p-6 text-center">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_#588588_0%,_#0f172a_100%)]"></div>
        <div class="absolute top-10 left-10 w-32 h-32 bg-[#bef264]/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-10 right-10 w-40 h-40 bg-[#648d8e]/20 rounded-full blur-3xl"></div>
        <div class="relative z-10 bg-white/5 backdrop-blur-xl border border-white/10 p-8 rounded-3xl shadow-2xl max-w-sm w-full mx-auto flex flex-col items-center">
            <div class="bg-gray-900/50 p-5 rounded-full mb-6 border border-white/5 shadow-inner animate-float">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-14 w-14 text-[#bef264]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-white mb-3 tracking-tight">Tampilan Tidak Didukung</h1>
            <p class="text-gray-400 text-sm leading-relaxed mb-8 px-2">
                Dashboard Admin dirancang untuk layar besar demi pengelolaan data yang optimal.
                <br><br>
                <span class="text-[#648d8e] font-medium">Silakan akses melalui Laptop atau PC.</span>
            </p>

            <a href="{{ url('/') }}" class="w-full group bg-gradient-to-r from-[#648d8e] to-[#537677] hover:from-[#749b9c] hover:to-[#648d8e] text-white py-3.5 rounded-xl font-bold transition-all shadow-lg shadow-[#648d8e]/20 flex items-center justify-center gap-2 transform active:scale-95">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transition-transform group-hover:-translate-x-1" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                </svg>
                Kembali ke Beranda
            </a>
            
            <div class="mt-6 pt-6 border-t border-white/5 w-full">
                <p class="text-[10px] text-gray-500 uppercase tracking-widest font-semibold">Bandung Satu Aspal Admin</p>
            </div>
        </div>
    </div>

</body>

<script src="{{ asset('js/bsd-js-admin.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
</html>