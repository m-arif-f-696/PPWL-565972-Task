<script>
  (() => {
    const modal = document.getElementById('confirm-modal');
    if (!modal) return;

    const overlay = document.getElementById('confirm-overlay');
    const cancelBtn = document.getElementById('confirm-cancel');
    const confirmBtn = document.getElementById('confirm-delete');
    const title = document.getElementById('modal-title');
    const message = document.getElementById('modal-message');
    let pendingForm = null;
    let lastFocused = null;

    const open = (form) => {
      pendingForm = form;
      lastFocused = document.activeElement;
      title.textContent = form.dataset.confirmTitle || 'Konfirmasi';
      message.textContent = form.dataset.confirmMessage || 'Apakah Anda yakin ingin melanjutkan?';
      modal.classList.remove('hidden');
      modal.classList.add('flex');
      if (cancelBtn) cancelBtn.focus();
    };

    const close = () => {
      pendingForm = null;
      modal.classList.add('hidden');
      modal.classList.remove('flex');
      if (lastFocused && typeof lastFocused.focus === 'function') {
        lastFocused.focus();
      }
    };

    document.querySelectorAll('[data-confirm-modal]').forEach((form) => {
      form.addEventListener('submit', (e) => {
        e.preventDefault();
        open(form);
      });
    });

    if (cancelBtn) cancelBtn.addEventListener('click', close);
    if (overlay) overlay.addEventListener('click', close);
    if (confirmBtn) confirmBtn.addEventListener('click', () => (pendingForm ? pendingForm.submit() : close()));

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
        close();
      }
    });
  })();
</script>
