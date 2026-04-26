@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const mapElement = document.getElementById('map');
        if (!mapElement) return;

        const latInput = document.getElementById('latitude');
        const lngInput = document.getElementById('longitude');
        const addressInput = document.getElementById('address');
        const searchAddressBtn = document.getElementById('search-address-btn');
        const areaWarning = document.getElementById('area-warning');

        const map = L.map('map').setView([-6.9175, 107.6191], 10);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        let marker = null;
        let bandungRayaGeoJson = null;
        let bandungRayaLayer = null;

        function showAreaWarning() {
            if (areaWarning) {
                areaWarning.classList.remove('hidden');
            }
        }

        function hideAreaWarning() {
            if (areaWarning) {
                areaWarning.classList.add('hidden');
            }
        }

        function getRegionName(feature) {
            const props = feature?.properties || {};

            return (
                props.KABKOT ||
                props.KAB_KOTA ||
                props.WADMKK ||
                props.wadmkk ||
                props.NAME_2 ||
                props.name_2 ||
                props.nama ||
                props.NAMA ||
                ''
            ).toString().toUpperCase().trim();
        }

        function isBandungRayaRegion(feature) {
            const allowedRegions = [
                'BANDUNG',
                'BANDUNG BARAT',
                'KOTA BANDUNG',
                'KOTA CIMAHI'
            ];

            return allowedRegions.includes(getRegionName(feature));
        }

        function isPointInsideBandungRaya(lat, lng) {
            if (!bandungRayaGeoJson || !bandungRayaGeoJson.features.length) {
                return true;
            }

            const point = turf.point([lng, lat]);

            return bandungRayaGeoJson.features.some(feature => {
                try {
                    return turf.booleanPointInPolygon(point, feature);
                } catch (error) {
                    console.error('Gagal mengecek polygon:', error, feature);
                    return false;
                }
            });
        }

        function validateSelectedPoint(lat, lng) {
            const inside = isPointInsideBandungRaya(lat, lng);

            if (inside) {
                hideAreaWarning();
            } else {
                showAreaWarning();
            }

            return inside;
        }

        function setMarkerAndInputs(lat, lng) {
            if (latInput) latInput.value = Number(lat).toFixed(7);
            if (lngInput) lngInput.value = Number(lng).toFixed(7);

            if (marker) {
                marker.setLatLng([lat, lng]);
            } else {
                marker = L.marker([lat, lng]).addTo(map);
            }

            map.setView([lat, lng], 14);
            validateSelectedPoint(lat, lng);
        }

        async function loadBandungRayaGeoJson() {
            try {
                const response = await fetch('/geojson/Jabar_By_Kab.geojson');

                if (!response.ok) {
                    throw new Error('File geojson gagal dimuat.');
                }

                const data = await response.json();

                if (!data.features || !Array.isArray(data.features)) {
                    throw new Error('Format geojson tidak valid.');
                }

                const filteredFeatures = data.features.filter(isBandungRayaRegion);

                // ✅ tetap simpan untuk VALIDASI
                bandungRayaGeoJson = {
                    type: 'FeatureCollection',
                    features: filteredFeatures
                };

                // ✅ gabungkan semua polygon jadi satu
                let mergedFeature = filteredFeatures[0];

                for (let i = 1; i < filteredFeatures.length; i++) {
                    try {
                        mergedFeature = turf.union(mergedFeature, filteredFeatures[i]);
                    } catch (error) {
                        console.error('Gagal menggabungkan polygon:', error);
                    }
                }

                // ✅ render HASIL GABUNGAN, bukan per feature
                bandungRayaLayer = L.geoJSON(mergedFeature, {
                    style: {
                        color: '#285260',
                        weight: 3,
                        fillColor: '#285260',
                        fillOpacity: 0.03
                    }
                }).addTo(map);

                if (filteredFeatures.length > 0) {
                    map.fitBounds(bandungRayaLayer.getBounds(), {
                        padding: [20, 20]
                    });
                }

                if (latInput?.value && lngInput?.value) {
                    setMarkerAndInputs(parseFloat(latInput.value), parseFloat(lngInput.value));
                }

            } catch (error) {
                console.error('Gagal memuat geojson Bandung Raya:', error);
                alert('Gagal memuat batas Bandung Raya.');
            }
        }

        async function searchAddress() {
            const address = addressInput?.value.trim();

            if (!address) {
                alert('Silahkan isi alamat terlebih dahulu.');
                return;
            }

            try {
                const response = await fetch(
                    `https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(address)}`
                );

                if (!response.ok) {
                    throw new Error('Gagal mencari alamat.');
                }

                const data = await response.json();

                if (!data || data.length === 0) {
                    alert('Alamat tidak ditemukan.');
                    return;
                }

                const result = data[0];
                const lat = parseFloat(result.lat);
                const lng = parseFloat(result.lon);

                if (addressInput) {
                    addressInput.value = result.display_name;
                }

                setMarkerAndInputs(lat, lng);
            } catch (error) {
                console.error('Gagal mencari alamat:', error);
                alert('Terjadi kesalahan saat mencari alamat.');
            }
        }

        map.on('click', function (e) {
            setMarkerAndInputs(e.latlng.lat, e.latlng.lng);
        });

        if (searchAddressBtn) {
            searchAddressBtn.addEventListener('click', searchAddress);
        }

        setTimeout(function () {
            map.invalidateSize();
        }, 200);

        window.addEventListener('resize', function () {
            map.invalidateSize();
        });

        loadBandungRayaGeoJson();
    });
</script>
@endpush