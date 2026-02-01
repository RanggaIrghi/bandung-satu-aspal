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
                <h1 class="text-3xl font-bold">Data Rute</h1>
            </div>

            <div
                class="bg-[#6b9092] h-24 rounded-xl p-4 mb-8 flex justify-between items-center shadow-lg border border-white/10">
                <h2 class="font-bold text-lg">Manajemen Rute</h2>
            </div>
            <div class="flex justify-between items-center gap-6 mb-4">
                <form action="{{ url('/route') }}" method="GET" class="flex-1 relative animate-fade-down"
                    style="animation-delay: 100ms">

                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-300" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}"
                        class="w-full bg-[#6b9092] border border-transparent focus:border-[#bef264] rounded-xl py-3 pl-10 pr-4 text-white placeholder-gray-300 outline-none shadow-md transition-all duration-300 focus:shadow-[#bef264]/20 focus:shadow-lg"
                        placeholder="Cari Nama Rute">
                </form>
                <button onclick="toggleForm('create')"
                    class="group bg-emerald-500 hover:bg-emerald-600 text-white px-6 py-2.5 rounded-xl shadow-lg shadow-emerald-900/20 font-medium transition-all flex items-center gap-2 transform hover:scale-105">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transition-transform group-hover:rotate-90"
                        viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z"
                            clip-rule="evenodd" />
                    </svg>
                    Tambah Rute Baru
                </button>
            </div>

            <div id="formSection" class="max-h-0 opacity-0 overflow-hidden scale-95 -translate-y-4 transition-all duration-500 ease-[cubic-bezier(0.4,0,0.2,1)]
           mb-0 bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl shadow-2xl">

                <div class="bg-black/20 px-6 py-4 flex justify-between items-center border-b border-white/10">
                    <h2 class="text-xl font-semibold text-emerald-300 flex items-center gap-2" id="formTitle">
                        <span>📍</span> Gambar Rute Baru
                    </h2>
                    <button onclick="toggleForm('close')"
                        class="text-gray-400 hover:text-white transition-colors bg-white/5 hover:bg-white/10 rounded-lg p-1 px-3">
                        &times; Tutup
                    </button>
                </div>

                <div class="p-6">
                    <form action="" method="POST" id="ruteForm">
                        @csrf
                        <input type="hidden" name="_method" id="formMethod" value="POST">

                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                            <div class="space-y-6">

                                <div>
                                    <label class="block text-sm font-medium mb-1 text-emerald-100">Pilih Kendaraan /
                                        Angkot</label>

                                    <div class="relative">
                                        <select name="id_transportasi" id="inputTransportasi" required
                                            class="w-full bg-gray-900/50 border border-gray-600 rounded-lg p-3 pr-10 text-white appearance-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none cursor-pointer">

                                            <option value="" disabled selected>-- Pilih Angkot yang Tersedia --</option>

                                            @forelse($transportasiTersedia as $trans)
                                            <option value="{{ $trans->id_transportasi }}">
                                                {{ $trans->nama }} ({{ $trans->tipe }})
                                            </option>
                                            @empty
                                            <option value="" disabled class="text-red-400">
                                                Semua kendaraan sudah memiliki rute!
                                            </option>
                                            @endforelse

                                        </select>

                                        @if($transportasiTersedia->isEmpty())
                                        <p id="msgErrorTransportasi"
                                            class="text-xs text-red-400 mt-2 flex items-center gap-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 20 20"
                                                fill="currentColor">
                                                <path fill-rule="evenodd"
                                                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        </p>
                                        @endif

                                        <div
                                            class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-400">
                                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                    </div>

                                </div>

                                <div>
                                    <label class="block text-sm font-medium mb-1 text-emerald-100">Nama Trayek</label>
                                    <input type="text" name="nama_rute" id="inputNama"
                                        class="w-full bg-gray-900/50 border border-gray-600 rounded-lg p-3 text-white placeholder-gray-500 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none"
                                        placeholder="Contoh: Jurusan Cicaheum - Ciroyom" required>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium mb-1 text-emerald-100">Rincian Jalan
                                        (Pencarian)</label>
                                    <textarea name="deskripsi" id="inputDeskripsi" rows="5"
                                        class="w-full bg-gray-900/50 border border-gray-600 rounded-lg p-3 text-white placeholder-gray-500 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none"
                                        placeholder="Masukan nama-nama jalan yang dilalui untuk memudahkan pencarian user..."></textarea>
                                </div>

                                <textarea name="jalur_geojson" id="inputGeojson" class="hidden"></textarea>

                                <input type="hidden" name="data_halte" id="inputDataHalte">

                                <button type="submit"
                                    class="w-full bg-blue-600 hover:bg-blue-500 text-white font-bold py-3.5 rounded-xl shadow-lg shadow-blue-900/30 transition-all transform hover:scale-[1.02] flex justify-center gap-2 mt-4">
                                    Simpan Data Rute
                                </button>
                            </div>

                            <div class="lg:col-span-2 flex flex-col h-full">
                                <div class="lg:col-span-2 flex flex-col h-full">
                                    <div class="flex justify-between items-end mb-2">
                                        <label class="block text-sm font-medium text-emerald-300">Area Menggambar
                                            Jalur</label>

                                        <div class="flex gap-2">
                                            <button type="button" onclick="clearMap()"
                                                class="text-xs bg-red-500/20 hover:bg-red-500/40 text-red-300 px-3 py-1.5 rounded-lg border border-red-500/50 transition-all">
                                                Hapus Semua
                                            </button>

                                            <button type="button" id="btnModeHalte" onclick="toggleHalteMode()"
                                                class="text-xs bg-gray-700 hover:bg-emerald-600 text-white px-3 py-1.5 rounded-lg border border-white/20 transition-all flex items-center gap-1">
                                                <span id="iconMode">📍</span> <span id="textMode">Mode: Gambar
                                                    Jalur</span>
                                            </button>
                                        </div>
                                    </div>

                                    <div id="map"
                                        class="flex-1 min-h-[450px] w-full rounded-xl border-2 border-white/20 shadow-inner z-10 relative overflow-hidden">
                                    </div>

                                    <p class="text-xs text-gray-400 mt-2 italic">
                                        *Klik peta untuk menggambar jalur. Klik tombol "Mode" untuk beralih menancapkan
                                        Halte.
                                    </p>
                                </div>
                            </div>

                        </div>
                    </form>
                </div>
            </div>

            <div class="bg-white/10 backdrop-blur-md rounded-2xl border border-white/20 overflow-hidden shadow-xl">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr
                                class="bg-black/30 text-emerald-300 text-sm uppercase tracking-wider border-b border-white/10">
                                <th class="p-5 font-semibold">Nama Trayek</th>
                                <th class="p-5 font-semibold text-center">Jumlah Halte</th>
                                <th class="p-5 font-semibold text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5 text-sm">

                            @forelse($dataRute as $rute)
                            <tr class="hover:bg-white/5 transition-colors group">
                                <td class="p-5">
                                    <div class="font-medium text-white text-base">{{ $rute->nama_rute }}</div>
                                    <div class="flex items-center gap-2 mt-1.5">
                                        @if($rute->transportasi)
                                        <span class="text-xs text-emerald-400">
                                            {{ $rute->transportasi->nama ?? $rute->transportasi->nama_transportasi ?? 'Tanpa Nama' }}
                                        </span>
                                        @else
                                        <span class="text-xs text-red-400 italic">Data Transportasi Terhapus</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="p-5 text-center">
                                    <div
                                        class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-blue-500/10 border border-blue-500/20 text-blue-300 text-xs font-medium">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 20 20"
                                            fill="currentColor">
                                            <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z" />
                                            <path fill-rule="evenodd"
                                                d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z"
                                                clip-rule="evenodd" />
                                        </svg>
                                        {{ $rute->halte_count }} Titik
                                    </div>
                                </td>
                                <td class="p-5 flex justify-center gap-3">
                                    <button onclick="editRute({{ json_encode($rute) }})"
                                        class="text-yellow-400 hover:text-yellow-300 bg-yellow-400/10 hover:bg-yellow-400/20 p-2 rounded-lg transition-all"
                                        title="Edit">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </button>

                                    <button onclick="openDeleteModal('{{ $rute->id_rute }}')"
                                        class="text-red-400 hover:text-red-300 bg-red-400/10 hover:bg-red-400/20 p-2 rounded-lg transition-all"
                                        title="Hapus">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="p-8 text-center text-gray-300 italic border-t border-white/5">
                                    Belum ada data rute yang dibuat.
                                </td>
                            </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>
