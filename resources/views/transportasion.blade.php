@extends('layouts.main')

@section('content')
<div class="min-h-screen bg-gray-50 flex justify-center pb-10">
    
    <div class="w-full max-w-md bg-white min-h-screen shadow-xl sm:rounded-[2.5rem] overflow-hidden relative">
        
        <div class="bg-[#749B95] px-6 pt-12 pb-8 shadow-sm z-10 relative">
            <div class="flex items-center gap-4 text-white">
                <a href="{{ url('/') }}" class="p-2 hover:bg-white/20 rounded-full transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                    </svg>
                </a>
                <h1 class="text-xl font-bold tracking-wide">Transportasi Umum</h1>
            </div>
        </div>

        <div class="px-6 py-4 space-y-10">
            
            @forelse($transports as $item)
                <div class="opacity-0 animate-[fadeInUp_0.6s_ease-out_forwards]" style="animation-delay: {{ $loop->index * 150 }}ms">
                    
                    <div class="flex mb-6">
                        <div class="bg-[#749B95] text-white font-bold px-5 py-2 text-sm shadow-md -ml-6 pl-8">
                            {{ $item->nama ?? 'Tanpa Nama' }}
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-x-4 gap-y-8">

                        <div class="flex items-start gap-3 p-2">
                            <div class="shrink-0 mt-0.5 text-black">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-7 h-7"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            </div>
                            <div class="flex flex-col">
                                <span class="font-bold text-gray-900 text-[13px] mb-1">Jam Operasional</span>
                                <span class="text-[13px] text-gray-700 font-medium">
                                    {{ $item->jam_operasional ?? '-' }}
                                </span>
                                <span class="text-[10px] text-gray-400 italic mt-0.5">Operational hours</span>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 p-2">
                            <div class="shrink-0 mt-0.5 text-black">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-7 h-7"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" /></svg>
                            </div>
                            <div class="flex flex-col">
                                <span class="font-bold text-gray-900 text-[13px] mb-1">Selang antarbus</span>
                                <span class="text-[13px] text-gray-700 font-medium">
                                    {{ $item->headway ?? '-' }}
                                </span>
                                <span class="text-[10px] text-gray-400 italic mt-0.5">Headway</span>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 p-2">
                            <div class="shrink-0 mt-0.5 text-black">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-7 h-7"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3" /></svg>
                            </div>
                            <div class="flex flex-col">
                                <span class="font-bold text-gray-900 text-[13px] mb-1">Pembayaran</span>
                                <span class="text-[13px] text-gray-700 font-medium">
                                    {{ $item->pembayaran ?? '-' }}
                                </span>
                                <span class="text-[10px] text-gray-400 italic mt-0.5">Payment</span>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 p-2">
                            <div class="shrink-0 mt-0.5 text-black">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-7 h-7"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" /></svg>
                            </div>
                            <div class="flex flex-col">
                                <span class="font-bold text-gray-900 text-[13px] mb-1">Pelacakan</span>
                                <span class="text-[13px] text-gray-700 font-medium break-all">
                                    {{ $item->link_pelacakan ?? '-' }}
                                </span>
                                <span class="text-[10px] text-gray-400 italic mt-0.5">Tracking</span>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 p-2">
                            <div class="shrink-0 mt-0.5 text-black">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-7 h-7"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" /></svg>
                            </div>
                            <div class="flex flex-col">
                                <span class="font-bold text-gray-900 text-[13px] mb-1">Tarif Umum</span>
                                <span class="text-[13px] font-bold text-gray-800">
                                    @if(isset($item->tarif_umum) && $item->tarif_umum > 0)
                                        Rp. {{ number_format($item->tarif_umum, 0, ',', '.') }}
                                    @else
                                        Rp. -
                                    @endif
                                </span>
                                <span class="text-[10px] text-gray-400 italic mt-0.5">Regular Fare</span>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 p-2">
                            <div class="shrink-0 mt-0.5 text-black">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-7 h-7"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M9 10a.5.5 0 010-1h6a.5.5 0 010 1m-6 4a.5.5 0 010-1h6a.5.5 0 010 1" /></svg>
                            </div>
                            <div class="flex flex-col">
                                <span class="font-bold text-gray-900 text-[13px] mb-1">Tarif Khusus</span>
                                <span class="text-[13px] text-gray-700 font-medium">
                                    @if(isset($item->tarif_khusus) && $item->tarif_khusus > 0)
                                        Rp. {{ number_format($item->tarif_khusus, 0, ',', '.') }}
                                    @else
                                        Rp. -
                                    @endif
                                </span>
                                <span class="text-[10px] text-gray-400 italic mt-0.5">Student/Elderly</span>
                            </div>
                        </div>

                    </div>
                </div>
            @empty
                <div class="text-center text-gray-400 py-10">
                    <p>Belum ada data transportasi.</p>
                </div>
            @endforelse

        </div>
    </div>
</div>
@endsection