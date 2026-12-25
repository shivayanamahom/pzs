// AJAX-фильтрация каталога и библиографии с тёмными Bootstrap 5 мультиселектами
const catalogEl = document.querySelector('.pzs-catalog, [data-pzs-ajax-filter]');
const formEl = catalogEl?.querySelector('[data-pzs-catalog-form]');

if (catalogEl && formEl) {
  let controller = null;
  let debounceTimer = null;

  const getResultsEl = () => catalogEl.querySelector('[data-pzs-catalog-results]');

  const buildUrl = () => {
    const base = new URL(formEl.getAttribute('action') || window.location.pathname, window.location.origin);
    const params = new URLSearchParams();
    const fd = new FormData(formEl);

    for (const [key, value] of fd.entries()) {
      const str = String(value).trim();
      if (str !== '') {
        params.append(key, str);
      }
    }

    const qs = params.toString();
    return qs ? `${base.pathname}?${qs}` : base.pathname;
  };

  const syncMultiSelects = () => {
    formEl.querySelectorAll('[data-pzs-ms]').forEach((ms) => {
      const checked = ms.querySelectorAll('input[type="checkbox"]:checked').length;
      const btn = ms.querySelector('.pzs-ms__btn');
      const labelEl = ms.querySelector('[data-pzs-ms-label]');
      const countEl = ms.querySelector('[data-pzs-ms-count]');

      btn?.classList.toggle('has-value', checked > 0);
      if (labelEl) {
        labelEl.textContent = checked > 0 ? (ms.dataset.selectedLabel || '') : (ms.dataset.placeholder || '');
      }
      if (countEl) {
        countEl.textContent = String(checked);
        countEl.classList.toggle('d-none', checked === 0);
      }
    });
  };

  const updateSciBadge = () => {
    const sciPanel = formEl.querySelector('#pzsSciFilters');
    const badge = formEl.querySelector('[data-pzs-sci-count]');
    if (!sciPanel || !badge) return;

    let count = 0;
    sciPanel.querySelectorAll('input[type="checkbox"]:checked').forEach(() => { count += 1; });
    sciPanel.querySelectorAll('input[type="number"], input[type="text"]').forEach((inp) => {
      if (inp.value.trim() !== '') count += 1;
    });

    badge.textContent = String(count);
    badge.classList.toggle('d-none', count === 0);
  };

  const cascadeEnabled = formEl.dataset.pzsCascade === '1';

  const applyFacets = (facets) => {
    if (!facets || typeof facets !== 'object') return;

    formEl.querySelectorAll('[data-facet-key]').forEach((holder) => {
      const key = holder.dataset.facetKey;
      const val = holder.dataset.facetVal;
      const cnt = Number(facets[key]?.[val] ?? 0);

      const countEl = holder.querySelector('[data-pzs-opt-count]');
      if (countEl) {
        countEl.textContent = String(cnt);
      }

      if (cascadeEnabled) {
        const input = holder.querySelector('input[type="checkbox"]');
        if (input) {
          // Уже отмеченный пункт никогда не блокируем, чтобы пользователь всегда мог снять его
          const shouldDisable = cnt === 0 && !input.checked;
          input.disabled = shouldDisable;
          holder.classList.toggle('is-disabled', shouldDisable);
        }
      }
    });
  };

  const RETURN_STORAGE_KEY = 'pzsCatalogReturnState';

  const saveReturnState = (cardHref = '') => {
    try {
      window.sessionStorage.setItem(RETURN_STORAGE_KEY, JSON.stringify({
        url: window.location.pathname + window.location.search,
        href: cardHref,
        scrollY: window.scrollY,
        ts: Date.now(),
      }));
    } catch { /* ignore storage errors */ }
  };

  const clearReturnState = () => {
    try {
      window.sessionStorage.removeItem(RETURN_STORAGE_KEY);
    } catch { /* ignore */ }
  };

  const restoreReturnState = () => {
    try {
      const raw = window.sessionStorage.getItem(RETURN_STORAGE_KEY);
      if (!raw) return;
      const saved = JSON.parse(raw);
      const current = window.location.pathname + window.location.search;
      if (!saved || saved.url !== current || Date.now() - Number(saved.ts || 0) > 1800000) {
        return;
      }
      clearReturnState();

      window.requestAnimationFrame(() => {
        const grid = catalogEl.querySelector('[data-pzs-catalog-grid]');
        let targetEl = null;
        if (grid && saved.href) {
          targetEl = Array.from(grid.querySelectorAll('a[href]')).find((a) => a.getAttribute('href') === saved.href);
        }
        if (targetEl) {
          const card = targetEl.closest('.pzs-card') || targetEl;
          card.scrollIntoView({ block: 'center', behavior: 'instant' });
        } else if (Number.isFinite(saved.scrollY) && saved.scrollY > 0) {
          window.scrollTo({ top: saved.scrollY, behavior: 'instant' });
        }
      });
    } catch { /* ignore */ }
  };

  const fetchCatalog = async (url, scrollToTop = false, pushHistory = false) => {
    const resultsEl = getResultsEl();
    if (!resultsEl) return;

    if (controller) {
      controller.abort();
    }
    controller = new AbortController();
    resultsEl.classList.add('is-loading');

    try {
      const resp = await fetch(url, {
        signal: controller.signal,
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
      });
      if (!resp.ok) throw new Error(`HTTP ${resp.status}`);

      const html = await resp.text();
      const doc = new DOMParser().parseFromString(html, 'text/html');
      const nextResults = doc.querySelector('[data-pzs-catalog-results]');
      const nextMapLink = doc.querySelector('[data-pzs-map-link]');
      const curMapLink = catalogEl.querySelector('[data-pzs-map-link]');

      if (nextResults) {
        resultsEl.innerHTML = nextResults.innerHTML;
        if (nextResults.dataset.pzsFacets) {
          try {
            applyFacets(JSON.parse(nextResults.dataset.pzsFacets));
          } catch { /* ignore malformed json */ }
        }
      }
      if (nextMapLink && curMapLink) {
        curMapLink.setAttribute('href', nextMapLink.getAttribute('href') || '');
      }

      if (pushHistory) {
        window.history.pushState({ pzsUrl: url }, '', url);
      } else {
        window.history.replaceState({}, '', url);
      }
      window.dispatchEvent(new CustomEvent('pzs:catalog-updated'));
      syncMultiSelects();
      updateSciBadge();

      if (scrollToTop) {
        catalogEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    } catch (err) {
      if (err?.name !== 'AbortError') {
        window.location.href = url;
      }
    } finally {
      resultsEl.classList.remove('is-loading');
    }
  };

  const applyFilters = () => {
    window.clearTimeout(debounceTimer);
    clearReturnState();
    syncMultiSelects();
    updateSciBadge();
    fetchCatalog(buildUrl(), false);
  };

  const scheduleApply = () => {
    window.clearTimeout(debounceTimer);
    debounceTimer = window.setTimeout(applyFilters, 320);
  };

  const clearField = (name, value = '') => {
    const escapedName = typeof CSS !== 'undefined' && CSS.escape ? CSS.escape(name) : name;
    if (value !== '') {
      const escapedVal = typeof CSS !== 'undefined' && CSS.escape ? CSS.escape(value) : value;
      const cb = formEl.querySelector(`input[type="checkbox"][name="${escapedName}"][value="${escapedVal}"]`);
      if (cb) cb.checked = false;
      return;
    }

    formEl.querySelectorAll(`input[name="${escapedName}"]`).forEach((inp) => {
      if (inp.type === 'checkbox') {
        inp.checked = false;
      } else {
        inp.value = '';
      }
    });
  };

  const resetAll = () => {
    formEl.querySelectorAll('input[type="checkbox"]').forEach((cb) => { cb.checked = false; });
    formEl.querySelectorAll('input[type="search"], input[type="text"], input[type="number"]').forEach((inp) => { inp.value = ''; });
    formEl.querySelectorAll('[data-pzs-ms-opt]').forEach((opt) => opt.classList.remove('d-none'));
    applyFilters();
  };

  formEl.addEventListener('submit', (event) => {
    event.preventDefault();
    applyFilters();
  });

  formEl.addEventListener('change', (event) => {
    if (event.target.matches('input[type="checkbox"]')) {
      applyFilters();
    }
  });

  formEl.addEventListener('input', (event) => {
    const t = event.target;
    // Локальный поиск внутри выпадающего списка мультиселекта
    if (t.matches('[data-pzs-ms-search]')) {
      const q = t.value.trim().toLowerCase();
      const menu = t.closest('.pzs-ms__menu');
      menu?.querySelectorAll('[data-pzs-ms-opt]').forEach((opt) => {
        const text = (opt.textContent || '').toLowerCase();
        opt.classList.toggle('d-none', q !== '' && !text.includes(q));
      });
      return;
    }

    if (t.matches('input[type="search"], input[type="number"]')) {
      scheduleApply();
    }
  });

  const paginationMode = catalogEl.dataset.pzsPaginationMode || 'ajax';

  const loadMore = async (btn) => {
    const nextUrl = btn.dataset.nextUrl;
    const grid = catalogEl.querySelector('[data-pzs-catalog-grid]');
    const wrap = catalogEl.querySelector('[data-pzs-pagination-wrap]');
    if (!nextUrl || !grid || !wrap) return;

    btn.disabled = true;
    btn.classList.add('opacity-50');

    try {
      const resp = await fetch(nextUrl, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
      });
      if (!resp.ok) throw new Error(`HTTP ${resp.status}`);

      const html = await resp.text();
      const doc = new DOMParser().parseFromString(html, 'text/html');
      const nextGrid = doc.querySelector('[data-pzs-catalog-grid]');
      const nextWrap = doc.querySelector('[data-pzs-pagination-wrap]');

      if (nextGrid) {
        Array.from(nextGrid.children).forEach((col) => {
          grid.appendChild(document.importNode(col, true));
        });
      }
      if (nextWrap) {
        wrap.innerHTML = nextWrap.innerHTML;
      }

      // Обновляем URL адресной строки реальным параметром show=N для шаринга и возврата "Назад"
      const curUrl = new URL(window.location.href);
      curUrl.searchParams.delete('start');
      curUrl.searchParams.delete('limitstart');
      curUrl.searchParams.delete('limit');
      curUrl.searchParams.set('show', String(grid.children.length));
      const nextBrowserUrl = curUrl.pathname + (curUrl.search ? curUrl.search : '');
      window.history.replaceState({}, '', nextBrowserUrl);

      window.dispatchEvent(new CustomEvent('pzs:catalog-updated'));
    } catch {
      window.location.href = nextUrl;
    }
  };

  catalogEl.addEventListener('click', (event) => {
    const cardLink = event.target.closest('[data-pzs-catalog-grid] a[href]');
    if (cardLink && !cardLink.hasAttribute('data-fancybox')) {
      saveReturnState(cardLink.getAttribute('href') || '');
      return;
    }

    const removeBtn = event.target.closest('[data-pzs-remove-filter]');
    if (removeBtn) {
      event.preventDefault();
      clearField(removeBtn.dataset.filterName || '', removeBtn.dataset.filterValue || '');
      applyFilters();
      return;
    }

    const resetBtn = event.target.closest('[data-pzs-filter-reset]');
    if (resetBtn) {
      event.preventDefault();
      resetAll();
      return;
    }

    const loadMoreBtn = event.target.closest('[data-pzs-load-more]');
    if (loadMoreBtn) {
      event.preventDefault();
      loadMore(loadMoreBtn);
      return;
    }

    if (paginationMode === 'ajax') {
      const pageLink = event.target.closest('[data-pzs-catalog-results] .pagination a[href]');
      if (pageLink) {
        event.preventDefault();
        fetchCatalog(pageLink.getAttribute('href'), true, true);
      }
    }
  });

  window.addEventListener('popstate', () => {
    fetchCatalog(window.location.pathname + window.location.search, false, false);
  });

  window.addEventListener('pageshow', (event) => {
    if (event.persisted) {
      restoreReturnState();
    }
  });

  syncMultiSelects();
  updateSciBadge();
  restoreReturnState();
}
