@extends('layouts.admin')

@section('content')
<div class="flex h-screen overflow-hidden bg-gray-900 font-sans">

    <aside class="w-24 flex-none bg-[#648d8e] flex flex-col items-center py-8 z-20 shadow-xl hidden md:flex">
        @include('partials.sidebar')
    </aside>

    <main class="flex-1 relative flex flex-col h-full overflow-hidden">

        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,_#588588_0%,_#162a2d_100%)] z-0"></div>

        <div class="relative z-10 p-8 overflow-y-auto h-full text-white animate-fade-up">

            <div class="flex justify-between items-center mb-8">
                <h1 class="text-3xl font-bold">Data Transportasi</h1>
            </div>
            <div class="bg-[#6b9092] rounded-xl p-4 mb-8 flex justify-between items-center shadow-lg border border-white/10">
                <h2 class="font-bold text-lg">Manajemen Transportasi</h2>
                <div class="bg-[#8aaeb0] border border-white/20 px-4 py-1 rounded-lg text-center">
                    <span class="block text-[10px] text-gray-200 uppercase tracking-wider">Total
                        Transportasi</span>
                    <span class="font-bold text-lg">{{ $dataTransportasi->count() }} Unit</span>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 pb-10">
                <div class="lg:col-span-4">
                    <div class="bg-[#6b9092] rounded-2xl p-6 shadow-xl border border-white/10 sticky top-0">
                        <div class="flex items-center gap-2 mb-6 text-white font-semibold text-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                    d="M12 4v16m8-8H4" />
                            </svg>
                            <span id="formTitle">Tambah Transportasi Baru</span>
                        </div>
                        <form id="transportForm" action="{{ route('transportasi.store') }}" method="POST"
                            class="space-y-4">
                            @csrf
                            <div id="methodField"></div>
                            <div>
                                <label class="block text-sm mb-1 text-gray-100">Nama Transportasi</label>
                                <input type="text" name="nama" id="inputNama" value="{{ old('nama') }}" required
                                    class="w-full bg-[#8aaeb0] rounded-lg py-2.5 px-4 text-white placeholder-gray-300 outline-none focus:ring-2 focus:ring-[#bef264]">
                            </div>
                            <div>
                                <label class="block text-sm mb-1 text-gray-100">Kode Warna</label>
                                <input type="text" name="kode_warna" id="inputWarna" value="{{ old('kode_warna') }}"
                                    required placeholder="Contoh: Merah / #FF0000"
                                    class="w-full bg-[#8aaeb0] rounded-lg py-2.5 px-4 text-white outline-none focus:ring-2 focus:ring-[#bef264]">
                            </div>
                            <div>
                                <label class="block text-sm mb-1 text-gray-100">Jam Operasional</label>
                                <input type="text" name="jam_operasional" id="inputJam"
                                    value="{{ old('jam_operasional') }}" required placeholder="06:00 - 18:00"
                                    class="w-full bg-[#8aaeb0] rounded-lg py-2.5 px-4 text-white outline-none focus:ring-2 focus:ring-[#bef264]">
                            </div>
                            <div>
                                <label class="block text-sm mb-1 text-gray-100">Pembayaran</label>
                                <input type="text" name="pembayaran" id="inputPembayaran"
                                    value="{{ old('pembayaran') }}" required placeholder="Tunai / QRIS"
                                    class="w-full bg-[#8aaeb0] rounded-lg py-2.5 px-4 text-white outline-none focus:ring-2 focus:ring-[#bef264]">
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm mb-1 text-gray-100">Tarif Umum</label>
                                    <input type="number" name="tarif_umum" id="inputTarifUmum"
                                        value="{{ old('tarif_umum') }}" required
                                        class="w-full bg-[#8aaeb0] rounded-lg py-2.5 px-4 text-white outline-none focus:ring-2 focus:ring-[#bef264]">
                                </div>
                                <div>
                                    <label class="block text-sm mb-1 text-gray-100">Tarif Khusus</label>
                                    <input type="number" name="tarif_khusus" id="inputTarifKhusus"
                                        value="{{ old('tarif_khusus') }}" required
                                        class="w-full bg-[#8aaeb0] rounded-lg py-2.5 px-4 text-white outline-none focus:ring-2 focus:ring-[#bef264]">
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm mb-1 text-gray-100">Jenis</label>
                                <div class="relative">
                                    <select name="tipe" id="inputTipe" required
                                        class="w-full bg-[#8aaeb0] rounded-lg py-2.5 px-4 text-white outline-none focus:ring-2 focus:ring-[#bef264] appearance-none cursor-pointer">
                                        <option value="">Pilih Jenis</option>
                                        <option value="Angkot" {{ old('tipe') == 'Angkot' ? 'selected' : '' }}>Angkot
                                        </option>
                                        <option value="Bus" {{ old('tipe') == 'Bus' ? 'selected' : '' }}>Bus</option>
                                    </select>
                                    <div
                                        class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-white">
                                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 20 20">
                                            <path
                                                d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z" />
                                        </svg>
                                    </div>
                                </div>
                            </div>

                            <div class="flex gap-2 mt-4">
                                <button type="submit" id="btnSubmit"
                                    class="w-full bg-[#a3d674] hover:bg-[#8ec260] text-white font-bold py-3 rounded-lg shadow-md transition-all flex items-center justify-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20"
                                        fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <span id="btnText">Tambah Data</span>
                                </button>
                                <button type="button" id="btnCancel" onclick="resetForm()"
                                    class="hidden px-4 bg-white/10 hover:bg-white/20 text-white rounded-lg transition-all font-semibold">
                                    Batal
                                </button>
                            </div>

                        </form>
                    </div>
                </div>

                <div class="lg:col-span-8 space-y-6">
                    <form action="{{ url('/transport') }}" method="GET" class="relative animate-fade-down"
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
                            placeholder="Cari Nama Transportasi">
                    </form>

                    <div class="space-y-4" id="transportList">
                        @forelse($dataTransportasi as $item)
                        <div
                            class="bg-[#6b9092] rounded-2xl overflow-hidden shadow-lg border border-white/10 transition-all duration-300 group hover:border-[#bef264]/50">
                            <div class="p-6 cursor-pointer flex justify-between items-start relative z-10"
                                onclick="toggleDetail('detail-{{ $item->id_transportasi }}')">
                                <div class="flex-1">
                                    <h3 class="text-2xl font-bold text-white mb-4 item-name">{{ $item->nama }}</h3>
                                    <div class="flex flex-wrap items-center gap-4 text-sm text-gray-200 font-medium">
                                        <span class="flex items-center gap-2">
                                            {{ $item->tipe }}
                                        </span>
                                        <span class="w-1 h-1 bg-gray-300 rounded-full"></span>
                                        <span class="flex items-center gap-2">
                                            <span class="w-3 h-3 rounded-full border border-white shadow-sm"
                                                style="background-color: {{ $item->kode_warna }}"></span>
                                            {{ $item->kode_warna }}
                                        </span>
                                        <span class="w-1 h-1 bg-gray-300 rounded-full"></span>
                                        <span>{{ $item->jam_operasional }} WIB</span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3" onclick="event.stopPropagation()">
                                    <button onclick="editMode({{ json_encode($item) }})"
                                        class="text-yellow-400 hover:text-yellow-300 bg-yellow-400/10 hover:bg-yellow-400/20 p-2 rounded-lg transition-all"
                                        title="Edit">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </button>
                                    <button onclick="openDeleteModal('{{ $item->id_transportasi }}')"
                                        class="text-red-400 hover:text-red-500 bg-white/10 p-2 rounded-lg hover:bg-white/20 transition-all">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20"
                                            fill="currentColor">
                                            <path fill-rule="evenodd"
                                                d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                    <button class="text-white hover:text-gray-200">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <div id="detail-{{ $item->id_transportasi }}"
                                class="detail-transition bg-[#5f8284]/30 border-t border-white/10 px-8 py-8">
                                <div class="detail-inner">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-y-8 gap-x-12">
                                        <div class="flex gap-4">
                                            <div class="mt-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white"
                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            </div>
                                            <div>
                                                <h4 class="font-bold text-white text-base">Jam Operasional</h4>
                                                <p class="text-sm text-gray-300 italic mb-1">Operational hours</p>
                                                <p class="font-bold text-white text-lg">{{ $item->jam_operasional }} WIB
                                                </p>
                                            </div>
                                        </div>
                                        <div class="flex gap-4">
                                            <div class="mt-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white"
                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            </div>
                                            <div>
                                                <h4 class="font-bold text-white text-base">Selang antarbus</h4>
                                                <p class="text-sm text-gray-300 italic mb-1">Headway</p>
                                                <p class="font-bold text-white text-lg">10 - 45 menit</p>
                                            </div>
                                        </div>

                                        {{-- Pembayaran --}}
                                        <div class="flex gap-4">
                                            <div class="mt-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white"
                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                                                </svg>
                                            </div>
                                            <div>
                                                <h4 class="font-bold text-white text-base">Metode Pembayaran</h4>
                                                <p class="text-sm text-gray-300 italic mb-1">Payment method</p>
                                                <p class="font-bold text-white text-lg">{{ $item->pembayaran }}</p>
                                            </div>
                                        </div>
                                        <div class="flex gap-4">
                                            <div class="mt-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white"
                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                                </svg>
                                            </div>
                                            <div>
                                                <h4 class="font-bold text-white text-base">Pelacakan bus</h4>
                                                <p class="text-sm text-gray-300 italic mb-1">Bus tracking</p>
                                                <p class="font-bold text-white text-sm">bemo.uptangkutan-bandung.id</p>
                                            </div>
                                        </div>
                                        <div class="flex gap-4">
                                            <div class="mt-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white"
                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                                                </svg>
                                            </div>
                                            <div>
                                                <h4 class="font-bold text-white text-base">Tarif umum</h4>
                                                <p class="text-sm text-gray-300 italic mb-1">Regular fare</p>
                                                <p class="font-bold text-white text-lg">
                                                    @if(is_numeric($item->tarif_umum) && $item->tarif_umum > 0)
                                                    Rp{{ number_format($item->tarif_umum, 0, ',', '.') }}
                                                    @else
                                                    {{ $item->tarif_umum == 0 ? '-' : $item->tarif_umum }}
                                                    @endif
                                                </p>
                                            </div>
                                        </div>
                                        <div class="flex gap-4">
                                            <div class="mt-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white"
                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                                                </svg>
                                            </div>
                                            <div>
                                                <h4 class="font-bold text-white text-base">Tarif khusus pelajar</h4>
                                                <p class="text-sm text-gray-300 italic mb-1">Concession fare for
                                                    students
                                                </p>
                                                <p class="font-bold text-white text-lg">
                                                    @if(is_numeric($item->tarif_khusus) && $item->tarif_khusus > 0)
                                                    Rp{{ number_format($item->tarif_khusus, 0, ',', '.') }}
                                                    @else
                                                    {{ $item->tarif_khusus == 0 ? '-' : $item->tarif_khusus }}
                                                    @endif
                                                </p>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div
                            class="text-center p-12 text-gray-300 bg-[#6b9092]/50 rounded-xl border border-dashed border-white/20 animate-fade-up">
                            @if(request('search'))
                            <div class="mb-2 text-white font-bold text-lg">Tidak ditemukan</div>
                            <p>Tidak ada transportasi dengan nama "<span
                                    class="text-[#bef264]">{{ request('search') }}</span>"</p>
                            <a href="{{ url('/transport') }}"
                                class="inline-block mt-4 text-sm text-[#bef264] hover:underline">Reset Pencarian</a>
                            @else
                            Belum ada data transportasi. Silakan tambah data baru.
                            @endif
                        </div>
                        @endforelse
                    </div>

                </div>

            </div>

        </div>
    </main>
