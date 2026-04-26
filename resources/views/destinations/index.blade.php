@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
@endpush

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800">
            <div class="text-3xl font-extrabold text-[#285260] mb-2 color-blue-600">
                Kelola Wisata<br>
            </div>
            <div class="text-lg text-[#285260]">
                Kelola Destinasi Wisata Anda Dari 1 Tempat.
            </div>
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <!-- 1. MAP -->
            <div class="bg-white rounded-xl shadow p-4">
                <div id="map" class="w-full h-80 rounded-lg"></div>
            </div>

            <!-- 2. LIST DESTINASI -->
             @forelse ($destinations as $destination)
                <div class="bg-white rounded-xl shadow p-4 flex gap-4 items-stretch">

                    <!-- IMAGE -->
                    @php
                        $image = $destination->images->firstWhere('is_primary', true) ?? $destination->images->first();
                    @endphp

                    <div class="w-48 h-40 flex-shrink-0">
                        @if ($image)
                            <img
                                src="{{ asset('storage/' . $image->image_path) }}"
                                class="w-full h-full object-cover rounded-lg"
                                alt="{{ $destination->name }}"
                            />
                        @else
                            <img
                                src="{{ asset('images/sample.jpg') }}"
                                class="w-full h-full object-cover rounded-lg"
                                alt="Sample image"
                            />
                        @endif
                    </div>

                    <!-- INFO -->
                    <div class="flex-1">
                        <h3 class="text-lg font-semibold text-[#285260]">
                            {{ $destination->name }}
                        </h3>

                        <p class="text-sm text-gray-600 mt-1">
                            {{ $destination->description }}
                        </p>

                        <div class="mt-3 text-sm space-y-1">
                            @if ($destination->address)
                                <p><b>Address:</b> {{ $destination->address }}</p>
                            @endif

                            @if ($destination->contact)
                                <p><b>Contact:</b> {{ $destination->contact }}</p>
                            @endif
                        </div>
                    </div>


                    <!-- ANALISIS -->
                    <div class="w-60 bg-[#285260] text-white rounded-lg p-4">
                        <h4 class="font-semibold mb-2">Analisis Sistem</h4>

                        <ul class="text-sm space-y-1">
                            <li>✔ Nama Wisata</li>
                            <li>✔ Deskripsi</li>
                            <li>✔ Kategori</li>
                        </ul>

                        <div class="bg-white text-[#285260] text-sm rounded-md p-2 mt-3">
                            Semua Data Konsisten
                        </div>

                        <div class="flex gap-2 mt-3">
                            <a href="{{ route('destinations.edit', $destination->id) }}"
                            class="bg-orange-500 px-3 py-1 rounded text-sm text-white inline-block">
                                Edit
                            </a>

                            <button class="bg-white text-[#285260] px-3 py-1 rounded text-sm">
                                Detail
                            </button>

                            <form action="{{ route('destinations.destroy', $destination->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus destinasi ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 px-3 py-1 rounded text-sm text-white">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>

                </div>

                @empty
                <div class="text-center text-gray-500 py-10">
                    Belum ada destinasi wisata yang ditambahkan. Silakan tambahkan destinasi wisata baru.
                </div>
                @endforelse

        </div>
    </div>

@push('scripts')
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script src="https://unpkg.com/@turf/turf@6/turf.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', async function () {
        const destinations = @json($mapDestinations);

        const map = L.map('map').setView([-6.9175, 107.6191], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        const bounds = [];

        async function loadBandungRayaBoundary() {
            try {
                const response = await fetch('/geojson/Jabar_By_Kab.geojson');

                if (!response.ok) {
                    throw new Error('Gagal memuat geojson Bandung Raya.');
                }

                const data = await response.json();

                const filteredFeatures = data.features.filter(feature => {
                    const props = feature?.properties || {};
                    const regionName = (
                        props.NAME_2 ||
                        props.name_2 ||
                        props.WADMKK ||
                        props.wadmkk ||
                        props.KAB_KOTA ||
                        props.kab_kota ||
                        props.REGENCY ||
                        props.regency ||
                        props.nama ||
                        props.NAMA ||
                        props.kabkot ||
                        props.KABKOT ||
                        ''
                    ).toString().toUpperCase().trim();

                    const allowedRegions = [
                        'KOTA BANDUNG',
                        'KOTA CIMAHI',
                        'BANDUNG',
                        'BANDUNG BARAT'
                    ];

                    return allowedRegions.includes(regionName);
                });

                if (filteredFeatures.length === 0) {
                    return null;
                }

                let mergedFeature = filteredFeatures[0];

                for (let i = 1; i < filteredFeatures.length; i++) {
                    try {
                        mergedFeature = turf.union(mergedFeature, filteredFeatures[i]);
                    } catch (error) {
                        console.error('Gagal menggabungkan polygon:', error);
                    }
                }

                const boundaryLayer = L.geoJSON(mergedFeature, {
                    style: {
                        color: '#285260',
                        weight: 3,
                        opacity: 0.9,
                        fillColor: '#285260',
                        fillOpacity: 0.03
                    }
                }).addTo(map);

                return boundaryLayer;
            } catch (error) {
                console.error('Boundary error:', error);
                return null;
            }
        }

        const boundaryLayer = await loadBandungRayaBoundary();

        destinations.forEach(destination => {
            if (!destination.latitude || !destination.longitude) return;

            const marker = L.marker([destination.latitude, destination.longitude]).addTo(map);

            marker.bindPopup(`
                <div style="min-width: 180px;">
                    <h3 style="font-weight: 700; margin-bottom: 6px;">
                        ${destination.name}
                    </h3>
                    <p style="margin: 0; font-size: 13px;">
                        ${destination.address ?? '-'}
                    </p>
                </div>
            `);

            bounds.push([destination.latitude, destination.longitude]);
        });

        if (bounds.length > 0) {
            map.fitBounds(bounds, { padding: [30, 30] });
        } else if (boundaryLayer) {
            map.fitBounds(boundaryLayer.getBounds(), { padding: [30, 30] });
        }

        setTimeout(() => {
            map.invalidateSize();
        }, 200);

        window.addEventListener('resize', function () {
            map.invalidateSize();
        });
    });
</script>
@endpush
</x-app-layout>