@include('destinations._leaflet-assets')

<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-3xl font-extrabold text-[#285260] mb-2">
                Tambah Wisata
            </h2>
            <p class="text-lg text-[#285260]">
                Silahkan isi Data Wisata Anda!
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <form id="destination-form"
                action="{{ route('destinations.store') }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf

                @include('destinations._form')
            </form>
        </div>
    </div>

    @include('destinations._destination-map-script')
    @include('destinations._destination-ai-script')
</x-app-layout>