</div>
<div id="deleteModal"
    class="fixed inset-0 z-[100] flex items-center justify-center invisible opacity-0 pointer-events-none transition-all duration-300">
    <div onclick="closeDeleteModal()" class="absolute inset-0 bg-black/10 backdrop-blur-sm transition-opacity"></div>
    <div id="deleteModalContent"
        class="relative bg-[#648d8e] w-[400px] rounded-2xl shadow-2xl p-8 text-center border-2 border-white/20 transform scale-90 opacity-0 transition-all duration-300">
        <div class="mx-auto flex items-center justify-center h-24 w-24 rounded-full bg-[#ef4444] mb-6 shadow-lg">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-white" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="3">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </div>
        <p class="text-white font-medium text-lg leading-relaxed mb-8 px-4">
            Data yang dihapus tidak dapat dikembalikan.<br>Apakah Anda ingin melanjutkan?
        </p>
        <div class="flex justify-center gap-4">
            <button onclick="closeDeleteModal()"
                class="min-w-[120px] px-6 py-3 rounded-xl bg-[#6b9092] text-white border-b-4 border-[#537677] hover:bg-[#5f8284] font-semibold shadow-lg transition-all">Batalkan</button>
            <form id="formDelete" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="min-w-[120px] px-6 py-3 rounded-xl bg-[#6b9092] text-white border-b-4 border-[#537677] hover:bg-[#ef4444] hover:border-red-800 font-semibold shadow-lg transition-all">Konfirmasi</button>
            </form>
        </div>
    </div>
