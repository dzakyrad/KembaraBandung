<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Kembara Bandung</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-white">

<main class="min-h-screen grid grid-cols-1 md:grid-cols-2">

    {{-- LEFT FORM --}}
    <div class="flex items-center justify-center bg-white px-8">
        <form method="POST" action="/login" class="w-full max-w-md text-black">
            @csrf

            <div class="text-center mb-8">
                <h2 class="text-[36px] font-bold">Masuk</h2>
                <p class="text-gray-500 text-sm mt-2">
                    Masuk untuk melanjutkan perjalanan Anda
                </p>
            </div>

            @if ($errors->any())
                <div class="mb-4 rounded-xl bg-red-100 border border-red-300 p-3 text-sm text-red-700">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="mb-4">
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Email"
                    class="w-full rounded-full border border-gray-300 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#17117A]"
                >
            </div>

            <div class="mb-4 relative">
                <input
                    type="password"
                    name="password"
                    id="password"
                    placeholder="Password"
                    class="w-full rounded-full border border-gray-300 px-4 py-3 pr-12 text-sm focus:outline-none focus:ring-2 focus:ring-[#17117A]"
                >

                <button type="button"
                    onclick="togglePassword('password', this)"
                    class="absolute right-5 top-1/2 -translate-y-1/2 text-gray-400"
                >
                    {{-- default hidden = eye-off --}}
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 3l18 18M10.584 10.587A2 2 0 0012 14a2 2 0 001.414-.586M9.88 4.24A10.9 10.9 0 0112 4c5 0 9.27 3.11 11 7.5a11.7 11.7 0 01-3.28 4.68M6.1 6.1A11.6 11.6 0 001 11.5C2.73 15.89 7 19 12 19a10.9 10.9 0 004.04-.76" />
                    </svg>
                </button>
            </div>

            <div class="mb-6 flex items-center justify-between text-sm">
                <label class="flex items-center gap-2 text-gray-600">
                    <input
                        type="checkbox"
                        name="remember"
                        class="w-4 h-4 accent-[#17117A]"
                    >
                    Ingat saya
                </label>

                <a href="#" class="text-[#17117A] font-semibold">
                    Lupa password?
                </a>
            </div>

            <button
                type="submit"
                class="w-full rounded-full bg-[#17117A] py-3 text-white text-sm font-semibold hover:opacity-90 transition"
            >
                Masuk
            </button>

            <p class="mt-5 text-center text-sm text-gray-600">
                Belum punya akun?
                <a href="/register" class="text-[#17117A] font-semibold">Daftar</a>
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

        svg.innerHTML = `
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
        `;
    } else {
        input.type = "password";

        svg.innerHTML = `
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M3 3l18 18M10.584 10.587A2 2 0 0012 14a2 2 0 001.414-.586M9.88 4.24A10.9 10.9 0 0112 4c5 0 9.27 3.11 11 7.5a11.7 11.7 0 01-3.28 4.68M6.1 6.1A11.6 11.6 0 001 11.5C2.73 15.89 7 19 12 19a10.9 10.9 0 004.04-.76" />
        `;
    }
}
</script>

</body>
</html>