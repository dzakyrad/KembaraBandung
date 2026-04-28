<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>Register - Kembara Bandung</title>
        @vite('resources/css/app.css')
    </head>
    <body class="bg-white">

    <main class="min-h-screen grid grid-cols-1 md:grid-cols-2">

        {{-- LEFT FORM --}}
        <div class="flex items-center justify-center bg-white px-8">
            <form method="POST" action="/register" class="w-full max-w-md text-black">
                @csrf

                <div class="text-center mb-8">
                    <h2 class="text-[36px] font-bold">Daftar</h2>
                    <p class="text-gray-500 text-sm mt-2">
                        Buat akun untuk mulai menjelajah Bandung
                    </p>
                </div>

                <div class="mb-4">
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Nama lengkap"
                        class="w-full rounded-full border border-gray-300 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#17117A]"
                    >
                    @error('name')
                        <p class="text-red-500 text-xs mt-1 ml-4">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Email"
                        class="w-full rounded-full border border-gray-300 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#17117A]"
                    >
                    @error('email')
                        <p class="text-red-500 text-xs mt-1 ml-4">{{ $message }}</p>
                    @enderror
                </div>

                <!-- PASSWORD -->
                <div class="mb-4 relative">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Password"
                        class="w-full rounded-full border border-gray-300 px-4 py-3 pr-12 text-sm focus:outline-none focus:ring-2 focus:ring-[#17117A]"
                    >

                    <button type="button"
                        onclick="togglePassword('password', this)"
                        class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400"
                    >
                        <!-- EYE ICON -->
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-5 h-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                </div>

                <!-- CONFIRM PASSWORD -->
                <div class="mb-4 relative">
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Konfirmasi password"
                        class="w-full rounded-full border border-gray-300 px-4 py-3 pr-12 text-sm focus:outline-none focus:ring-2 focus:ring-[#17117A]"
                    >

                    <button type="button"
                        onclick="togglePassword('password_confirmation', this)"
                        class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400"
                    >
                        <!-- EYE OFF ICON -->
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-5 h-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.956 9.956 0 012.042-3.362M6.7 6.7A9.956 9.956 0 0112 5c4.478 0 8.268 2.943 9.542 7a9.956 9.956 0 01-4.293 5.163M15 12a3 3 0 00-3-3M3 3l18 18" />
                        </svg>
                    </button>
                </div>

                @error('password')
                    <p class="text-red-500 text-xs mt-1 ml-4">{{ $message }}</p>
                @enderror

                <div class="mb-6 flex items-center gap-2">
                    <input
                        type="checkbox"
                        required
                        class="w-4 h-4 accent-[#17117A]"
                    >
                    <span class="text-sm text-gray-600">
                        Setuju dengan syarat & ketentuan
                    </span>
                </div>

                <button
                    type="submit"
                    class="w-full rounded-full bg-[#17117A] py-3 text-white text-sm font-semibold hover:opacity-90 transition"
                >
                    Daftar
                </button>

                <p class="mt-5 text-center text-sm text-gray-600">
                    Sudah punya akun?
                    <a href="/login" class="text-[#17117A] font-semibold">Masuk</a>
                </p>
            </form>
        </div>

        {{-- RIGHT BANNER --}}
        <div class="hidden md:block relative h-screen">
            <img
                src="{{ asset('images/banner.png') }}"
                alt="banner"
                class="absolute inset-0 w-full h-full object-cover"
            >

            <div class="absolute inset-0 bg-black/40"></div>

            <div class="absolute bottom-16 left-1/2 -translate-x-1/2 text-center text-white flex flex-col items-center gap-4 px-6">
                <img
                    src="{{ asset('images/white_logo.svg') }}"
                    alt="logo"
                    class="w-[70px]"
                >

                <h1 class="text-2xl font-bold leading-tight text-center whitespace-nowrap">
                    Jelajahi Keindahan Bandung<br>
                    Bersama Kembara Bandung
                </h1>
            </div>
        </div>
    </main>
    <script>
        function togglePassword(id, btn) {
            const input = document.getElementById(id);
            const svg = btn.querySelector("svg");

            if (input.type === "password") {
                input.type = "text";

                // 👁 (eye - tanpa garis)
                svg.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                `;
            } else {
                input.type = "password";

                // 👁‍🗨 (eye-off - ada garis)
                svg.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 3l18 18M10.584 10.587A2 2 0 0012 14a2 2 0 001.414-.586M9.88 4.24A10.9 10.9 0 0112 4c5 0 9.27 3.11 11 7.5a11.7 11.7 0 01-3.28 4.68M6.1 6.1A11.6 11.6 0 001 11.5C2.73 15.89 7 19 12 19a10.9 10.9 0 004.04-.76" />
                `;
            }
        }
    </script>
    </body>
</html>