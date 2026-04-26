@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const destinationForm = document.getElementById('destination-form');
        if (!destinationForm) return;

        const checkAiBtn = document.getElementById('check-ai-btn');
        const aiModal = document.getElementById('ai-modal');
        const closeAiModalBtn = document.getElementById('close-ai-modal');
        const closeAiModalXBtn = document.getElementById('close-ai-modal-x');

        const aiStatus = document.getElementById('ai-status');
        const aiScore = document.getElementById('ai-score');
        const aiSummary = document.getElementById('ai-summary');
        const aiDetails = document.getElementById('ai-details');
        const sendDestinationBtn = document.getElementById('send-destination-btn');

        function openAiModal() {
            if (!aiModal) return;

            aiModal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }

        function closeAiModal() {
            if (!aiModal) return;

            aiModal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }

        function fillAiModal(result) {
            if (aiStatus) {
                aiStatus.textContent = result.title || 'Hasil Evaluasi';
            }

            if (aiScore) {
                aiScore.textContent = `Skor: ${result.score ?? 0} / 100`;
            }

            if (aiSummary) {
                aiSummary.textContent = result.summary || '-';
            }

            if (aiDetails) {
                aiDetails.innerHTML = '';

                (result.details || []).forEach(item => {
                    const wrapper = document.createElement('div');

                    wrapper.className = 'flex items-start gap-3';

                    wrapper.innerHTML = `
                        <span class="mt-0.5 text-lg ${item.match ? 'text-green-300' : 'text-red-300'}">
                            ${item.match ? '✔' : '✘'}
                        </span>
                        <div>
                            <p class="font-semibold">
                                ${item.label} → ${item.value ?? '-'}
                            </p>
                            <p class="mt-1 text-sm text-white/80">
                                ${item.note ?? ''}
                            </p>
                        </div>
                    `;

                    aiDetails.appendChild(wrapper);
                });
            }

            if (sendDestinationBtn) {
                if ((result.score ?? 0) < 70) {
                    sendDestinationBtn.disabled = true;
                    sendDestinationBtn.classList.add('opacity-50', 'cursor-not-allowed');
                } else {
                    sendDestinationBtn.disabled = false;
                    sendDestinationBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                }
            }
        }

        async function evaluateAi() {
            const formData = new FormData(destinationForm);

            formData.delete('_method');

            try {
                const response = await fetch("{{ route('destinations.evaluate') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}",
                        'Accept': 'application/json',
                    },
                    body: formData,
                });

                if (response.status === 422) {
                    const errorData = await response.json();
                    console.error(errorData);
                    alert('Data belum valid untuk dievaluasi.');
                    return;
                }

                if (!response.ok) {
                    throw new Error('Gagal mengevaluasi data.');
                }

                const result = await response.json();

                fillAiModal(result);
                openAiModal();
            } catch (error) {
                console.error(error);
                alert('Terjadi kesalahan saat evaluasi AI.');
            }
        }

        if (checkAiBtn) {
            checkAiBtn.addEventListener('click', evaluateAi);
        }

        if (closeAiModalBtn) {
            closeAiModalBtn.addEventListener('click', closeAiModal);
        }

        if (closeAiModalXBtn) {
            closeAiModalXBtn.addEventListener('click', closeAiModal);
        }

        if (aiModal) {
            aiModal.addEventListener('click', function (e) {
                if (e.target === aiModal) {
                    closeAiModal();
                }
            });
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && aiModal && !aiModal.classList.contains('hidden')) {
                closeAiModal();
            }
        });
    });
</script>
@endpush