@extends('layouts.main')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/user-custom.css') }}">
@endsection

@section('content')
<div id="welcomeScreen" class="fixed inset-0 z-[100] md:hidden bg-[#1a202c] flex flex-col items-center justify-center px-4 transition-all duration-500">
    
    <div class="flex flex-row items-center justify-center gap-5 mb-16">
        
        <div class="relative shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-20 h-20 text-teal-500 drop-shadow-lg" viewBox="0 0 24 24" fill="currentColor">
                <path fill-rule="evenodd" d="M11.54 22.351l.07.04.028.016a.76.76 0 00.723 0l.028-.015.071-.041a16.975 16.975 0 001.144-.742 19.58 19.58 0 002.683-2.282c1.944-1.99 3.963-4.98 3.963-8.827a8.25 8.25 0 00-16.5 0c0 3.846 2.02 6.837 3.963 8.827a19.58 19.58 0 002.682 2.282 16.975 16.975 0 001.145.742zM12 13.5a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd" />
            </svg>
            <div class="absolute inset-0 bg-teal-400 rounded-full blur-xl opacity-20 animate-pulse"></div>
        </div>

        <div class="text-left text-white">
            <h1 class="text-3xl font-light tracking-[0.15em] leading-none">
                BANDUNG<br>
                <span class="font-normal tracking-[0.1em]">SATU ASPAL</span>
            </h1>
        </div>
    </div>

    <button onclick="startApp()" class="group relative px-12 py-3 bg-[#5B9A95] hover:bg-[#4a827e] text-white rounded-full font-medium text-lg shadow-lg shadow-teal-900/50 transition-all duration-300 hover:scale-105 active:scale-95 cursor-pointer">
        <span class="relative z-10">Mulai</span>
    </button>
</div>
<div class="fixed inset-0 z-0" id="map"></div>

<div id="topBar"
    class="fixed top-0 left-0 w-full z-50 pt-6 flex flex-col items-center gap-4 transition-all duration-500 ease-in-out">

    <div class="relative w-[90%] max-w-md bg-white rounded-full shadow-xl flex items-center px-4 h-12 border border-gray-100 animate-load"
        style="animation-delay: 0.1s;">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 mr-3" fill="none" viewBox="0 0 24 24"
            stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>
        <input id="searchInput" type="text"
            class="flex-1 bg-transparent outline-none text-gray-700 placeholder-gray-400 text-sm"
            placeholder="Search">
    </div>

    <div class="w-full mask-scroll-edges relative animate-load" style="animation-delay: 0.2s;">
        <div id="filterContainer" class="overflow-x-auto no-scrollbar flex gap-3 pb-2 scroll-padding w-full px-6">
            <button
                class="filter-btn shrink-0 px-5 py-2 rounded-full text-xs font-semibold shadow-md transition-all duration-200 bg-teal-700 text-white border border-transparent">
                Angkot
            </button>
            <button
                class="filter-btn shrink-0 px-5 py-2 rounded-full text-xs font-semibold shadow-md transition-all duration-200 bg-white text-teal-700 border border-teal-100">
                Metro Jabar
            </button>
            <button
                class="filter-btn shrink-0 px-5 py-2 rounded-full text-xs font-semibold shadow-md transition-all duration-200 bg-white text-teal-700 border border-teal-100">
                Bus Damri
            </button>
            <button
                class="filter-btn shrink-0 px-5 py-2 rounded-full text-xs font-semibold shadow-md transition-all duration-200 bg-white text-teal-700 border border-teal-100">
                Trans Metro
            </button>
            <button
                class="filter-btn shrink-0 px-5 py-2 rounded-full text-xs font-semibold shadow-md transition-all duration-200 bg-white text-teal-700 border border-teal-100">
                Bus Sekolah
            </button>
        </div>
    </div>
</div>

