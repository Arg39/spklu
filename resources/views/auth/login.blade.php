@extends('layouts.app')

@section('title', 'Login')
@section('body_class', 'auth')

@section('content')
    <div class="absolute top-0 left-0 p-8">
        <img src="{{ asset('images/nusadaya.png') }}" alt="PLN Nusa Daya logo" class="w-36 object-contain">
    </div>

    <div class="min-h-screen w-full flex flex-col md:flex-row">
        <!-- Left / Illustration -->
        <div class="md:w-2/3 bg-[#f5f6f8] flex flex-col justify-center items-center p-6 md:p-12">
            <div class="w-full max-w-lg">
                <img src="{{ asset('images/jumbotron.png') }}" alt="Illustration" class="w-full h-auto object-cover rounded-lg"
                    width="450" height="200">
            </div>
        </div>

        <!-- Right / Login -->
        <div class="md:w-1/3 bg-white flex justify-center items-center p-6 md:p-10">
            <form class="bg-white w-full max-w-md" autocomplete="off" method="POST" action="{{ route('login') }}"
                novalidate>
                @csrf

                <div class="text-center mb-6">
                    <div class="text-xs text-gray-600 font-normal mb-1 uppercase tracking-widest">
                        NUSA DAYA SYSTEM MONITORING
                    </div>
                    <h1 class="text-gray-900 font-extrabold text-xl">
                        SKPLU
                    </h1>
                </div>

                @if (session('status'))
                    <div class="mb-4 rounded-md border border-gray-200 bg-gray-50 px-3 py-2 text-sm text-gray-700">
                        {{ session('status') }}
                    </div>
                @endif

                <label for="login" class="block text-xs font-normal text-gray-700 mb-1">Email/NIP</label>
                <input id="login" name="login" type="text" placeholder="Email/NIP"
                    class="w-full rounded-md border border-gray-300 focus:border-blue-600 focus:ring-1 focus:ring-blue-600 px-3 py-2 mb-1 text-gray-700 placeholder-gray-400 outline-none"
                    required value="{{ old('login') }}" autofocus>

                @error('login')
                    <small class="block mb-4 text-sm text-red-600">{{ $message }}</small>
                @else
                    <div class="mb-5"></div>
                @enderror

                <label for="password" class="block text-xs font-normal text-gray-700 mb-1">Password</label>
                <div class="relative mb-1">
                    <input id="password" name="password" type="password" placeholder="Password"
                        class="w-full rounded-md border border-gray-300 focus:border-blue-600 focus:ring-1 focus:ring-blue-600 px-3 py-2 pr-10 text-gray-700 placeholder-gray-400 outline-none"
                        required autocomplete="current-password">
                    <button type="button" id="togglePassword" aria-label="Toggle password visibility"
                        class="absolute inset-y-0 right-3 flex items-center text-gray-400 hover:text-gray-600"
                        tabindex="-1">
                        <x-icons name="eye" class="h-5 w-5 hidden" id="eyeOpenIcon" />
                        <x-icons name="eye-off" class="h-5 w-5" id="eyeOffIcon" />
                    </button>
                </div>

                @error('password')
                    <small class="block mb-4 text-sm text-red-600">{{ $message }}</small>
                @else
                    <div class="mb-5"></div>
                @enderror

                <div class="flex items-center justify-between mb-5">
                    <label class="inline-flex items-center gap-2 text-xs text-gray-600 select-none">
                        <input type="checkbox" name="remember" value="1" checked
                            class="rounded border-gray-300 text-blue-600 focus:ring-blue-600">
                        Remember me
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                            class="text-xs text-gray-500 hover:text-gray-700 underline underline-offset-2">
                            Forgot password?
                        </a>
                    @endif
                </div>

                <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-md py-3">
                    Log in
                </button>

                {{-- Info bantuan lupa password --}}
                <p class="mt-4 text-center text-xs text-gray-500">
                    Lupa password? Silakan hubungi admin.
                </p>
            </form>
        </div>
    </div>

    <script>
        // Toggle password visibility
        (function() {
            const togglePassword = document.querySelector('#togglePassword');
            const password = document.querySelector('#password');
            const eyeOpenIcon = document.querySelector('#eyeOpenIcon');
            const eyeOffIcon = document.querySelector('#eyeOffIcon');

            if (!togglePassword || !password) return;

            function setState(isVisible) {
                password.setAttribute('type', isVisible ? 'text' : 'password');

                if (eyeOpenIcon) eyeOpenIcon.classList.toggle('hidden', !isVisible);
                if (eyeOffIcon) eyeOffIcon.classList.toggle('hidden', isVisible);
            }

            // initial state (password hidden)
            setState(false);

            togglePassword.addEventListener('click', function() {
                const isCurrentlyHidden = password.getAttribute('type') === 'password';
                setState(isCurrentlyHidden);
            });
        })();
    </script>
@endsection
