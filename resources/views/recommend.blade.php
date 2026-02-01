@extends('layouts.main')

@section('content')
<div class="min-h-screen bg-gray-50 flex justify-center sm:py-10">
    
    <div class="w-full max-w-md bg-white min-h-screen shadow-xl sm:rounded-[2.5rem] overflow-hidden relative">
        
        <div class="bg-[#749B95] px-6 pt-12 pb-8 shadow-sm z-10 relative">
            <div class="flex items-center text-white relative">
                <a href="{{ url('/') }}" class="absolute left-0 p-2 hover:bg-white/20 rounded-full transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                    </svg>
                </a>
                <h1 class="w-full text-center text-lg font-bold tracking-wide">Rekomendasi Ruang Publik</h1>
            </div>
        </div>

        <div class="px-6 py-8 space-y-8">
            
            @foreach($places as $place)
                <div class="bg-white rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.06)] overflow-hidden border border-gray-100 opacity-0 animate-[fadeInUp_0.6s_ease-out_forwards]"
                     style="animation-delay: {{ $loop->index * 200 }}ms">
                    
                    <div class="w-full h-44 bg-gray-300 relative group">
                        <div class="absolute inset-0 flex items-center justify-center text-gray-400">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-10 h-10">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                            </svg>
                        </div>
                    </div>

                    <div class="p-5">
                        <h3 class="font-bold text-gray-900 text-lg mb-3">
                            {{ $place['name'] }}
                        </h3>

                        <p class="text-sm text-gray-800 leading-relaxed font-medium mb-3">
                            {{ $place['desc_id'] }}
                        </p>

                        <p class="text-xs text-gray-400 italic font-light leading-relaxed">
                            {{ $place['desc_en'] }}
                        </p>
                    </div>

                </div>
            @endforeach

            <div class="h-10"></div>

        </div>
    </div>
</div>
@endsection