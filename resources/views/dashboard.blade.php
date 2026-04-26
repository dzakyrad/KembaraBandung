<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800">
            <div class="text-3xl font-extrabold text-[#285260] mb-2 color-blue-600">
                Selamat Datang, {{ Auth::user()->name }}!<br>
            </div>
            <div class="text-lg text-[#285260]">
                Kelola Destinasi Wisata Anda Dari 1 Tempat.
            </div>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
