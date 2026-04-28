@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <span class="text-[#17117A]">▦</span>
                Dashboard
            </h1>
            <p class="text-gray-500 text-sm mt-1">
                Hai {{ auth()->user()->name ?? 'Guest' }}, Lihat statistik Kembara Bandung!
            </p>
        </div>

        <div class="flex items-center gap-3">
            <div class="text-right hidden sm:block">
                <p class="text-sm font-semibold text-gray-800">
                    {{ auth()->user()->name ?? 'Guest' }}
                </p>
                <p class="text-xs text-gray-400">
                    {{ auth()->user()->role ?? 'User' }}
                </p>
            </div>

            <div class="w-10 h-10 rounded-full bg-[#17117A] flex items-center justify-center text-white font-bold text-sm">
                {{ strtoupper(substr(auth()->user()->name ?? 'G', 0, 1)) }}
            </div>
        </div>
    </div>
    
    {{-- Stats --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl p-5 shadow-sm">
            <div class="w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center mb-3 text-red-500">
                ⌖
            </div>
            <p class="text-3xl font-bold text-gray-800">9,812</p>
            <p class="text-sm text-gray-500 mt-1">Wisata Terdaftar</p>
            <p class="text-xs text-green-500 mt-2 flex items-center gap-1">
                ↗ +50 kali lebih banyak minggu ini
            </p>
        </div>

        <div class="bg-white rounded-2xl p-5 shadow-sm">
            <div class="w-10 h-10 rounded-xl bg-orange-50 flex items-center justify-center mb-3 text-orange-500">
                ▦
            </div>
            <p class="text-3xl font-bold text-gray-800">12</p>
            <p class="text-sm text-gray-500 mt-1">Total Kategori Wisata</p>
        </div>

        <div class="bg-white rounded-2xl p-5 shadow-sm">
            <div class="w-10 h-10 rounded-xl bg-green-50 flex items-center justify-center mb-3 text-green-500">
                👥
            </div>
            <p class="text-3xl font-bold text-gray-800">5,760</p>
            <p class="text-sm text-gray-500 mt-1">Pengguna</p>
            <p class="text-xs text-green-500 mt-2 flex items-center gap-1">
                ↗ +50 kali lebih banyak minggu ini
            </p>
        </div>
    </div>

    {{-- Charts --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <div class="bg-white rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-bold text-gray-800">Statistik Kunjungan</h2>
                <select class="text-sm border border-gray-200 rounded-lg px-3 py-1.5 text-gray-600 focus:outline-none">
                    <option>6 Bulan Terakhir</option>
                    <option>3 Bulan Terakhir</option>
                    <option>1 Tahun Terakhir</option>
                </select>
            </div>
            <canvas id="visitChart" height="110"></canvas>
        </div>

        <div class="bg-white rounded-2xl p-5 shadow-sm">
            <h2 class="font-bold text-gray-800 mb-4">Kategori Wisata</h2>

            <div class="flex items-center gap-4">
                <div class="w-[55%]">
                    <canvas id="categoryChart"></canvas>
                </div>

                <div class="space-y-2 flex-1">
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-full bg-[#F59E0B]"></div>
                        <span class="text-xs text-gray-600">40% Wisata Alam</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-full bg-[#10B981]"></div>
                        <span class="text-xs text-gray-600">20% Wisata Kuliner</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-full bg-[#EF4444]"></div>
                        <span class="text-xs text-gray-600">20% Wisata Edukasi</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-full bg-[#8B5CF6]"></div>
                        <span class="text-xs text-gray-600">20% Wisata Hiburan</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Top Wisata --}}
    <div class="bg-white rounded-2xl p-5 shadow-sm">
        <h2 class="font-bold text-gray-800 mb-4">Tempat Paling Banyak Dikunjungi</h2>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="flex items-center gap-3 p-3 rounded-xl bg-gray-50">
                <div class="w-14 h-14 rounded-xl bg-gray-200 overflow-hidden flex-shrink-0">
                    <img src="{{ asset('images/kawah_putih.png') }}" class="w-full h-full object-cover" alt="Kawah Putih">
                </div>
                <div>
                    <p class="text-sm font-semibold text-gray-800">Kawah Putih</p>
                    <p class="text-xs text-gray-500 mt-0.5">👥 3.000 Pengunjung harian</p>
                </div>
            </div>

            <div class="flex items-center gap-3 p-3 rounded-xl bg-gray-50">
                <div class="w-14 h-14 rounded-xl bg-gray-200 overflow-hidden flex-shrink-0">
                    <img src="{{ asset('images/farmhouse.png') }}" class="w-full h-full object-cover" alt="Farm House">
                </div>
                <div>
                    <p class="text-sm font-semibold text-gray-800">Farm House Lembang</p>
                    <p class="text-xs text-gray-500 mt-0.5">👥 2.000 Pengunjung harian</p>
                </div>
            </div>

            <div class="flex items-center gap-3 p-3 rounded-xl bg-gray-50">
                <div class="w-14 h-14 rounded-xl bg-gray-200 overflow-hidden flex-shrink-0">
                    <img src="{{ asset('images/orchid.png') }}" class="w-full h-full object-cover" alt="Orchid Forest">
                </div>
                <div>
                    <p class="text-sm font-semibold text-gray-800">Orchid Forest</p>
                    <p class="text-xs text-gray-500 mt-0.5">👥 1.500 Pengunjung harian</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    new Chart(document.getElementById('visitChart'), {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
            datasets: [{
                data: [3000, 4000, 5200, 2400, 3600, 4100],
                backgroundColor: '#3B4FD8',
                borderRadius: 6,
                barThickness: 32,
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false }, border: { display: false } },
                y: { grid: { display: false }, border: { display: false } }
            }
        }
    });

    new Chart(document.getElementById('categoryChart'), {
        type: 'doughnut',
        data: {
            labels: ['Wisata Alam', 'Wisata Kuliner', 'Wisata Edukasi', 'Wisata Hiburan'],
            datasets: [{
                data: [40, 20, 20, 20],
                backgroundColor: ['#F59E0B', '#10B981', '#EF4444', '#8B5CF6'],
                borderWidth: 4,
                borderColor: '#ffffff',
            }]
        },
        options: {
            cutout: '60%',
            plugins: { legend: { display: false } }
        }
    });
</script>
@endsection