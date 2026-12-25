// Интерактивная ГИС-карта находок на Яндекс.Картах с каскадными мультиселектами
const initYandexGisMap = () => {
  const mapEl = document.getElementById('pzsGisMap');
  if (!mapEl) return;

  if (typeof window.ymaps === 'undefined') {
    window.setTimeout(initYandexGisMap, 120);
    return;
  }

  window.ymaps.ready(() => {
    const pageEl = document.querySelector('.pzs-map-page');
    const form = document.querySelector('[data-pzs-map-form]');
    const chipsEl = document.querySelector('[data-pzs-map-chips]');
    const statsEl = document.querySelector('[data-pzs-map-stats]');
    const geoLink = document.querySelector('[data-pzs-geojson-link]');
    const catalogLink = document.querySelector('[data-pzs-catalog-link]');
    const mapShell = document.querySelector('[data-pzs-map-shell]');
    const drawer = document.querySelector('[data-pzs-map-drawer]');
    const drawerTitle = document.querySelector('[data-pzs-drawer-title]');
    const drawerMeta = document.querySelector('[data-pzs-drawer-meta]');
    const drawerList = document.querySelector('[data-pzs-drawer-list]');
    const drawerClose = document.querySelector('[data-pzs-drawer-close]');

    const apiUrl = mapEl.dataset.apiUrl;
    const centerLat = parseFloat(mapEl.dataset.centerLat || '59.65');
    const centerLng = parseFloat(mapEl.dataset.centerLng || '56.5');
    const zoom = parseInt(mapEl.dataset.zoom || '6', 10);
    const cascadeEnabled = form?.dataset.pzsCascade === '1';
    const showCompare = pageEl?.dataset.pzsShowCompare !== '0';
    const labelOnMap = pageEl?.dataset.pzsLabelOnMap || 'На карте';
    const labelSites = pageEl?.dataset.pzsLabelSites || 'Памятников';
    const labelExhibits = pageEl?.dataset.pzsLabelExhibits || 'Экспонатов';
    const emptySiteNote = pageEl?.dataset.pzsEmptySiteNote || '';
    const labelResetAll = pageEl?.dataset.pzsResetAllLabel || 'Сбросить всё';
    const labelCompare = pageEl?.dataset.pzsCompareLabel || 'Сравнить';
    const labelZoom = pageEl?.dataset.pzsLabelZoom || 'Увеличить фото';
    let lastFeatureCount = 0;

    let controller = null;
    let debounceTimer = null;

    const escHtml = (value) => String(value ?? '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');

    const map = new window.ymaps.Map(mapEl, {
      center: [centerLat, centerLng],
      zoom,
      controls: ['zoomControl', 'typeSelector', 'fullscreenControl'],
    }, {
      suppressMapOpenBlock: true,
    });

    // Подгоняем вьюпорт Яндекс.Карты при изменении высоты/ширины панели
    if (mapShell && 'ResizeObserver' in window) {
      new ResizeObserver(() => {
        map.container.fitToViewport();
      }).observe(mapShell);
    }

    const clusterer = new window.ymaps.Clusterer({
      groupByCoordinates: false,
      clusterDisableClickZoom: false,
      clusterIconColor: '#c9a25d',
      gridSize: 56,
    });

    const zonesCollection = new window.ymaps.GeoObjectCollection();
    map.geoObjects.add(zonesCollection);
    map.geoObjects.add(clusterer);

    const openDrawer = (props) => {
      if (!drawer) return;
      drawerTitle.textContent = props.site_title || 'Место находки';
      drawerMeta.textContent = [props.district, props.river_basin, `${labelExhibits}: ${props.exhibits.length}`]
        .filter(Boolean)
        .join(' • ');

      if (!props.exhibits.length) {
        const desc = props.site_description
          ? `<p class="small text-body-secondary mb-2">${escHtml(props.site_description)}</p>`
          : '';
        drawerList.innerHTML = `${desc}<div class="small text-body-secondary pzs-mono">${escHtml(emptySiteNote)}</div>`;
        drawer.classList.remove('d-none');
        return;
      }

      drawerList.innerHTML = props.exhibits.map((ex) => {
        const caption = [ex.code, ex.title].filter(Boolean).join(' — ');
        const zoomBtn = ex.image ? `
          <a href="${escHtml(ex.image)}" class="pzs-card-action pzs-card-action--xs" data-fancybox="pzs-map-drawer" data-caption="${escHtml(caption)}" title="${escHtml(labelZoom)}" aria-label="${escHtml(labelZoom)}">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/><path d="M11 8v6M8 11h6"/>
            </svg>
          </a>
        ` : '';
        const compareBtn = showCompare ? `
          <button type="button" class="pzs-card-action pzs-card-action--xs pzs-compare-btn" data-pzs-compare-btn data-id="${Number(ex.id)}" data-code="${escHtml(ex.code)}" data-title="${escHtml(ex.title)}" data-image="${escHtml(ex.image || '')}" title="${escHtml(labelCompare)}" aria-label="${escHtml(labelCompare)}" aria-pressed="false">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M4 10.5 20 7.5"/><path d="M12 9v10"/><path d="M9 19h6"/><path d="M3 14.5a3 3 0 0 0 6 0H3Z"/><path d="M15 11.5a3 3 0 0 0 6 0h-6Z"/>
            </svg>
          </button>
        ` : '';

        return `
          <div class="pzs-map-item">
            <a class="pzs-map-item__main" href="${escHtml(ex.url)}">
              ${ex.image ? `<img src="${escHtml(ex.image)}" alt="">` : ''}
              <div class="small min-w-0">
                <div class="fw-semibold text-light">${escHtml(ex.title)}</div>
                <div class="text-body-secondary">${escHtml([ex.code, ex.dating, ex.culture].filter(Boolean).join(' • '))}</div>
              </div>
            </a>
            ${(zoomBtn || compareBtn) ? `<div class="pzs-map-item__actions">${zoomBtn}${compareBtn}</div>` : ''}
          </div>
        `;
      }).join('');

      drawer.classList.remove('d-none');
      window.dispatchEvent(new CustomEvent('pzs:catalog-updated'));
    };

    drawerClose?.addEventListener('click', () => drawer.classList.add('d-none'));

    const updateLabelVisibility = () => {
      const z = map.getZoom();
      const hide = z < 6 || (lastFeatureCount > 20 && z < 8);
      mapEl.classList.toggle('pzs-hide-pin-labels', hide);
    };

    map.events.add('boundschange', updateLabelVisibility);

    const buildPinLayout = (color, count, title) => window.ymaps.templateLayoutFactory.createClass(
      `<div class="pzs-ym-wrap">
        <div class="pzs-ym-pin${count === 0 ? ' pzs-ym-pin--empty' : ''}" style="--pin-color:${color};">${count > 1 ? count : ''}</div>
        ${title ? `<span class="pzs-ym-label">${escHtml(title)}</span>` : ''}
      </div>`
    );

    const syncMultiSelects = () => {
      form?.querySelectorAll('[data-pzs-ms]').forEach((ms) => {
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

    const applyFacets = (facets) => {
      if (!form || !facets || typeof facets !== 'object') return;
      form.querySelectorAll('[data-facet-key]').forEach((holder) => {
        const key = holder.dataset.facetKey;
        const val = holder.dataset.facetVal;
        const cnt = Number(facets[key]?.[val] ?? 0);

        const countEl = holder.querySelector('[data-pzs-opt-count]');
        if (countEl) countEl.textContent = String(cnt);

        if (cascadeEnabled) {
          const input = holder.querySelector('input[type="checkbox"]');
          if (input) {
            const shouldDisable = cnt === 0 && !input.checked;
            input.disabled = shouldDisable;
            holder.classList.toggle('is-disabled', shouldDisable);
          }
        }
      });
    };

    const renderActiveChips = () => {
      if (!form || !chipsEl) return;
      const chips = [];

      const qInp = form.querySelector('input[name="q"]');
      if (qInp && qInp.value.trim() !== '') {
        chips.push({ group: qInp.dataset.groupLabel || '', label: qInp.value.trim(), name: 'q', value: '' });
      }

      form.querySelectorAll('[data-pzs-ms]').forEach((ms) => {
        const group = ms.dataset.groupLabel || '';
        ms.querySelectorAll('input[type="checkbox"]:checked').forEach((cb) => {
          const text = cb.closest('.pzs-ms__opt')?.querySelector('.pzs-ms__opt-text')?.textContent?.trim() || cb.value;
          chips.push({ group, label: text, name: cb.name, value: cb.value });
        });
      });

      const fromInp = form.querySelector('input[name="from"]');
      if (fromInp && fromInp.value.trim() !== '') {
        chips.push({ group: fromInp.dataset.groupLabel || '', label: `≥ ${fromInp.value.trim()}`, name: 'from', value: '' });
      }
      const toInp = form.querySelector('input[name="to"]');
      if (toInp && toInp.value.trim() !== '') {
        chips.push({ group: toInp.dataset.groupLabel || '', label: `≤ ${toInp.value.trim()}`, name: 'to', value: '' });
      }

      ['chest_face', 'wings'].forEach((cbName) => {
        const cb = form.querySelector(`input[name="${cbName}"]`);
        if (cb?.checked) {
          const lbl = form.querySelector(`label[for="${cb.id}"]`);
          const clone = lbl?.cloneNode(true);
          clone?.querySelector('[data-pzs-opt-count]')?.remove();
          chips.push({ group: '', label: clone?.textContent?.trim() || cbName, name: cbName, value: '' });
        }
      });

      if (!chips.length) {
        chipsEl.innerHTML = '';
        chipsEl.classList.add('d-none');
        return;
      }

      chipsEl.innerHTML = chips.map((c) => `
        <button type="button" class="pzs-active-chip" data-pzs-map-remove data-filter-name="${escHtml(c.name)}" data-filter-value="${escHtml(c.value)}">
          ${c.group ? `<span class="pzs-active-chip__group">${escHtml(c.group)}:</span>` : ''}
          <span>${escHtml(c.label)}</span>
          <span class="pzs-active-chip__x" aria-hidden="true">&times;</span>
        </button>
      `).join('') + `<button type="button" class="btn btn-link btn-sm p-0 ms-1 text-decoration-none pzs-mono small" data-pzs-map-reset>${escHtml(labelResetAll)}</button>`;

      chipsEl.classList.remove('d-none');
    };

    const renderGeoJson = (data) => {
      clusterer.removeAll();
      zonesCollection.removeAll();

      if (statsEl) {
        const sitesNum = Number(data.sites ?? (data.features || []).length);
        statsEl.innerHTML = `${escHtml(labelSites)}: <strong class="text-light">${sitesNum}</strong> &bull; ${escHtml(labelOnMap)}: <strong class="text-light">${Number(data.mapped ?? 0)}</strong> / ${Number(data.total ?? 0)}`;
      }

      if (data.facets) {
        applyFacets(data.facets);
      }

      const placemarks = [];

      (data.features || []).forEach((feat) => {
        const [lng, lat] = feat.geometry.coordinates;
        const p = feat.properties;
        const color = p.color || '#c9a25d';

        if (p.radius_m > 0 && ['locality', 'district', 'region'].includes(p.precision)) {
          const circle = new window.ymaps.Circle(
            [[lat, lng], p.radius_m],
            { hintContent: `${p.site_title}` },
            {
              fillColor: `${color}22`,
              strokeColor: color,
              strokeOpacity: 0.7,
              strokeWidth: 1.5,
              strokeStyle: 'shortdash',
              interactivityModel: 'default#transparent',
            }
          );
          zonesCollection.add(circle);
        }

        const count = p.exhibits.length;
        const pm = new window.ymaps.Placemark(
          [lat, lng],
          { hintContent: count > 0 ? `${p.site_title} (${count})` : p.site_title },
          {
            iconLayout: buildPinLayout(color, count, p.site_title || ''),
            iconShape: { type: 'Circle', coordinates: [0, 0], radius: 16 },
          }
        );

        pm.events.add('click', () => openDrawer(p));
        placemarks.push(pm);
      });

      lastFeatureCount = placemarks.length;
      clusterer.add(placemarks);
      updateLabelVisibility();

      if (placemarks.length > 1) {
        const bounds = clusterer.getBounds();
        if (bounds) {
          map.setBounds(bounds, { checkZoomRange: true, zoomMargin: 45 });
        }
      } else if (placemarks.length === 1) {
        map.setCenter(placemarks[0].geometry.getCoordinates(), 9);
      }
    };

    const buildParams = () => {
      const params = new URLSearchParams();
      if (!form) return params;
      for (const [k, v] of new FormData(form).entries()) {
        const str = String(v).trim();
        if (str !== '') {
          params.append(k, str);
        }
      }
      return params;
    };

    const syncLinks = (params) => {
      const qs = params.toString();
      if (geoLink) {
        const sep = apiUrl.includes('?') ? '&' : '?';
        geoLink.href = qs ? `${apiUrl}${sep}${qs}` : apiUrl;
      }
      if (catalogLink) {
        const base = catalogLink.dataset.catalogBase || catalogLink.href;
        const sep = base.includes('?') ? '&' : '?';
        catalogLink.href = qs ? `${base}${sep}${qs}` : base;
      }
    };

    const fetchFiltered = async () => {
      if (!form) return;
      window.clearTimeout(debounceTimer);
      syncMultiSelects();
      renderActiveChips();

      const params = buildParams();
      const qs = params.toString();
      syncLinks(params);

      const sep = apiUrl.includes('?') ? '&' : '?';
      const url = qs ? `${apiUrl}${sep}${qs}` : apiUrl;

      const pageUrl = new URL(window.location.href);
      pageUrl.search = qs;
      window.history.replaceState({}, '', pageUrl);

      if (controller) controller.abort();
      controller = new AbortController();

      try {
        const res = await fetch(url, { signal: controller.signal });
        const data = await res.json();
        renderGeoJson(data);
      } catch (err) {
        if (err?.name !== 'AbortError') {
          console.error('PZS Yandex map filter error:', err);
        }
      }
    };

    const scheduleFetch = () => {
      window.clearTimeout(debounceTimer);
      debounceTimer = window.setTimeout(fetchFiltered, 320);
    };

    const resetAll = () => {
      if (!form) return;
      form.querySelectorAll('input[type="checkbox"]').forEach((cb) => { cb.checked = false; });
      form.querySelectorAll('input[type="search"], input[type="text"], input[type="number"]').forEach((inp) => { inp.value = ''; });
      form.querySelectorAll('[data-pzs-ms-opt]').forEach((opt) => opt.classList.remove('d-none'));
      drawer?.classList.add('d-none');
      fetchFiltered();
    };

    form?.addEventListener('submit', (e) => {
      e.preventDefault();
      fetchFiltered();
    });

    form?.addEventListener('change', (e) => {
      if (e.target.matches('input[type="checkbox"]')) {
        fetchFiltered();
      }
    });

    form?.addEventListener('input', (e) => {
      const t = e.target;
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
        scheduleFetch();
      }
    });

    pageEl?.addEventListener('click', (e) => {
      const rem = e.target.closest('[data-pzs-map-remove]');
      if (rem && form) {
        e.preventDefault();
        const name = rem.dataset.filterName || '';
        const val = rem.dataset.filterValue || '';
        const escName = typeof CSS !== 'undefined' && CSS.escape ? CSS.escape(name) : name;
        if (val !== '') {
          const escVal = typeof CSS !== 'undefined' && CSS.escape ? CSS.escape(val) : val;
          const cb = form.querySelector(`input[type="checkbox"][name="${escName}"][value="${escVal}"]`);
          if (cb) cb.checked = false;
        } else {
          form.querySelectorAll(`input[name="${escName}"]`).forEach((inp) => {
            if (inp.type === 'checkbox') inp.checked = false;
            else inp.value = '';
          });
        }
        fetchFiltered();
        return;
      }

      if (e.target.closest('[data-pzs-map-reset]')) {
        e.preventDefault();
        resetAll();
      }
    });

    syncMultiSelects();
    renderActiveChips();
    syncLinks(buildParams());

    const initialRaw = document.getElementById('pzsInitialGeoJson')?.textContent;
    if (initialRaw) {
      try {
        renderGeoJson(JSON.parse(initialRaw));
      } catch (e) {
        console.error(e);
      }
    }
  });
};

initYandexGisMap();
