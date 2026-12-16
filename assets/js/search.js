(function () {
  'use strict';

  function initHeroSearch() {
    const shell = document.getElementById('heroSearchShell');
    const keywordInput = document.getElementById('searchKeyword');
    const categorySelect = document.getElementById('searchCategory');
    const formatSelect = document.getElementById('searchFormat');
    const panel = document.getElementById('searchSuggestions');
    const listEl = document.getElementById('searchSuggestionList');
    const countEl = document.getElementById('searchMatchCount');

    if (!shell || !keywordInput || !panel || !listEl || !countEl) {
      return;
    }
    const seen = new Set();
    const catalog = [];

    document.querySelectorAll('.comp-card').forEach((card) => {
      const href = card.getAttribute('href') || '#';
      if (seen.has(href)) return;
      seen.add(href);

      const titleEl = card.querySelector('.comp-card__title');
      const orgEl = card.querySelector('.comp-card__organizer span');
      const catBadgeEl = card.querySelector('.comp-badge--category');
      const formatBadgeEl = card.querySelector('.comp-badge--format');

      catalog.push({
        href,
        title: titleEl ? titleEl.textContent.trim() : '',
        organizer: orgEl ? orgEl.textContent.trim() : '',
        categoryName: catBadgeEl ? catBadgeEl.textContent.trim() : '',
        categorySlug: card.getAttribute('data-comp-category') || '',
        format: formatBadgeEl ? formatBadgeEl.textContent.trim() : '',
        searchIndex: (
          (card.getAttribute('data-comp-title') || '') + ' ' +
          (card.getAttribute('data-comp-org') || '') + ' ' +
          (catBadgeEl ? catBadgeEl.textContent.toLowerCase() : '')
        ),
      });
    });

    const escapeHtml = (str) =>
      str
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');

    const closePanel = () => {
      panel.classList.remove('is-visible');
    };

    const renderMatches = () => {
      const q = keywordInput.value.trim().toLowerCase();
      const cat = categorySelect ? categorySelect.value : '';
      const fmt = formatSelect ? formatSelect.value.toLowerCase() : '';

      const hasQuery = q.length > 0 || cat !== '' || fmt !== '';
      if (!hasQuery) {
        closePanel();
        return;
      }

      const matches = catalog.filter((item) => {
        const matchQ = !q || item.searchIndex.includes(q);
        const matchCat = !cat || item.categorySlug === cat;
        const matchFmt = !fmt || item.format.toLowerCase() === fmt;
        return matchQ && matchCat && matchFmt;
      });

      countEl.textContent = `${matches.length} ${matches.length === 1 ? 'match' : 'matches'}`;

      if (matches.length === 0) {
        listEl.innerHTML =
          '<div class="search-suggestions__empty">No matching competitions found for this filter combination.</div>';
      } else {
        const top = matches.slice(0, 6);
        listEl.innerHTML = top
          .map(
            (item) => `
            <a href="${escapeHtml(item.href)}" class="search-suggestion-item">
              <div>
                <div class="search-suggestion-item__title">${escapeHtml(item.title)}</div>
                <div class="search-suggestion-item__meta">${escapeHtml(item.categoryName)}${item.organizer ? ' &middot; ' + escapeHtml(item.organizer) : ''}</div>
              </div>
              ${item.format ? `<span class="search-suggestion-item__badge">${escapeHtml(item.format)}</span>` : ''}
            </a>`
          )
          .join('');
      }

      panel.classList.add('is-visible');
    };

    keywordInput.addEventListener('input', renderMatches);
    keywordInput.addEventListener('focus', renderMatches);
    if (categorySelect) categorySelect.addEventListener('change', renderMatches);
    if (formatSelect) formatSelect.addEventListener('change', renderMatches);

    document.addEventListener('click', (event) => {
      if (!shell.contains(event.target)) {
        closePanel();
      }
    });

    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') {
        closePanel();
      }
    });
  }

  document.addEventListener('DOMContentLoaded', initHeroSearch);
})();
