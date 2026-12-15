(function () {
  'use strict';

  function showToast(message) {
    let toast = document.getElementById('achievoToast');
    if (!toast) {
      toast = document.createElement('div');
      toast.id = 'achievoToast';
      toast.className = 'toast-notice';
      toast.setAttribute('role', 'status');
      toast.setAttribute('aria-live', 'polite');
      document.body.appendChild(toast);
    }

    toast.textContent = message;
    toast.classList.add('is-visible');

    window.clearTimeout(toast._hideTimer);
    toast._hideTimer = window.setTimeout(() => {
      toast.classList.remove('is-visible');
    }, 2400);
  }

  function initSortControl() {
    const sortSelect = document.getElementById('catalogSortSelect');
    if (!sortSelect) return;

    sortSelect.addEventListener('change', () => {
      const url = new URL(window.location.href);
      url.searchParams.set('sort', sortSelect.value);
      window.location.href = url.toString();
    });
  }

  function initCopyLinkButton() {
    const copyBtn = document.getElementById('copyDetailLink');
    if (!copyBtn) return;

    copyBtn.addEventListener('click', async () => {
      const shareUrl = window.location.href;
      try {
        if (navigator.clipboard && navigator.clipboard.writeText) {
          await navigator.clipboard.writeText(shareUrl);
        } else {
          const temp = document.createElement('input');
          temp.value = shareUrl;
          document.body.appendChild(temp);
          temp.select();
          document.execCommand('copy');
          document.body.removeChild(temp);
        }
        showToast('Competition link copied to clipboard.');
      } catch (err) {
        showToast('Unable to copy link automatically.');
      }
    });
  }

  document.addEventListener('DOMContentLoaded', () => {
    initSortControl();
    initCopyLinkButton();
  });
})();
