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
                <h1 class="w-full text-center text-lg font-bold tracking-wide">Kawasan Kampus</h1>
            </div>
        </div>

        <div class="px-6 py-8 space-y-8">
            
            @foreach($campuses as $campus)
                <div class="bg-white rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.06)] overflow-hidden border border-gray-100 opacity-0 animate-[fadeInUp_0.6s_ease-out_forwards]"
                     style="animation-delay: {{ $loop->index * 200 }}ms">
                    
                    <div class="w-full h-40 bg-gray-300 relative group flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-10 h-10 text-gray-400">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.499 5.216 50.59 50.59 0 00-2.658.812m-15.482 0a50.697 50.697 0 0115.482 0m0 0c1.12 6.58 3.1 13.2 5.964 19.563a1.125 1.125 0 01-1.422 1.488A47.11 47.11 0 0012 21.75a47.11 47.11 0 00-9.542 3.204 1.125 1.125 0 01-1.422-1.488C3.899 23.348 5.879 16.727 7 10.147z" />
                        </svg>
                    </div>

                    <div class="p-5">
                        <div class="flex items-center gap-1 mb-2 text-[#749B95]">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4">
                                <path fill-rule="evenodd" d="M9.69 18.933l.003.001C9.89 19.02 10 19 10 19s.11.02.308-.066l.002-.001.006-.003.018-.008a5.741 5.741 0 00.281-.14c.186-.096.446-.24.757-.433.62-.384 1.445-.966 2.274-1.765C15.302 14.988 17 12.493 17 9A7 7 0 103 9c0 3.492 1.698 5.988 3.355 7.584a13.731 13.731 0 002.273 1.765 11.842 11.842 0 00.976.544l.062.029.018.008.006.003zM10 11.25a2.25 2.25 0 100-4.5 2.25 2.25 0 000 4.5z" clip-rule="evenodd" />
                            </svg>
                            <span class="text-xs font-bold uppercase tracking-wider">{{ $campus['area'] }}</span>
                        </div>

                        <h3 class="font-bold text-gray-900 text-lg mb-3 leading-tight">
                            {{ $campus['name'] }}
                        </h3>

                        <p class="text-sm text-gray-700 leading-relaxed mb-3">
                            {{ $campus['desc_id'] }}
                        </p>

                        <p class="text-xs text-gray-400 italic font-light leading-relaxed">
                            {{ $campus['desc_en'] }}
                        </p>
                    </div>

                </div>
            @endforeach
            <div class="h-10"></div>
        </div>
    </div>
</div>
@endsection