</div>
{{-- ================= MODAL DELETE ================= --}}
<div id="deleteModal"
    class="fixed inset-0 z-[100] flex items-center justify-center invisible opacity-0 pointer-events-none transition-all duration-300">
    <div onclick="closeDeleteModal()" class="absolute inset-0 bg-black/10 backdrop-blur-sm transition-opacity"></div>
    <div id="deleteModalContent"
        class="relative bg-[#648d8e] w-[400px] rounded-2xl shadow-2xl p-8 text-center border-2 border-white/20 transform scale-90 opacity-0 transition-all duration-300">
        <div class="mx-auto flex items-center justify-center h-24 w-24 rounded-full bg-[#ef4444] mb-6 shadow-lg">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-white" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="3">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
        </div>
        <p class="text-white font-medium text-lg leading-relaxed mb-8 px-4">Hapus rute ini?<br><span
                class="text-sm text-gray-300">Data yang dihapus tidak dapat dikembalikan.</span></p>
        <div class="flex justify-center gap-4">
            <button onclick="closeDeleteModal()"
                class="min-w-[120px] px-6 py-3 rounded-xl bg-[#6b9092] text-white border-b-4 border-[#537677] hover:bg-[#5f8284] font-semibold shadow-lg transition-all">Batalkan</button>
            <form id="formDelete" method="POST">
                @csrf @method('DELETE')
                <button type="submit"
                    class="min-w-[120px] px-6 py-3 rounded-xl bg-[#6b9092] text-white border-b-4 border-[#537677] hover:bg-[#ef4444] hover:border-red-800 font-semibold shadow-lg transition-all">Hapus</button>
            </form>
        </div>
    </div>
