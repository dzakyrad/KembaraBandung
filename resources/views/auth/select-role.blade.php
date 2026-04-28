<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>Pilih Peran - Kembara Bandung</title>
        @vite('resources/css/app.css')
    </head>
    <body class="bg-white">

    <main class="min-h-screen grid grid-cols-1 md:grid-cols-2">

        {{-- LEFT = FORM --}}
        <div class="flex items-center justify-center bg-white px-8">
            <div class="w-full max-w-md text-black">

                {{-- Logo mobile only --}}
                <div class="flex justify-center mb-6 md:hidden">
                    <img src="{{ asset('images/logo.svg') }}" alt="logo" class="w-[70px]">
                </div>

                <div class="text-center mb-8">
                    <h2 class="text-[36px] font-bold">Pilih Peran Anda</h2>
                    <p class="text-gray-500 text-sm mt-2">
                        Pilih peran untuk melanjutkan ke halaman yang sesuai
                    </p>
                </div>

                @if ($errors->any())
                    <div class="mb-4 rounded-xl bg-red-100 border border-red-300 p-3 text-sm text-red-700">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="/select-role" id="roleForm">
                    @csrf

                    <input type="hidden" name="role" id="roleInput">

                    <div class="flex flex-col gap-4">
                        {{-- WISATAWAN --}}
                        <button
                            type="button"
                            onclick="selectRole('WISATAWAN', this)"
                            data-role="WISATAWAN"
                            class="role-btn w-full rounded-full py-3 text-white text-sm font-semibold transition flex items-center justify-center gap-3 border-2 bg-[#17117A] border-transparent hover:bg-blue-700"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg"
                                width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                            Wisatawan
                        </button>

                        {{-- PENGELOLA --}}
                        <button
                            type="button"
                            onclick="selectRole('PENGELOLA', this)"
                            data-role="PENGELOLA"
                            class="role-btn w-full rounded-full py-3 text-white text-sm font-semibold transition flex items-center justify-center gap-3 border-2 bg-emerald-600 border-transparent hover:bg-emerald-700"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg"
                                width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <rect width="18" height="18" x="3" y="3" rx="2"/>
                                <path d="M3 9h18"/>
                                <path d="M9 21V9"/>
                            </svg>
                            Pengelola Wisata
                        </button>
                    </div>

                    <button
                        type="submit"
                        id="confirmBtn"
                        disabled
                        class="w-full rounded-full py-3 text-white text-sm font-semibold transition mt-6 bg-gray-400 cursor-not-allowed"
                    >
                        Pilih Peran Ini
                    </button>
                </form>

                <p class="mt-4 text-center text-sm text-gray-600">
                    Pilih peran sesuai dengan kebutuhan Anda
                </p>

            </div>
        </div>

        {{-- RIGHT = BANNER --}}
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
        function selectRole(role, button) {
            const roleInput = document.getElementById('roleInput');
            const confirmBtn = document.getElementById('confirmBtn');
            const buttons = document.querySelectorAll('.role-btn');

            roleInput.value = role;

            buttons.forEach(btn => {
                btn.classList.remove('border-blue-900', 'border-emerald-900', 'scale-[1.02]');
                btn.classList.add('border-transparent');
            });

            button.classList.remove('border-transparent');
            button.classList.add('scale-[1.02]');

            if (role === 'WISATAWAN') {
                button.classList.add('border-blue-900');
            }

            if (role === 'PENGELOLA') {
                button.classList.add('border-emerald-900');
            }

            confirmBtn.disabled = false;
            confirmBtn.classList.remove('bg-gray-400', 'cursor-not-allowed');
            confirmBtn.classList.add('bg-gray-800', 'hover:bg-gray-900');
        }
    </script>

    </body>
</html>