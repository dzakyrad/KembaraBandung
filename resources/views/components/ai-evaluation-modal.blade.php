<div id="ai-modal" class="fixed inset-0 z-[9999] hidden bg-black/40">
    <div class="flex min-h-screen items-center justify-center p-4">
        <div class="w-full max-w-5xl overflow-hidden rounded-[28px] bg-white shadow-2xl">
            <div class="flex flex-col md:flex-row">
                
                <!-- KIRI -->
                <div class="w-full md:w-[58%] bg-[#285260] px-8 py-8 text-white">
                    <h2 class="mb-6 text-2xl font-bold">Hasil Analisis Sistem</h2>

                    <div id="ai-details" class="space-y-5">
                        <!-- isi dari JS -->
                    </div>
                </div>

                <!-- KANAN -->
                <div class="relative w-full md:w-[42%] bg-white px-8 py-8 text-center">
                    <button
                        type="button"
                        id="close-ai-modal-x"
                        class="absolute right-5 top-4 text-xl text-gray-500 hover:text-gray-700"
                    >
                        &times;
                    </button>

                    <div
                        id="ai-icon"
                        class="mx-auto mb-5 flex h-20 w-20 items-center justify-center rounded-full bg-[#285260] text-4xl text-white"
                    >
                        !
                    </div>

                    <h3 id="ai-status" class="text-[34px] font-bold text-[#F09A43]">
                        Perlu Perbaikan
                    </h3>

                    <p id="ai-score" class="mt-3 text-xl font-semibold text-[#285260]">
                        Skor: 60 / 100
                    </p>

                    <div
                        id="ai-summary"
                        class="mx-auto mt-8 max-w-[360px] rounded-[20px] bg-[#285260] px-6 py-5 text-lg leading-relaxed text-white"
                    >
                        Deskripsi masih belum sepenuhnya sesuai dengan kategori wisata yang dipilih.
                    </div>

                    <div class="mt-8 flex flex-wrap justify-center gap-4">
                        <button
                            type="submit"
                            form="destination-form"
                            id="send-destination-btn"
                            class="min-w-[150px] rounded-[18px] bg-[#EDC08B] px-8 py-4 text-xl font-semibold text-white hover:opacity-90"
                        >
                            Send
                        </button>

                        <button
                            type="button"
                            id="close-ai-modal"
                            class="min-w-[150px] rounded-[18px] bg-[#CB5D5D] px-8 py-4 text-xl font-semibold text-white hover:opacity-90"
                        >
                            Perbaiki
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>