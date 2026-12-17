<!-- MODAL CONFIRM DELETE -->
<div id="confirm-modal"
     role="dialog"
     aria-modal="true"
     aria-labelledby="modal-title"
     aria-describedby="modal-message"
     class="fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div id="confirm-overlay" class="absolute inset-0 bg-black/80"></div>

    <div class="relative bg-surface border border-white/15 rounded-card w-full max-w-sm p-6 shadow-2xl">
        <div class="flex items-start gap-3 mb-4">
            <div class="shrink-0 w-10 h-10 rounded-control bg-red-500/15 border border-red-500/30 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-5 h-5 text-red-400" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z"/>
                </svg>
            </div>
            <div>
                <h3 class="font-medium text-white" id="modal-title">Konfirmasi tindakan</h3>
                <p class="text-sm text-white/65 mt-1" id="modal-message">Apakah Anda yakin ingin melanjutkan tindakan ini?</p>
            </div>
        </div>

        <div class="flex justify-end gap-2 mt-6">
            <button
                type="button"
                id="confirm-cancel"
                class="min-h-[44px] text-sm text-white/75 border border-white/20 px-4 py-2 rounded-control hover:bg-white/5 hover:text-white transition-colors"
            >
                Batal
            </button>
            <button
                type="button"
                id="confirm-delete"
                class="min-h-[44px] text-sm font-medium text-white bg-red-600 px-4 py-2 rounded-control hover:bg-red-500 transition-colors"
            >
                Ya, Lanjutkan
            </button>
        </div>
    </div>
</div>
