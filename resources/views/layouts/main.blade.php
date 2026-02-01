<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="view-transition" content="same-origin" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    @vite('resources/css/app.css')
    <style>
        .no-scrollbar::-webkit-scrollbar { display:none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        .sheet-transition { transition: height 0.4s cubic-bezier(0.25, 0.8, 0.25, 1); }
    </style>
    <title>{{ $title }}</title>
</head>
<body class="m-0 relative">
    @yield('content')
    <div class="hidden md:flex fixed inset-0 z-[200] bg-[#749B95] text-white flex-col items-center justify-center text-center p-10">
        <div class="bg-white/20 p-6 rounded-full mb-6 animate-bounce">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
            </svg>
        </div>

        <h1 class="text-3xl font-bold mb-3">Tampilan Mobile Only</h1>
        <p class="text-white/80 text-lg max-w-md leading-relaxed">
            Aplikasi ini didesain khusus untuk pengalaman terbaik di Smartphone. 
            Silakan buka kembali menggunakan handphone Anda atau kecilkan ukuran browser.
        </p>
    </div>
</body>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
    
</script>
<script src="{{ asset('js/javascript.js') }}"></script>
</html>