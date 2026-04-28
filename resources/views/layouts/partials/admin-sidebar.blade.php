<div class="h-[96px] flex items-center px-8 border-b border-gray-100 shrink-0">
    <img src="{{ asset('images/logo.svg') }}" class="w-[150px]">
</div>

<nav class="flex-1 overflow-y-auto px-4 py-6 space-y-3 text-[15px] font-semibold">
    <a href="/admin/dashboard" class="flex items-center gap-3 px-5 py-3 rounded-xl">
        <i data-lucide="layout-grid" class="w-[18px] h-[18px]"></i>
        Dashboard
    </a>

    <a href="/admin/kelola-wisata" class="flex items-center gap-3 px-5 py-3 rounded-xl">
        <i data-lucide="map-pin" class="w-[18px] h-[18px]"></i>
        Manajemen Wisata
    </a>

    <a href="/admin/kelola-pengguna" class="flex items-center gap-3 px-5 py-3 rounded-xl">
        <i data-lucide="users" class="w-[18px] h-[18px]"></i>
        Kelola Pengguna
    </a>

    <a href="/admin/ai-insight" class="flex items-center gap-3 px-5 py-3 rounded-xl">
        <i data-lucide="sparkles" class="w-[18px] h-[18px]"></i>
        AI Insight
    </a>
</nav>

<div class="shrink-0 px-4 pb-4 border-t border-gray-100 pt-4">
    <div class="bg-[#F8F9FD] rounded-2xl px-4 py-3 flex items-center gap-3">
        <div class="w-9 h-9 bg-[#17117A] text-white flex items-center justify-center rounded-full text-xs font-bold">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>
        <div>
            <p class="text-sm font-bold">{{ auth()->user()->name }}</p>
            <p class="text-xs text-gray-400">{{ auth()->user()->email }}</p>
        </div>
    </div>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="mt-4 flex items-center gap-2 text-red-500 text-sm font-medium">
            <i data-lucide="log-out" class="w-4 h-4"></i>
            Keluar
        </button>
    </form>
</div>