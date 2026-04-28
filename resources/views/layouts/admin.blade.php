<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Kembara Bandung</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body class="bg-[#F5F7FB]">
<div class="min-h-screen lg:flex">

    {{-- Mobile topbar --}}
    <header class="lg:hidden sticky top-0 z-40 bg-white border-b border-gray-100 px-4 py-3 flex items-center justify-between">
        <img src="{{ asset('images/logo.svg') }}" class="w-[130px]" alt="Kembara Bandung">

        <button onclick="toggleSidebar()" class="w-10 h-10 rounded-xl bg-[#17117A] text-white flex items-center justify-center">
            <i data-lucide="menu" class="w-5 h-5"></i>
        </button>
    </header>

    {{-- Mobile overlay --}}
    <div id="sidebarOverlay"
         onclick="toggleSidebar()"
         class="hidden fixed inset-0 bg-black/40 z-40 lg:hidden">
    </div>

    {{-- Desktop sidebar --}}
    <aside class="hidden lg:flex fixed inset-y-0 left-0 w-[265px] bg-white border-r border-gray-100 flex-col">
        @include('layouts.partials.admin-sidebar')
    </aside>

    {{-- Mobile sidebar --}}
    <aside id="mobileSidebar"
           class="fixed inset-y-0 left-0 z-50 w-[265px] bg-white border-r border-gray-100 flex flex-col transform -translate-x-full transition-transform duration-300 lg:hidden">
        @include('layouts.partials.admin-sidebar')
    </aside>

    {{-- Main --}}
    <main class="flex-1 lg:ml-[265px] px-4 sm:px-6 py-7">
        @yield('content')
    </main>
</div>

<script>
    function toggleSidebar() {
        document.getElementById('mobileSidebar').classList.toggle('-translate-x-full');
        document.getElementById('sidebarOverlay').classList.toggle('hidden');
        lucide.createIcons();
    }

    lucide.createIcons();
</script>
</body>
</html>