</div>
<div id="successModal"
    class="fixed inset-0 z-[100] flex items-center justify-center invisible opacity-0 pointer-events-none transition-all duration-300">
    <div onclick="closeSuccessModal()" class="absolute inset-0 bg-black/60 backdrop-blur-sm transition-opacity"></div>
    <div id="successModalContent"
        class="relative bg-[#648d8e] w-[400px] rounded-2xl shadow-2xl p-8 text-center border-2 border-white/20 transform scale-90 opacity-0 transition-all duration-300">
        <div class="mx-auto flex items-center justify-center h-24 w-24 rounded-full bg-[#bef264] mb-6 shadow-lg">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-white" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
        </div>
        <p class="text-white font-medium text-lg mb-8" id="successMessageText">Data Berhasil Ditambah</p>
        <button onclick="closeSuccessModal()"
            class="min-w-[120px] px-6 py-3 rounded-xl bg-[#6b9092] text-white border-b-4 border-[#537677] hover:bg-[#bef264] hover:text-[#162a2d] hover:border-[#a3d674] font-semibold shadow-lg transition-all">Konfirmasi</button>
    </div>
</div>
@if(session('success'))
<div id="flash-success-message" data-message="{{ session('success') }}" style="display: none;"></div>
@endif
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
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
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
@if($errors->any())
<div id="flash-error-message" data-message="{{ $errors->first() }}" style="display: none;">
</div>
@endif
@endsection