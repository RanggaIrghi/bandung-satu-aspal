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
                <h1 class="w-full text-center text-xl font-bold tracking-wide">Cara Naik Bus</h1>
            </div>
        </div>

        <div class="px-6 py-8 space-y-5">
            
            @foreach($steps as $step)
                <div class="flex items-stretch gap-5 p-4 border-2 border-[#749B95]/50 rounded-2xl bg-white opacity-0 animate-[fadeInUp_0.6s_ease-out_forwards]" 
                     style="animation-delay: {{ $loop->index * 150 }}ms">

                    <div class="w-20 shrink-0 bg-[#749B95] rounded-xl flex items-center justify-center text-white shadow-sm">
                        
                        @if($step['icon'] == 'info')
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-10 h-10"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" /></svg>
                        @elseif($step['icon'] == 'hail')
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-10 h-10"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" /></svg>
                        @elseif($step['icon'] == 'pay')
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-10 h-10"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75a.75.75 0 00-.75.75v.75m0 0h13.5a.75.75 0 00.75-.75V19.508m1.5-.75h.375c.621 0 1.125-.504 1.125-1.125v-9.75a1.125 1.125 0 00-1.125-1.125h-.375M21 12H3.75m0-6h17.25" /></svg>
                        @elseif($step['icon'] == 'exit')
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-10 h-10"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" /></svg>
                        @endif

                    </div>

                    <div class="flex flex-col justify-center py-1">
                        <h3 class="font-bold text-gray-800 text-[13px] leading-snug mb-2">
                            {{ $step['title'] }}
                        </h3>
                        <p class="text-[11px] text-gray-400 italic font-light leading-snug">
                            {{ $step['desc'] }}
                        </p>
                    </div>

                </div>
            @endforeach

        </div>
    </div>
</div>
@endsection