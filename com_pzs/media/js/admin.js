// 1. Интерактивный выбор координат на Яндекс.Карте в админке
const initCoordsPickers = () => {
  if (typeof window.ymaps === 'undefined') {
    window.setTimeout(initCoordsPickers, 120);
    return;
  }

  window.ymaps.ready(() => {
    document.querySelectorAll('[data-pzs-coords]').forEach((wrap) => {
      const mapEl = wrap.querySelector('.pzs-coords-map');
      const latInput = document.getElementById(wrap.dataset.latField);
      const lngInput = document.getElementById(wrap.dataset.lngField);
      const radiusInput = document.getElementById(wrap.dataset.radiusField);
      const precInput = document.getElementById(wrap.dataset.precisionField);

      if (!mapEl || !latInput || !lngInput) return;

      const initLat = parseFloat(latInput.value) || parseFloat(wrap.dataset.defaultLat) || 59.65;
      const initLng = parseFloat(lngInput.value) || parseFloat(wrap.dataset.defaultLng) || 56.5;
      const hasPoint = latInput.value.trim() !== '' && lngInput.value.trim() !== '';

      const map = new window.ymaps.Map(mapEl, {
        center: [initLat, initLng],
        zoom: hasPoint ? 9 : parseInt(wrap.dataset.defaultZoom || '6', 10),
        controls: ['zoomControl', 'searchControl', 'typeSelector'],
      }, {
        suppressMapOpenBlock: true,
      });

      let marker = null;
      let circle = null;

      const syncVisual = () => {
        const lat = parseFloat(latInput.value);
        const lng = parseFloat(lngInput.value);

        if (marker) { map.geoObjects.remove(marker); marker = null; }
        if (circle) { map.geoObjects.remove(circle); circle = null; }

        if (Number.isNaN(lat) || Number.isNaN(lng)) return;

        marker = new window.ymaps.Placemark([lat, lng], {}, {
          draggable: true,
          preset: 'islands#darkOrangeCircleDotIcon',
        });
        marker.events.add('dragend', () => {
          const coords = marker.geometry.getCoordinates();
          latInput.value = coords[0].toFixed(6);
          lngInput.value = coords[1].toFixed(6);
          syncVisual();
        });
        map.geoObjects.add(marker);

        const prec = precInput?.value || '';
        const rad = parseInt(radiusInput?.value || '0', 10);
        if (rad > 0 && ['locality', 'district', 'region'].includes(prec)) {
          circle = new window.ymaps.Circle([[lat, lng], rad], {}, {
            fillColor: '#c9a25d22',
            strokeColor: '#c9a25d',
            strokeWidth: 1.5,
            interactivityModel: 'default#transparent',
          });
          map.geoObjects.add(circle);
        }
      };

      map.events.add('click', (e) => {
        const coords = e.get('coords');
        latInput.value = coords[0].toFixed(6);
        lngInput.value = coords[1].toFixed(6);
        syncVisual();
      });

      [latInput, lngInput, radiusInput, precInput].forEach((el) => {
        el?.addEventListener('change', syncVisual);
      });

      document.addEventListener('joomla.tab.shown', () => map.container.fitToViewport());
      window.setTimeout(() => map.container.fitToViewport(), 350);
      syncVisual();
    });
  });
};

if (document.querySelector('[data-pzs-coords]')) {
  initCoordsPickers();
}

