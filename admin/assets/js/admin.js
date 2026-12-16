(function () {
  'use strict';

  function initIcons() {
    if (window.lucide && typeof window.lucide.createIcons === 'function') {
      window.lucide.createIcons();
    }
  }

  function initSidebarDrawer() {
    const sidebar = document.getElementById('adminSidebar');
    const backdrop = document.getElementById('adminSidebarBackdrop');
    const openBtn = document.getElementById('adminSidebarOpen');
    const closeBtn = document.getElementById('adminSidebarClose');

    if (!sidebar || !backdrop || !openBtn) return;

    const setOpen = (isOpen) => {
      sidebar.classList.toggle('is-open', isOpen);
      backdrop.classList.toggle('is-open', isOpen);
      openBtn.setAttribute('aria-expanded', String(isOpen));
      document.body.style.overflow = isOpen ? 'hidden' : '';
    };

    openBtn.addEventListener('click', () => setOpen(true));
    if (closeBtn) closeBtn.addEventListener('click', () => setOpen(false));
    backdrop.addEventListener('click', () => setOpen(false));

    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && sidebar.classList.contains('is-open')) {
        setOpen(false);
      }
    });
  }

  function initPasswordToggle() {
    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
      const targetId = btn.getAttribute('data-toggle-password');
      const input = targetId ? document.getElementById(targetId) : null;
      if (!input) return;

      btn.addEventListener('click', () => {
        const isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';
        btn.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
        btn.setAttribute('aria-pressed', String(isPassword));
        btn.innerHTML = `<i data-lucide="${isPassword ? 'eye-off' : 'eye'}"></i>`;
        initIcons();
      });
    });
  }

  function initLiveCatalogFilter() {
    const searchInput = document.getElementById('adminCatalogSearch');
    const categorySelect = document.getElementById('adminCatalogCategory');
    const resetBtn = document.getElementById('adminCatalogReset');
    const grid = document.getElementById('adminCatalogGrid');
    const emptyState = document.getElementById('adminCatalogEmpty');

    if (!searchInput || !categorySelect || !grid) return;

    const cards = Array.from(grid.querySelectorAll('.admin-comp-card'));

    const applyFilter = () => {
      const q = searchInput.value.trim().toLowerCase();
      const cat = categorySelect.value;
      let visibleCount = 0;

      cards.forEach((card) => {
        const title = (card.getAttribute('data-comp-name') || '').toLowerCase();
        const org = (card.getAttribute('data-comp-organizer') || '').toLowerCase();
        const cardCat = card.getAttribute('data-comp-category') || '';

        const matchQ = q === '' || title.includes(q) || org.includes(q);
        const matchCat = cat === '' || cardCat === cat;
        const show = matchQ && matchCat;

        card.classList.toggle('is-hidden', !show);
        if (show) visibleCount++;
      });

      if (emptyState) {
        emptyState.classList.toggle('is-hidden', visibleCount > 0);
      }
      if (resetBtn) {
        resetBtn.style.display = q !== '' || cat !== '' ? 'inline-flex' : 'none';
      }
    };

    searchInput.addEventListener('input', applyFilter);
    categorySelect.addEventListener('change', applyFilter);

    if (resetBtn) {
      resetBtn.addEventListener('click', (event) => {
        event.preventDefault();
        searchInput.value = '';
        categorySelect.value = '';
        applyFilter();
        searchInput.focus();
      });
    }

    applyFilter();
  }

  function initDeleteModal() {
    const modal = document.getElementById('deleteConfirmModal');
    const idInput = document.getElementById('deleteConfirmId');
    const nameEl = document.getElementById('deleteConfirmName');

    if (!modal || !idInput || !nameEl) return;

    const closeModal = () => {
      modal.classList.remove('is-open');
      modal.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = '';
    };

    const openModal = (id, name) => {
      idInput.value = id;
      nameEl.textContent = name;
      modal.classList.add('is-open');
      modal.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
    };

    document.querySelectorAll('[data-open-delete-modal]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const id = btn.getAttribute('data-comp-id') || '';
        const name = btn.getAttribute('data-comp-name') || 'this competition';
        openModal(id, name);
      });
    });

    modal.querySelectorAll('[data-close-delete-modal]').forEach((el) => {
      el.addEventListener('click', closeModal);
    });

    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && modal.classList.contains('is-open')) {
        closeModal();
      }
    });
  }

  function initPosterUploadPreview() {
    document.querySelectorAll('[data-poster-input]').forEach((input) => {
      const previewId = input.getAttribute('data-poster-input');
      const placeholderId = input.getAttribute('data-poster-placeholder');
      const previewImg = previewId ? document.getElementById(previewId) : null;
      const placeholder = placeholderId ? document.getElementById(placeholderId) : null;
      const dropzone = input.closest('.poster-dropzone');
      const fileLabel = dropzone ? dropzone.querySelector('[data-poster-filename]') : null;

      const handleFile = (file) => {
        if (!file || !file.type.startsWith('image/')) return;
        if (fileLabel) {
          fileLabel.textContent = `${file.name} (${Math.max(1, Math.round(file.size / 1024))} KB)`;
        }
        if (previewImg) {
          const reader = new FileReader();
          reader.onload = (e) => {
            if (e.target && typeof e.target.result === 'string') {
              previewImg.src = e.target.result;
              previewImg.classList.remove('is-empty');
              if (placeholder) placeholder.style.display = 'none';
            }
          };
          reader.readAsDataURL(file);
        }
      };

      input.addEventListener('change', () => {
        if (input.files && input.files[0]) {
          handleFile(input.files[0]);
        }
      });

      if (dropzone) {
        ['dragenter', 'dragover'].forEach((evName) => {
          dropzone.addEventListener(evName, () => dropzone.classList.add('is-dragover'));
        });
        ['dragleave', 'drop'].forEach((evName) => {
          dropzone.addEventListener(evName, () => dropzone.classList.remove('is-dragover'));
        });
      }
    });
  }

  function initRegistrationFeeToggle() {
    const freeCheckbox = document.querySelector('[data-fee-free-toggle]');
    const amountInput = document.querySelector('[data-fee-amount]');
    if (!freeCheckbox || !amountInput) return;

    const sync = () => {
      const isFree = freeCheckbox.checked;
      amountInput.disabled = isFree;
      if (isFree) {
        amountInput.value = '';
      }
    };

    freeCheckbox.addEventListener('change', sync);
    sync();
  }

  function initAlerts() {
    document.querySelectorAll('[data-dismiss-alert]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const alert = btn.closest('.admin-alert');
        if (alert) alert.remove();
      });
    });
  }

  document.addEventListener('DOMContentLoaded', () => {
    initIcons();
    initSidebarDrawer();
    initPasswordToggle();
    initLiveCatalogFilter();
    initDeleteModal();
    initPosterUploadPreview();
    initRegistrationFeeToggle();
    initAlerts();
  });
})();
