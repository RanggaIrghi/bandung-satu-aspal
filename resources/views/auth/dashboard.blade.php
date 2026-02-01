@extends('layouts.admin')

@section('content')
<div class="flex h-screen overflow-hidden bg-gray-900">
    <aside class="w-24 flex-none bg-[#648d8e] flex flex-col items-center py-8 z-20 shadow-xl hidden md:flex">
        @include('partials.sidebar')
    </aside>
    <main class="flex-1 relative flex flex-col h-full overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,_#588588_0%,_#162a2d_100%)] z-0"></div>
        <div class="relative z-10 p-8 overflow-y-auto h-full text-white animate-fade-up">

            <div class="flex justify-between items-center mb-8">
                <h1 class="text-3xl font-bold tracking-wide">Dashboard Overview</h1>
                <div class="text-sm text-emerald-100/70 bg-white/5 px-4 py-2 rounded-full border border-white/10">
                    {{ now()->translatedFormat('l, d F Y') }}
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div
                    class="bg-white/10 backdrop-blur-md p-6 rounded-2xl border border-white/10 shadow-lg hover:bg-white/15 transition-all">
                    <div class="flex items-center gap-4">
                        <div class="p-3 bg-blue-500/20 rounded-xl text-blue-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 7m0 13V7m0 0L9 4" />
                                </svg>
                        </div>
                        <div>
                            <p class="text-gray-300 text-sm font-medium">Total Rute</p>
                            <h3 class="text-3xl font-bold text-white">{{ $totalRute }}</h3>
                        </div>
                    </div>
                </div>
                <div
                    class="bg-white/10 backdrop-blur-md p-6 rounded-2xl border border-white/10 shadow-lg hover:bg-white/15 transition-all">
                    <div class="flex items-center gap-4">
                        <div class="p-3 bg-emerald-500/20 rounded-xl text-emerald-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                        </div>
                        <div>
                            <p class="text-gray-300 text-sm font-medium">Total Halte</p>
                            <h3 class="text-3xl font-bold text-white">{{ $totalHalte }}</h3>
                        </div>
                    </div>
                </div>
                <div
                    class="bg-white/10 backdrop-blur-md p-6 rounded-2xl border border-white/10 shadow-lg hover:bg-white/15 transition-all">
                    <div class="flex items-center gap-4">
                        <div class="p-3 bg-yellow-500/20 rounded-xl text-yellow-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 18h.01M8 21h8a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0011.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-gray-300 text-sm font-medium">Total Angkot</p>
                            <h3 class="text-3xl font-bold text-white">{{ $totalAngkot }}</h3>
                        </div>
                    </div>
                </div>

                <div
                    class="bg-white/10 backdrop-blur-md p-6 rounded-2xl border border-white/10 shadow-lg hover:bg-white/15 transition-all">
                    <div class="flex items-center gap-4">
                        <div class="p-3 bg-indigo-500/20 rounded-xl text-indigo-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                                <path
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-gray-300 text-sm font-medium">Total Bus</p>
                            <h3 class="text-3xl font-bold text-white">{{ $totalBus }}</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 pb-10">
                <div
                    class="lg:col-span-2 bg-white/10 backdrop-blur-md p-6 rounded-2xl border border-white/10 shadow-lg">
                    <h4 class="text-lg font-semibold text-white mb-6 flex items-center gap-2">
                        <span>📊</span> 5 Rute Terpadat (Jumlah Halte)
                    </h4>
                    <div id="chartBar" class="w-full"></div>
                </div>
                <div class="bg-white/10 backdrop-blur-md p-6 rounded-2xl border border-white/10 shadow-lg">
                    <h4 class="text-lg font-semibold text-white mb-6 flex items-center gap-2">
                        Status Armada
                    </h4>
                    <div id="chartDonut" class="flex justify-center items-center h-[300px]"></div>
                </div>
            </div>
        </div>
    </main>
</div>
<script>
    window.dashboardData = {
        barData: @json($barData),
        barLabels: @json($barLabels),
        pieData: @json($pieData),
        pieLabels: @json($pieLabels)
    };
</script>
@endsection