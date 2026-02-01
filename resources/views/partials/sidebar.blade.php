<aside class="fixed left-0 top-0 h-screen w-24 bg-[#648d8e] flex flex-col items-center z-50 shadow-xl">

    <div class="flex flex-col gap-8 w-full items-center mt-4">

        <a href="/map" class="flex items-center justify-center group">
            <div class="transition-all duration-300 ease-in-out {{ Request::is('map*') 
                ? 'bg-[#bef264] p-3 rounded-full shadow-[0_0_15px_rgba(190,242,100,0.6)] transform scale-110 text-white animate-pop' 
                : 'text-white opacity-70 group-hover:opacity-100 group-hover:scale-110 p-3' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="8" x2="21" y1="6" y2="6"/>
                    <line x1="8" x2="21" y1="12" y2="12"/>
                    <line x1="8" x2="21" y1="18" y2="18"/>
                    <line x1="3" x2="3.01" y1="6" y2="6"/>
                    <line x1="3" x2="3.01" y1="12" y2="12"/>
                    <line x1="3" x2="3.01" y1="18" y2="18"/>
                </svg>
            </div>
        </a>

        <a href="/dashboard" class="flex items-center justify-center group">
            <div class="transition-all duration-300 ease-in-out {{ Request::is('dashboard*') 
                ? 'bg-[#bef264] p-3 rounded-full shadow-[0_0_15px_rgba(190,242,100,0.6)] transform scale-110 text-white animate-pop' 
                : 'text-white opacity-70 group-hover:opacity-100 group-hover:scale-110 p-3' }}">

                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 20v-6"/>
                    <path d="M12 14a2 2 0 1 1 0 4 2 2 0 0 1 0-4Z"/>
                    <path d="M12 4a10 10 0 0 0-9.2 6.1"/>
                    <path d="M21.2 10.1A10 10 0 0 0 12 4"/>
                    <path d="M2 12a10 10 0 0 0 10 10 10 10 0 0 0 10-10"/>
                </svg>
            </div>
        </a>

        <a href="/route" class="flex items-center justify-center group">
            <div class="transition-all duration-300 ease-in-out {{ Request::is('route*') 
                ? 'bg-[#bef264] p-3 rounded-full shadow-[0_0_15px_rgba(190,242,100,0.6)] transform scale-110 text-white animate-pop' 
                : 'text-white opacity-70 group-hover:opacity-100 group-hover:scale-110 p-3' }}">

                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/>
                    <path d="m9 10 2 2 4-4"/>
                </svg>
            </div>
        </a>

        <a href="/transport" class="flex items-center justify-center group">
            <div class="transition-all duration-300 ease-in-out {{ Request::is('transport*') 
                ? 'bg-[#bef264] p-3 rounded-full shadow-[0_0_15px_rgba(190,242,100,0.6)] transform scale-110 text-white animate-pop' 
                : 'text-white opacity-70 group-hover:opacity-100 group-hover:scale-110 p-3' }}">

                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/>
                    <circle cx="12" cy="10" r="3"/>
                </svg>
            </div>
        </a>

        <a href="/users" class="flex items-center justify-center group">
            <div class="transition-all duration-300 ease-in-out {{ Request::is('users*') 
                ? 'bg-[#bef264] p-3 rounded-full shadow-[0_0_15px_rgba(190,242,100,0.6)] transform scale-110 text-white animate-pop' 
                : 'text-white opacity-70 group-hover:opacity-100 group-hover:scale-110 p-3' }}">

                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </div>
        </a>

    </div>

    <div class="mt-auto flex flex-col items-center gap-6 mb-6">
        <a href="javascript:void(0)" onclick="openLogoutModal()"
            class="text-white text-[10px] font-bold text-center leading-tight opacity-90 hover:opacity-100 hover:text-red-300 transition-colors cursor-pointer transform hover:scale-110 duration-200">
            Exit<br>Admin?
        </a>

        <a href="/profile" class="flex items-center justify-center relative group">
            <div class="transition-all duration-300 ease-in-out {{ Request::is('profile*') 
                ? 'text-white scale-110 animate-pop' 
                : 'text-white opacity-80 group-hover:opacity-100 transition-opacity' }}">
                
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor">
                    <path fill-rule="evenodd" d="M7.5 6a4.5 4.5 0 119 0 4.5 4.5 0 01-9 0zM3.751 20.105a8.25 8.25 0 0116.498 0 .75.75 0 01-.437.695A18.683 18.683 0 0112 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 01-.437-.695z" clip-rule="evenodd" />
                </svg>
            </div>
            <div class="absolute -bottom-1 -right-1 bg-[#648d8e] rounded-full p-[1px]">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-white" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd" />
                </svg>
            </div>
        </a>
    </div>
</aside>