// 2. Drag-and-drop загрузчик фотогалереи с автоконвертацией в WebP
document.querySelectorAll('[data-pzs-gallery]').forEach((wrap) => {
  const hiddenInput = wrap.querySelector('input[type="hidden"]');
  const dropzone = wrap.querySelector('[data-pzs-dropzone]');
  const fileInput = wrap.querySelector('[data-pzs-file-input]');
  const browseBtn = wrap.querySelector('[data-pzs-browse]');
  const listEl = wrap.querySelector('[data-pzs-gallery-list]');
  const statusEl = wrap.querySelector('[data-pzs-upload-status]');

  const uploadUrl = wrap.dataset.uploadUrl;
  const rootUrl = wrap.dataset.rootUrl || '/';
  const viewTypes = JSON.parse(wrap.dataset.viewTypes || '{}');
  const labelMain = wrap.dataset.labelMain || 'Main';
  const labelDelete = wrap.dataset.labelDelete || 'Delete';

  let items = [];
  try {
    items = JSON.parse(hiddenInput.value || '[]');
    if (!Array.isArray(items)) items = [];
  } catch {
    items = [];
  }

  const persist = () => {
    hiddenInput.value = JSON.stringify(items);
  };

  const render = () => {
    listEl.innerHTML = '';

    items.forEach((item, index) => {
      const col = document.createElement('div');
      col.className = 'col-12 col-sm-6 col-md-4 col-xl-3';

      const typeOpts = Object.entries(viewTypes)
        .map(([k, v]) => `<option value="${k}"${item.type === k ? ' selected' : ''}>${v}</option>`)
        .join('');

      const imgSrc = item.thumb || item.src || '';
      const fullImg = imgSrc.startsWith('http') ? imgSrc : `${rootUrl}${imgSrc.replace(/^\/+/, '')}`;

      col.innerHTML = `
        <div class="card h-100 pzs-gallery-card">
          <div class="p-2">
            <img src="${fullImg}" alt="">
          </div>
          <div class="card-body p-2 d-flex flex-column gap-2">
            <select class="form-select form-select-sm" data-field="type">${typeOpts}</select>
            <input type="text" class="form-control form-control-sm" data-field="caption" placeholder="Подпись..." value="${(item.caption || '').replace(/"/g, '&quot;')}">
            <input type="text" class="form-control form-control-sm" data-field="credit" placeholder="Источник / фотограф..." value="${(item.credit || '').replace(/"/g, '&quot;')}">
            <div class="d-flex justify-content-between gap-1 mt-auto pt-1">
              <div class="btn-group btn-group-sm">
                <button type="button" class="btn btn-outline-secondary" data-action="up" ${index === 0 ? 'disabled' : ''}>&larr;</button>
                <button type="button" class="btn btn-outline-secondary" data-action="down" ${index === items.length - 1 ? 'disabled' : ''}>&rarr;</button>
              </div>
              <button type="button" class="btn btn-sm btn-outline-primary" data-action="main">${labelMain}</button>
              <button type="button" class="btn btn-sm btn-outline-danger" data-action="delete">&times;</button>
            </div>
          </div>
        </div>
      `;

      col.querySelectorAll('[data-field]').forEach((input) => {
        input.addEventListener('input', () => {
          items[index][input.dataset.field] = input.value;
          persist();
        });
      });

      col.querySelector('[data-action="up"]')?.addEventListener('click', () => {
        if (index > 0) {
          [items[index - 1], items[index]] = [items[index], items[index - 1]];
          persist();
          render();
        }
      });

      col.querySelector('[data-action="down"]')?.addEventListener('click', () => {
        if (index < items.length - 1) {
          [items[index + 1], items[index]] = [items[index], items[index + 1]];
          persist();
          render();
        }
      });

      col.querySelector('[data-action="main"]')?.addEventListener('click', () => {
        const mainField = document.getElementById('jform_main_image');
        if (mainField) {
          mainField.value = item.src;
          mainField.dispatchEvent(new Event('change', { bubbles: true }));
        }
        statusEl.textContent = `Установлено как главное: ${item.src}`;
      });

      col.querySelector('[data-action="delete"]')?.addEventListener('click', () => {
        items.splice(index, 1);
        persist();
        render();
      });

      listEl.appendChild(col);
    });
  };

  const uploadFiles = async (files) => {
    for (const file of files) {
      statusEl.textContent = `Загрузка ${file.name}...`;
      const fd = new FormData();
      fd.append('file', file);
      const idInput = document.getElementById('jform_id');
      fd.append('exhibit_id', idInput?.value || '0');

      try {
        const res = await fetch(uploadUrl, { method: 'POST', body: fd });
        const json = await res.json();
        if (!json.success || !json.data) {
          statusEl.textContent = `Ошибка: ${json.message || 'upload failed'}`;
          continue;
        }
        items.push({
          src: json.data.src,
          thumb: json.data.thumb,
          type: 'front',
          caption: '',
          credit: '',
        });
        const mainField = document.getElementById('jform_main_image');
        if (mainField && !mainField.value) {
          mainField.value = json.data.src;
        }
        persist();
        render();
        statusEl.textContent = `Загружено: ${json.data.src}`;
      } catch (err) {
        statusEl.textContent = `Ошибка загрузки: ${err.message}`;
      }
    }
  };

  browseBtn?.addEventListener('click', () => fileInput?.click());
  fileInput?.addEventListener('change', () => {
    if (fileInput.files?.length) uploadFiles([...fileInput.files]);
    fileInput.value = '';
  });

  ['dragenter', 'dragover'].forEach((ev) => {
    dropzone?.addEventListener(ev, (e) => {
      e.preventDefault();
      dropzone.classList.add('is-dragover');
    });
  });
  ['dragleave', 'drop'].forEach((ev) => {
    dropzone?.addEventListener(ev, (e) => {
      e.preventDefault();
      dropzone.classList.remove('is-dragover');
    });
  });
  dropzone?.addEventListener('drop', (e) => {
    if (e.dataTransfer?.files?.length) uploadFiles([...e.dataTransfer.files]);
  });

  render();
});