</div>

{{-- ================= MODAL SUKSES ================= --}}
<div id="successModal"
    class="fixed inset-0 z-[100] flex items-center justify-center invisible opacity-0 pointer-events-none transition-all duration-300">
    <div onclick="closeSuccessModal()" class="absolute inset-0 bg-black/60 backdrop-blur-sm transition-opacity"></div>
    <div id="successModalContent"
        class="relative bg-[#648d8e] w-[400px] rounded-2xl shadow-2xl p-8 text-center border-2 border-white/20 transform scale-90 opacity-0 transition-all duration-300">
        <div class="mx-auto flex items-center justify-center h-24 w-24 rounded-full bg-[#bef264] mb-6 shadow-lg">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-white" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
        </div>
        <p class="text-white font-medium text-lg mb-8" id="successMessageText">Data Berhasil Disimpan</p>
        <button onclick="closeSuccessModal()"
            class="min-w-[120px] px-6 py-3 rounded-xl bg-[#6b9092] text-white border-b-4 border-[#537677] hover:bg-[#bef264] hover:text-[#162a2d] hover:border-[#a3d674] font-semibold shadow-lg transition-all">Konfirmasi</button>
    </div>
</div>

{{-- ================= MODAL ERROR (POPUP GAGAL) ================= --}}
<div id="errorModal"
    class="fixed inset-0 z-[100] flex items-center justify-center invisible opacity-0 pointer-events-none transition-all duration-300">
    <div onclick="closeErrorModal()" class="absolute inset-0 bg-black/60 backdrop-blur-sm transition-opacity"></div>
    <div id="errorModalContent"
        class="relative bg-[#648d8e] w-[400px] rounded-2xl shadow-2xl p-8 text-center border-2 border-white/20 transform scale-90 opacity-0 transition-all duration-300">
        <div
            class="mx-auto flex items-center justify-center h-24 w-24 rounded-full bg-[#ef4444] mb-6 shadow-lg animate-pulse">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-white" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="3">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
        </div>
        <h3 class="text-white font-bold text-xl mb-2">Gagal Menyimpan</h3>
        <div id="errorMessageList" class="text-white/80 font-medium text-sm leading-relaxed mb-8 px-4">
            Terjadi kesalahan pada input data.
        </div>

        <button onclick="closeErrorModal()"
            class="min-w-[120px] px-6 py-3 rounded-xl bg-[#6b9092] text-white border-b-4 border-[#537677] hover:bg-[#ef4444] hover:border-red-800 font-semibold shadow-lg transition-all">
            Perbaiki
        </button>
    </div>
</div>

@if(session('success'))
<div id="flash-success-message" data-message="{{ session('success') }}" style="display: none;"></div>
@endif

@if($errors->any())
<div id="flash-error-message" data-message="{{ $errors->first() }}" style="display: none;"></div>
@endif

<div id="deleteModal"
    class="fixed inset-0 z-[100] flex items-center justify-center invisible opacity-0 pointer-events-none transition-all duration-300">
    <div onclick="closeDeleteModal()" class="absolute inset-0 bg-black/10 backdrop-blur-sm transition-opacity"></div>
    <div id="deleteModalContent"
        class="relative bg-[#648d8e] w-[400px] rounded-2xl shadow-2xl p-8 text-center border-2 border-white/20 transform scale-90 opacity-0 transition-all duration-300">
        <div class="mx-auto flex items-center justify-center h-24 w-24 rounded-full bg-[#ef4444] mb-6 shadow-lg">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-white" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="3">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
        </div>

        <p class="text-white font-medium text-lg leading-relaxed mb-8 px-4">
            Hapus rute ini?<br>
            <span class="text-sm text-gray-300">Data Halte juga akan terhapus & Angkot akan tersedia kembali.</span>
        </p>

        <div class="flex justify-center gap-4">
            <button onclick="closeDeleteModal()" type="button"
                class="min-w-[120px] px-6 py-3 rounded-xl bg-[#6b9092] text-white border-b-4 border-[#537677] hover:bg-[#5f8284] font-semibold shadow-lg transition-all">
                Batalkan
            </button>
            <form id="formDelete" method="POST" action="">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="min-w-[120px] px-6 py-3 rounded-xl bg-[#6b9092] text-white border-b-4 border-[#537677] hover:bg-[#ef4444] hover:border-red-800 font-semibold shadow-lg transition-all">
                    Hapus
                </button>
            </form>
        </div>
    </div>
</div>
@endsection