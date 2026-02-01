<div id="logoutModal" class="fixed inset-0 z-[100] flex items-center justify-center invisible opacity-0 pointer-events-none transition-all duration-300 ease-out">
    
    <div onclick="closeLogoutModal()" class="absolute inset-0 bg-black/10 backdrop-blur-sm transition-opacity duration-300"></div>
    
    <div id="modalContent" class="relative bg-[#648d8e] w-[400px] rounded-2xl shadow-2xl p-6 text-center border-2 border-white/20 transform scale-90 opacity-0 transition-all duration-300 cubic-bezier(0.34, 1.56, 0.64, 1)">
        
        <div class="mx-auto flex items-center justify-center h-20 w-20 rounded-full bg-red-600 mb-6 shadow-lg ring-4 ring-red-600/30">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </div>

        <h3 class="text-xl font-bold text-white mb-2">Konfirmasi Keluar</h3>
        <p class="text-white/80 mb-8 text-sm px-4">
            Apakah Anda yakin ingin mengakhiri sesi admin ini?
        </p>

        <div class="flex justify-center gap-4">
            <button type="button" onclick="closeLogoutModal()" 
                class="px-6 py-2.5 rounded-lg bg-[#537677] text-white hover:bg-[#436061] transition border border-white/10 font-medium text-sm hover:scale-105 active:scale-95 duration-200">
                Batalkan
            </button>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" 
                    class="px-6 py-2.5 rounded-lg bg-[#8aaeb0] text-[#162a2d] hover:bg-[#bef264] hover:text-[#162a2d] transition font-bold text-sm shadow-md hover:scale-105 active:scale-95 duration-200">
                    Konfirmasi
                </button>
            </form>
        </div>
    </div>
</div>