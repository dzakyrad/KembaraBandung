@include('destinations._leaflet-assets')

<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-3xl font-extrabold text-[#285260] mb-2">
                Edit Wisata
            </h2>
            <p class="text-lg text-[#285260]">
                Perbarui data destinasi wisata Anda!
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <form id="destination-form"
                action="{{ route('destinations.update', $destination->id) }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf
                @method('PUT')

                @include('destinations._form')
            </form>
        </div>
    </div>

    @include('destinations._destination-map-script')
    @include('destinations._destination-ai-script')
</x-app-layout>