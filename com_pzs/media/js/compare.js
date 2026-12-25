// Сравнение экспонатов (localStorage + плавающая панель + таблица отличий)
const STORAGE_KEY = 'pzs_compare_v1';
const MAX_ITEMS = 4;

const loadList = () => {
  try {
    const raw = JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');
    return Array.isArray(raw) ? raw.slice(0, MAX_ITEMS) : [];
  } catch {
    return [];
  }
};

const saveList = (list) => {
  localStorage.setItem(STORAGE_KEY, JSON.stringify(list.slice(0, MAX_ITEMS)));
};

const escHtml = (value) => String(value ?? '')
  .replace(/&/g, '&amp;')
  .replace(/</g, '&lt;')
  .replace(/>/g, '&gt;')
  .replace(/"/g, '&quot;')
  .replace(/'/g, '&#39;');

const getCompareHost = () => document.querySelector('[data-pzs-compare-url]');

const getCompareBaseUrl = () => {
  const fromDom = getCompareHost()?.dataset.pzsCompareUrl;
  if (fromDom) return fromDom;
  const isEn = window.location.pathname.includes('/en/') || window.location.pathname.endsWith('/en');
  return isEn ? '/en/compare' : '/sravnenie';
};

const buildCompareUrl = (ids) => {
  const base = getCompareBaseUrl();
  if (!ids.length) return base;
  const sep = base.includes('?') ? '&' : '?';
  return `${base}${sep}ids=${ids.join(',')}`;
};

let dockEl = null;

const ensureDock = () => {
  if (dockEl) return dockEl;
  dockEl = document.createElement('div');
  dockEl.className = 'pzs-compare-dock d-none';
  dockEl.setAttribute('role', 'region');
  dockEl.setAttribute('aria-label', 'Compare exhibits');
  document.body.appendChild(dockEl);
  return dockEl;
};

const syncUI = () => {
  const list = loadList();
  const idSet = new Set(list.map((x) => Number(x.id)));

  // Обновляем состояние всех кнопок «Сравнить» на странице
  document.querySelectorAll('[data-pzs-compare-btn]').forEach((btn) => {
    const id = Number(btn.dataset.id);
    const active = idSet.has(id);
    btn.classList.toggle('is-active', active);
    btn.setAttribute('aria-pressed', String(active));
    const labelEl = btn.querySelector('[data-compare-label]');
    if (labelEl && btn.dataset.labelAdd && btn.dataset.labelAdded) {
      labelEl.textContent = active ? btn.dataset.labelAdded : btn.dataset.labelAdd;
    }
  });

  // Не показываем плавающую панель на самой странице сравнения
  if (document.querySelector('[data-pzs-compare-page]')) {
    return;
  }

  const dock = ensureDock();
  if (!list.length) {
    dock.classList.add('d-none');
    return;
  }

  const host = getCompareHost();
  const isEn = window.location.pathname.includes('/en/') || window.location.pathname.endsWith('/en');
  const labelCompare = host?.dataset.pzsCompareLabel || (isEn ? 'Compare' : 'Сравнить');
  const labelClear = host?.dataset.pzsCompareClearLabel || (isEn ? 'Clear' : 'Очистить');
  const ids = list.map((x) => Number(x.id));

  dock.innerHTML = `
    <div class="d-flex align-items-center gap-2 flex-wrap">
      <div class="d-flex align-items-center gap-2 flex-wrap">
        ${list.map((it) => `
          <span class="pzs-compare-chip">
            ${it.image ? `<img src="${escHtml(it.image)}" alt="">` : ''}
            <span class="text-truncate" style="max-width: 115px;">${escHtml(it.code || it.title)}</span>
            <button type="button" data-dock-remove="${Number(it.id)}" aria-label="Remove">&times;</button>
          </span>
        `).join('')}
      </div>
      <div class="d-flex align-items-center gap-2 ms-auto">
        <span class="small pzs-mono text-body-secondary">${list.length}/${MAX_ITEMS}</span>
        <a class="btn pzs-btn-gold pzs-btn-sm" href="${escHtml(buildCompareUrl(ids))}">${escHtml(labelCompare)} (${list.length}) &rarr;</a>
        <button type="button" class="btn pzs-btn-ghost pzs-btn-sm" data-dock-clear>${escHtml(labelClear)}</button>
      </div>
    </div>
  `;

  dock.classList.remove('d-none');

  dock.querySelectorAll('[data-dock-remove]').forEach((b) => {
    b.addEventListener('click', () => {
      const remId = Number(b.dataset.dockRemove);
      saveList(loadList().filter((x) => Number(x.id) !== remId));
      syncUI();
    });
  });

  dock.querySelector('[data-dock-clear]')?.addEventListener('click', () => {
    saveList([]);
    syncUI();
  });
};

// Клики по кнопке добавления в сравнение
document.addEventListener('click', (event) => {
  const btn = event.target.closest('[data-pzs-compare-btn]');
  if (!btn) return;
  event.preventDefault();
  event.stopPropagation();

  const id = Number(btn.dataset.id);
  if (!id) return;

  let list = loadList();
  const exists = list.some((x) => Number(x.id) === id);

  if (exists) {
    list = list.filter((x) => Number(x.id) !== id);
  } else {
    if (list.length >= MAX_ITEMS) {
      list.shift();
    }
    list.push({
      id,
      code: btn.dataset.code || '',
      title: btn.dataset.title || '',
      image: btn.dataset.image || '',
    });
  }

  saveList(list);
  syncUI();
});

// Логика самой страницы сравнения
const comparePage = document.querySelector('[data-pzs-compare-page]');
if (comparePage) {
  const urlParams = new URLSearchParams(window.location.search);
  const urlIds = urlParams.get('ids');

  // Если зашли на страницу сравнения без ?ids=, подхватим выбранные из localStorage
  if (!urlIds) {
    const savedIds = loadList().map((x) => Number(x.id)).filter(Boolean);
    if (savedIds.length) {
      window.location.replace(buildCompareUrl(savedIds));
    }
  }

  document.getElementById('pzsDiffOnlyToggle')?.addEventListener('change', (e) => {
    comparePage.querySelectorAll('.pzs-compare-table tbody tr.is-same').forEach((tr) => {
      tr.classList.toggle('d-none', e.target.checked);
    });
  });

  comparePage.querySelectorAll('[data-pzs-compare-remove]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const remId = Number(btn.dataset.pzsCompareRemove);
      const current = (urlParams.get('ids') || '').split(',').map(Number).filter((x) => x > 0 && x !== remId);
      saveList(loadList().filter((x) => Number(x.id) !== remId));
      window.location.href = buildCompareUrl(current);
    });
  });

  comparePage.querySelector('[data-pzs-compare-clear]')?.addEventListener('click', () => {
    saveList([]);
    window.location.href = buildCompareUrl([]);
  });
}

window.addEventListener('pzs:catalog-updated', syncUI);
syncUI();