<div id="bottomSheet"
    class="absolute bottom-0 left-1/2 -translate-x-1/2 w-[95%] max-w-md bg-white z-20 rounded-t-[2rem] shadow-[0_-10px_40px_rgba(0,0,0,0.1)] flex flex-col h-[12vh] animate-load"
    style="animation-delay: 0.3s;">

    <div id="sheetHandle" class="w-full pt-4 pb-2 cursor-grab active:cursor-grabbing touch-none flex justify-center">
        <div class="sheet-handle-bar"></div>
    </div>

    <div id="sheetContent" class="flex-1 px-0 pb-6 overflow-y-hidden relative sheet-content-anim">

        <div id="defaultContent" class="relative space-y-0 transition-opacity duration-300 opacity-100 pt-2">

            <div class="absolute left-[51px] top-4 bottom-10 w-px border-l-2 border-dashed border-blue-300/50 z-0">
            </div>

            <a href="/transportasion"
                class="relative z-10 flex items-start gap-4 p-4 border-b border-gray-100 bg-white hover:bg-gray-50 transition-colors cursor-pointer group">
                <div class="relative z-10 bg-white p-1 rounded-2xl shrink-0">
                    <img src="{{ asset('img/menu-transport.svg') }}"
                        class="w-[70px] h-[70px] rounded-xl object-cover shadow-sm group-hover:scale-105 transition-transform"
                        alt="Transport">
                </div>
                <div class="flex flex-col justify-center h-[80px]">
                    <h3 class="font-bold text-gray-900 text-[15px] leading-tight">Transportasi Umum di Bandung</h3>
                    <p class="text-xs text-gray-400 mt-1 italic font-light">Public Transportation in Bandung</p>
                </div>
            </a>

            <a href="/tutorial"
                class="relative z-10 flex items-start gap-4 p-4 border-b border-gray-100 bg-white hover:bg-gray-50 transition-colors cursor-pointer group">
                <div class="relative z-10 bg-white p-1 rounded-2xl shrink-0">
                    <img src="{{ asset('img/menu-tutorial.svg') }}"
                        class="w-[70px] h-[70px] rounded-xl object-cover shadow-sm group-hover:scale-105 transition-transform"
                        alt="Tutorial">
                </div>
                <div class="flex flex-col justify-center h-[80px]">
                    <h3 class="font-bold text-gray-900 text-[15px] leading-tight">Cara Naik Bus di Bandung Raya</h3>
                    <p class="text-xs text-gray-400 mt-1 italic font-light">How To Use Buses in Greater Bandung</p>
                </div>
            </a>

            <a href="/recommend"
                class="relative z-10 flex items-start gap-4 p-4 border-b border-gray-100 bg-white hover:bg-gray-50 transition-colors cursor-pointer group">
                <div class="relative z-10 bg-white p-1 rounded-2xl shrink-0">
                    <img src="{{ asset('img/menu-public-space.svg') }}"
                        class="w-[70px] h-[70px] rounded-xl object-cover shadow-sm group-hover:scale-105 transition-transform"
                        alt="Rekreasi">
                </div>
                <div class="flex flex-col justify-center h-[80px]">
                    <h3 class="font-bold text-gray-900 text-[15px] leading-tight">Rekomendasi Ruang Publik</h3>
                    <p class="text-xs text-gray-400 mt-1 italic font-light">Guide to Public Spaces</p>
                </div>
            </a>

            <a href="/regional"
                class="relative z-10 flex items-start gap-4 p-4 border-b-0 border-gray-100 bg-white hover:bg-gray-50 transition-colors cursor-pointer group">
                <div class="relative z-10 bg-white p-1 rounded-2xl shrink-0">
                    <img src="{{ asset('img/menu-campus.svg') }}"
                        class="w-[70px] h-[70px] rounded-xl object-cover shadow-sm group-hover:scale-105 transition-transform"
                        alt="Kampus">
                </div>
                <div class="flex flex-col justify-center h-[80px]">
                    <h3 class="font-bold text-gray-900 text-[15px] leading-tight">Panduan Menuju Kawasan Kampus</h3>
                    <p class="text-xs text-gray-400 mt-1 italic font-light">Guide to Campus Areas</p>
                </div>
            </a>
        </div>

        <div id="searchContent" class="hidden opacity-0 transition-opacity duration-300 relative pt-2">

            <div class="px-4 mb-2 flex justify-between items-end">
                <h2 class="text-lg font-bold text-gray-800">Hasil Pencarian</h2>
            </div>

            <div id="searchResultsList" class="relative pb-6 min-h-[200px]">
            </div>

        </div>

    </div>
</div>
@endsection

@section('scripts')
<script src="{{ asset('js/user-interaction.js') }}"></script>
@endsection