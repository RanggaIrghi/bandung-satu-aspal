@extends('layouts.admin')

@section('content')
<div class="w-full h-full bg-[radial-gradient(ellipse_at_center,_#588588_0%,_#162a2d_100%)] py-10">
    <div class="h-full flex items-center justify-center gap-8">
        <div class="relative w-full max-w-sm">
            <div class="absolute -top-10 left-1/2 transform -translate-x-1/2 z-20">
                <div class="bg-teal-input p-1 rounded-full shadow-lg">
                    <div class="bg-teal-600 rounded-full p-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-teal-input bg-teal-600"
                            fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="bg-teal-card bg-white rounded-3xl shadow-2xl px-8 pt-16 pb-12 relative">
                <form method="POST" action="{{ route('login.authenticate') }}">
                    @csrf
                    <div class="mb-5 relative group">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 group-focus-within:text-teal-accent transition-colors duration-300"
                                fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"
                                    clip-rule="evenodd" />
                            </svg>
                        </div>
                        <input type="username" name="username" value="{{ old('username') }}" required autofocus
                            class="w-full bg-teal-input px-10 py-3 rounded-lg border-2 border-transparent focus:outline-none focus:border-teal-accent focus:shadow-[0_0_15px_rgba(79,209,197,0.5)] transition-all duration-300"
                            placeholder="Username">
                        @error('username')
                        <p class="text-red-500 text-xs mt-1 ml-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mb-6 relative group">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 group-focus-within:text-teal-accent transition-colors duration-300"
                                fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z"
                                    clip-rule="evenodd" />
                            </svg>
                        </div>
                        <input type="password" name="password" required autocomplete="off"
                            class="w-full bg-teal-input px-10 py-3 rounded-lg border-2 border-transparent focus:outline-none focus:border-teal-accent focus:shadow-[0_0_15px_rgba(79,209,197,0.5)] transition-all duration-300"
                            placeholder="Password">
                        @error('password')
                        <p class="text-red-500 text-xs mt-1 ml-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between text-sm text-gray-600 mb-8">
                        <label class="flex items-center space-x-2 cursor-pointer">
                            <input type="checkbox" name="remember"
                                class="form-checkbox h-4 w-4 text-teal-600 rounded focus:ring-teal-500 bg-teal-input border-none">
                            <span>Remember me</span>
                        </label>

                        @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="hover:text-teal-800 transition-colors">
                            Forgot Password?
                        </a>
                        @endif
                    </div>

                    <div class="absolute -bottom-6 left-1/2 transform -translate-x-1/2 w-32">
                        <button type="submit"
                            class="w-full bg-teal-input font-bold py-3 px-6 rounded-full shadow-lg bg-teal-500 hover:bg-teal-600 hover:scale-105 active:scale-95 transition-all duration-300 border-2 border-white/20">
                            Login
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <div class="hidden md:block md:w-1/2 bg-gray-200 rounded-[3rem] shadow-2xl border border-gray-500 px-16">
            <img src="{{ asset('img/Rectangle45.png') }}" alt="Map Background" class="w-full h-full object-cover opacity-90 hover:opacity-100 transition-opacity duration-500">
        </div>
    </div>
</div>
</div>
@endsection