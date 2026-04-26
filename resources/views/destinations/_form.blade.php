<!-- KOTAK BESAR LUAR -->
                <div class="bg-[#285260] rounded-[28px] p-4 md:p-5">
                    <div class="flex flex-col lg:flex-row gap-4 items-stretch">

                        <!-- KIRI -->
                        <div class="w-full lg:w-[54%]">
                            <div class="h-full rounded-[24px] bg-transparent p-1 flex flex-col gap-4">

                                <div class="flex flex-col md:flex-row gap-3">
                                    <!-- Nama Wisata -->
                                    <div class="w-full md:flex-1">
                                        <input
                                            type="text"
                                            name="name"
                                            value="{{ old('name', $destination->name ?? '') }}"
                                            placeholder="Nama Wisata"
                                            class="w-full rounded-2xl border-0 bg-white px-5 py-4 text-[#285260] placeholder:text-[#285260] focus:ring-2 focus:ring-[#285260]"
                                        >
                                        @error('name')
                                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- Kategori -->
                                    <div class="w-full md:w-[220px]">
                                        <select
                                            name="category_id"
                                            class="w-full rounded-2xl border-0 bg-white px-5 py-4 text-[#285260] focus:ring-2 focus:ring-[#285260]"
                                        >
                                            <option value="">Kategori</option>

                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}"
                                                    @selected(old('category_id', $destination->category_id ?? '') == $category->id)>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>

                                        @error('category_id')
                                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Deskripsi -->
                                <div>
                                    <textarea
                                        name="description"
                                        rows="8"
                                        placeholder="Deskripsi"
                                        class="w-full rounded-2xl border-0 bg-white px-5 py-4 text-[#285260] placeholder:text-[#285260] focus:ring-2 focus:ring-[#285260] resize-none"
                                    >{{ old('description', $destination->description ?? '') }}</textarea>

                                    @error('description')
                                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                 <!-- kontak -->
                                <div class="mt-3">
                                    <input
                                        type="text"
                                        name="contact"
                                        id="contact"
                                        value="{{ old('contact', $destination->contact ?? '') }}"
                                        placeholder="Kontak"
                                        class="w-full rounded-2xl border-0 px-5 py-4 text-[#285260] placeholder:text-[#285260] "
                                    >

                                    @error('contact')
                                        <p class="text-sm text-red-300 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Alamat -->
                                <div>
                                    <div class="relative">
                                        <input
                                            type="text"
                                            id="address"
                                            name="address"
                                            value="{{ old('address', $destination->address ?? '') }}"
                                            placeholder="Alamat"
                                            class="w-full rounded-2xl border-0 bg-white px-5 py-4 pr-14 text-[#285260] placeholder:text-[#285260] focus:ring-2 focus:ring-[#285260]"
                                        >

                                        <button
                                            type="button"
                                            id="search-address-btn"
                                            class="absolute right-3 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-[#EAEAEA] text-[#285260] flex items-center justify-center text-lg"
                                        >
                                            ...
                                        </button>
                                    </div>

                                    @error('address')
                                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                    @enderror

                                    <div id="area-warning" class="hidden mt-2 rounded-xl bg-[#FFF3CD] px-4 py-3 text-sm text-[#856404]">
                                        Lokasi yang dipilih berada di luar area Bandung Raya.
                                    </div>
                                </div>

                                <!-- Upload -->
                                <div>
                                    <label class="block text-sm font-semibold text-[#FFFFFF] mb-2">
                                        Upload Gambar
                                    </label>
                                    <input
                                        type="file"
                                        name="images[]"
                                        multiple
                                        class="block w-full text-sm text-[#285260]
                                               file:mr-4 file:rounded-xl file:border-0
                                               file:bg-white file:px-4 file:py-2
                                               file:text-[#285260] file:font-medium"
                                    >
                                    <p class="mt-2 text-sm text-[#FFFFFF]">
                                        Gambar pertama akan dijadikan cover wisata.
                                    </p>
                                    @error('images')
                                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                    @enderror
                                    @error('images.*')
                                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <input type="hidden" id="latitude" name="latitude"
                                    value="{{ old('latitude', $destination->latitude ?? '') }}">

                                <input type="hidden" id="longitude" name="longitude"
                                    value="{{ old('longitude', $destination->longitude ?? '') }}">
                                <input type="hidden" name="status" value="draft">

                                <!-- Tombol -->
                                <div class="flex justify-end gap-4 pt-6 mt-auto">
                                    <button
                                        id="check-ai-btn"
                                        type="button"
                                        class="min-w-[120px] rounded-2xl bg-[#F09A43] px-6 py-3 text-white font-semibold shadow-sm hover:opacity-90"
                                    >
                                        Check
                                    </button>

                                    <a
                                        href="{{ route('destinations.index') }}"
                                        class="min-w-[120px] rounded-2xl bg-[#C45A5A] px-6 py-3 text-center text-white font-semibold shadow-sm hover:opacity-90"
                                    >
                                        Cancel
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- KANAN -->
                        <div class="w-full lg:w-[46%]">
                            <div class="rounded-[24px] bg-white p-3 h-[540px] lg:h-full">
                                <div class="w-full h-full overflow-hidden rounded-[20px] bg-[#F3F3F3]">
                                    <div id="map" class="w-full h-full min-h-[514px]"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            <x-ai-evaluation-modal />