// 3. Drag-and-drop AJAX-загрузчик PDF для публикаций
document.querySelectorAll('[data-pzs-pdf-uploader]').forEach((wrap) => {
  const hiddenInput = wrap.querySelector('input[type="hidden"]');
  const fileInput = wrap.querySelector('[data-pzs-pdf-input]');
  const dropzone = wrap.querySelector('[data-pzs-pdf-dropzone]');
  const browseBtn = wrap.querySelector('[data-pzs-pdf-browse]');
  const cardEl = wrap.querySelector('[data-pzs-pdf-card]');
  const progressWrap = wrap.querySelector('[data-pzs-pdf-progress]');
  const progressBar = wrap.querySelector('[data-pzs-pdf-bar]');
  const statusEl = wrap.querySelector('[data-pzs-pdf-status]');

  const uploadUrl = wrap.dataset.uploadUrl;
  const rootUrl = wrap.dataset.rootUrl || '/';
  const labelOpen = wrap.dataset.labelOpen || 'Open PDF';
  const labelReplace = wrap.dataset.labelReplace || 'Replace';
  const labelRemove = wrap.dataset.labelRemove || 'Remove';

  let currentPath = (hiddenInput?.value || '').trim();
  let currentSize = (wrap.dataset.initialSize || '').trim();

  const esc = (s) => String(s || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/"/g, '&quot;');

  const render = () => {
    if (!currentPath) {
      cardEl?.classList.add('d-none');
      dropzone?.classList.remove('d-none');
      if (cardEl) cardEl.innerHTML = '';
      return;
    }

    const fileName = currentPath.split('/').pop() || currentPath;
    const href = currentPath.startsWith('http') ? currentPath : `${rootUrl}${currentPath.replace(/^\/+/, '')}`;

    dropzone?.classList.add('d-none');
    cardEl?.classList.remove('d-none');
    if (cardEl) {
      cardEl.innerHTML = `
        <div class="card-body p-3">
          <div class="d-flex align-items-start gap-2 mb-2">
            <span class="badge bg-danger flex-shrink-0 mt-1">PDF</span>
            <div class="min-w-0 flex-grow-1">
              <div class="fw-semibold text-break small">${esc(fileName)}</div>
              <div class="text-muted text-break" style="font-size: 0.74rem;">${esc(currentPath)}${currentSize ? ` &bull; ${esc(currentSize)}` : ''}</div>
            </div>
          </div>
          <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-sm btn-outline-primary" href="${esc(href)}" target="_blank" rel="noopener">${esc(labelOpen)} &nearr;</a>
            <button type="button" class="btn btn-sm btn-outline-secondary" data-pzs-pdf-replace>${esc(labelReplace)}</button>
            <button type="button" class="btn btn-sm btn-outline-danger ms-auto" data-pzs-pdf-remove>${esc(labelRemove)}</button>
          </div>
        </div>
      `;

      cardEl.querySelector('[data-pzs-pdf-replace]')?.addEventListener('click', () => fileInput?.click());
      cardEl.querySelector('[data-pzs-pdf-remove]')?.addEventListener('click', () => {
        currentPath = '';
        currentSize = '';
        if (hiddenInput) hiddenInput.value = '';
        if (statusEl) statusEl.textContent = '';
        render();
      });
    }
  };

  const uploadPdf = (file) => {
    if (!file) return;
    if (!file.name.toLowerCase().endsWith('.pdf') && file.type !== 'application/pdf') {
      if (statusEl) {
        statusEl.className = 'small mt-2 text-danger';
        statusEl.textContent = 'Только файлы PDF (.pdf)';
      }
      return;
    }

    const fd = new FormData();
    fd.append('file', file);
    const aliasEl = document.getElementById('jform_alias');
    const titleEl = document.getElementById('jform_title');
    fd.append('slug', (aliasEl?.value || titleEl?.value || '').trim());

    progressWrap?.classList.remove('d-none');
    if (progressBar) progressBar.style.width = '0%';
    if (statusEl) {
      statusEl.className = 'small mt-2 text-muted';
      statusEl.textContent = `Загрузка ${file.name}...`;
    }

    const xhr = new XMLHttpRequest();
    xhr.open('POST', uploadUrl, true);
    xhr.upload.onprogress = (ev) => {
      if (ev.lengthComputable && progressBar) {
        const pct = Math.round((ev.loaded / ev.total) * 100);
        progressBar.style.width = `${pct}%`;
      }
    };
    xhr.onload = () => {
      progressWrap?.classList.add('d-none');
      try {
        const json = JSON.parse(xhr.responseText || '{}');
        if (!json.success || !json.data?.path) {
          throw new Error(json.message || 'Upload failed');
        }
        currentPath = json.data.path;
        currentSize = json.data.size_human || '';
        if (hiddenInput) hiddenInput.value = currentPath;
        if (statusEl) {
          statusEl.className = 'small mt-2 text-success';
          statusEl.textContent = `PDF загружен (${currentSize || json.data.name})`;
        }
        render();
      } catch (err) {
        if (statusEl) {
          statusEl.className = 'small mt-2 text-danger';
          statusEl.textContent = `Ошибка: ${err.message}`;
        }
      }
    };
    xhr.onerror = () => {
      progressWrap?.classList.add('d-none');
      if (statusEl) {
        statusEl.className = 'small mt-2 text-danger';
        statusEl.textContent = 'Ошибка сети при загрузке PDF';
      }
    };
    xhr.send(fd);
  };

  browseBtn?.addEventListener('click', () => fileInput?.click());
  fileInput?.addEventListener('change', () => {
    if (fileInput.files?.[0]) uploadPdf(fileInput.files[0]);
    fileInput.value = '';
  });

  ['dragenter', 'dragover'].forEach((ev) => {
    wrap.addEventListener(ev, (e) => {
      e.preventDefault();
      dropzone?.classList.add('is-dragover');
    });
  });
  ['dragleave', 'drop'].forEach((ev) => {
    wrap.addEventListener(ev, (e) => {
      e.preventDefault();
      dropzone?.classList.remove('is-dragover');
    });
  });
  wrap.addEventListener('drop', (e) => {
    const f = e.dataTransfer?.files?.[0];
    if (f) uploadPdf(f);
  });

  render();
});
