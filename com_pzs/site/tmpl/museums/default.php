<?php

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;

$root    = rtrim(Uri::root(), '/') . '/';
$items   = $this->items ?: [];
$summary = $this->storageSummary ?: [];
$e       = static fn ($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$totalExhibits = array_sum($summary);
$activeMuseums = 0;
foreach ($items as $m) {
    if ((int) ($m->exhibits_count ?? 0) > 0) {
        $activeMuseums++;
    }
}

$museumCoords = [
    'pkm'         => [58.018793, 56.246654, 'ул. Монастырская, 11'],
    'chkm'        => [60.401758, 56.480124, 'ул. Юргановская, 69'],
    'hermitage'   => [59.941594, 30.316512, 'Дворцовая наб., 34'],
    'gim'         => [55.755323, 37.617882, 'Красная пл., 1'],
    'bihm'        => [59.409648, 56.791445, 'пр. Ленина, 43'],
    'kpokm'       => [59.010630, 54.665421, 'ул. 8 Марта, 27'],
    'pgniu'       => [58.008418, 56.187982, 'ул. Букирева, 15'],
    'sokm'        => [56.840853, 60.622421, 'пр. Ленина, 69/10'],
    'pghg'        => [58.019300, 56.252111, 'ул. Советская, 1, корп. 5'],
    'nmrk'        => [61.669473, 50.838148, 'ул. Коммунистическая, 6'],
    'kunstkamera' => [59.941528, 30.303677, 'Университетская наб., 3'],
    'finna'       => [60.174967, 24.931775, 'Mannerheimintie 34'],
    'pggpu'       => [58.008508, 56.251613, 'ул. Сибирская, 24'],
    'nmrt'        => [55.795322, 49.110928, 'ул. Кремлёвская, 2'],
    'kfu'         => [55.790960, 49.119065, 'ул. Кремлёвская, 18'],
    'iaet'        => [54.833210, 83.103418, 'ул. Золотодолинская, 4'],
    'mie'         => [56.842764, 60.609582, 'ул. Карла Либкнехта, 26'],
    'vgiamz'      => [58.862380, 60.812420, 'ул. Советская, 6'],
    'ntmz'        => [57.907341, 59.956210, 'пр. Ленина, 1'],
    'chelmuseum'  => [55.169580, 61.399155, 'ул. Труда, 100'],
    'aokm'        => [64.539393, 40.517737, 'наб. Северной Двины, 85/86'],
    'skm'         => [61.247482, 73.404150, 'ул. 30 лет Победы, 21/2'],
    'ngiam'       => [57.492638, 60.222962, 'сквер Демидовых, 3а'],
    'ngkm'        => [55.028215, 82.920389, 'Красный просп., 23'],
    'tokm'        => [56.473068, 84.951973, 'пр. Ленина, 75'],
    'mvk'         => [66.529368, 66.612296, 'ул. Чубынина, 38'],
    'rmpch'       => [62.142297, 73.600370, 'ул. Набережная, 10'],
    'shm'         => [61.247482, 73.404150, 'ул. 30 лет Победы, 21/2'],
    'uraimuseum'  => [60.125720, 64.794580, 'мкр. 2, д. 59'],
    'raduzhny'    => [62.094712, 77.468250, 'мкр. 3, д. 17'],
    'unimuseum'   => [57.752180, 51.491410, 'ул. Ленина, 32'],
    'rerih'       => [59.935562, 30.273836, '18-я линия В.О., д. 1'],
    'vologdamuseum' => [59.224476, 39.883210, 'ул. Сергея Орлова, 15'],
    'nmur'        => [56.854837, 53.214397, 'ул. Коммунаров, 287'],
];
?>
<div class="pzs-museums-page">
    <header class="mb-5">
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-3">
            <div style="max-width: 52rem;">
                <p class="pzs-eyebrow mb-2"><?php echo Text::_('COM_PZS_SITE_MUSEUMS_EYEBROW'); ?></p>
                <h1 class="pzs-display display-5 mb-2"><?php echo Text::_('COM_PZS_SITE_MUSEUMS_TITLE'); ?></h1>
                <p class="text-body-secondary mb-0"><?php echo Text::_('COM_PZS_SITE_MUSEUMS_INTRO'); ?></p>
            </div>
            <div class="d-flex flex-wrap gap-3">
                <div class="pzs-panel px-3 py-2 text-center">
                    <div class="pzs-display h3 mb-0 text-warning-emphasis"><?php echo count($items); ?></div>
                    <div class="pzs-mono text-body-secondary text-uppercase" style="font-size: 0.64rem; letter-spacing: 0.14em;"><?php echo Text::_('COM_PZS_SITE_MUSEUMS_STAT_REPOS'); ?></div>
                </div>
                <div class="pzs-panel px-3 py-2 text-center">
                    <div class="pzs-display h3 mb-0 text-light"><?php echo $totalExhibits; ?></div>
                    <div class="pzs-mono text-body-secondary text-uppercase" style="font-size: 0.64rem; letter-spacing: 0.14em;"><?php echo Text::_('COM_PZS_SITE_EXHIBITS_COUNT'); ?></div>
                </div>
            </div>
        </div>
    </header>

    <div class="row g-4">
        <?php foreach ($items as $museum) :
            $cnt        = (int) ($museum->exhibits_count ?? 0);
            $catalogUrl = Route::_('index.php?option=com_pzs&view=exhibits&museum[]=' . (int) $museum->id);
            $mapUrl     = Route::_('index.php?option=com_pzs&view=map&museum[]=' . (int) $museum->id);
            $website    = trim((string) ($museum->website ?? ''));
            $hostLabel  = $website !== '' ? preg_replace('#^https?://(www\.)?#i', '', rtrim($website, '/')) : '';
            $samples    = (array) ($museum->sample_exhibits ?? []);
            $coords     = $museumCoords[(string) ($museum->alias ?? '')] ?? null;
            ?>
            <div class="col-12 col-md-6 col-xl-4">
                <article class="pzs-panel p-4 h-100 d-flex flex-column<?php echo $cnt > 0 ? ' border-warning-subtle' : ''; ?>">
                    <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <?php if (!empty($museum->short_name)) : ?>
                                <span class="badge bg-dark border pzs-mono text-warning-emphasis"><?php echo $e($museum->short_name); ?></span>
                            <?php endif; ?>
                            <?php if (!empty($museum->city)) : ?>
                                <span class="pzs-mono small text-body-secondary"><?php echo $e($museum->city); ?></span>
                            <?php endif; ?>
                        </div>
                        <span class="pzs-mono small <?php echo $cnt > 0 ? 'text-warning-emphasis' : 'text-body-secondary opacity-50'; ?>">
                            <?php echo $cnt; ?> <?php echo Text::_('COM_PZS_SITE_EXHIBITS_COUNT'); ?>
                        </span>
                    </div>

                    <h2 class="h5 pzs-display mb-3"><?php echo $e($museum->title); ?></h2>

                    <?php if (!empty($samples)) : ?>
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <?php foreach ($samples as $ex) :
                                $exUrl = Route::_('index.php?option=com_pzs&view=exhibit&id=' . (int) $ex->id . ':' . $ex->alias);
                                $exImg = !empty($ex->teaser_path) ? $root . $ex->teaser_path : '';
                                ?>
                                <a
                                    href="<?php echo $e($exUrl); ?>"
                                    class="d-inline-flex align-items-center justify-content-center rounded border p-1"
                                    style="width: 56px; height: 56px; background: rgba(7, 13, 14, 0.72); border-color: rgba(214, 228, 228, 0.14) !important;"
                                    title="<?php echo $e(trim(($ex->catalog_code ? $ex->catalog_code . ' — ' : '') . $ex->title)); ?>"
                                >
                                    <?php if ($exImg) : ?>
                                        <img src="<?php echo $e($exImg); ?>" alt="<?php echo $e($ex->title); ?>" loading="lazy" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                    <?php endif; ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <div class="mt-auto pt-3 border-top d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <?php if ($website !== '') : ?>
                            <a class="small text-decoration-none pzs-mono text-warning-emphasis" href="<?php echo $e($website); ?>" target="_blank" rel="noopener">
                                <?php echo $e($hostLabel); ?> &nearr;
                            </a>
                        <?php else : ?>
                            <span class="small text-body-secondary pzs-mono">—</span>
                        <?php endif; ?>

                        <div class="d-flex align-items-center gap-2">
                            <?php if ($coords !== null) : ?>
                                <button
                                    type="button"
                                    class="btn pzs-btn-ghost pzs-btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#pzsMuseumMapModal"
                                    data-pzs-museum-map="1"
                                    data-lat="<?php echo $e((string) $coords[0]); ?>"
                                    data-lng="<?php echo $e((string) $coords[1]); ?>"
                                    data-title="<?php echo $e($museum->title); ?>"
                                    data-city="<?php echo $e($museum->city ?? ''); ?>"
                                    data-address="<?php echo $e($coords[2] ?? ''); ?>"
                                    data-short="<?php echo $e($museum->short_name ?? ''); ?>"
                                    data-website="<?php echo $e($website); ?>"
                                    data-host="<?php echo $e($hostLabel); ?>"
                                    data-catalog-url="<?php echo $e($cnt > 0 ? $catalogUrl : ''); ?>"
                                    data-finds-map-url="<?php echo $e($cnt > 0 ? $mapUrl : ''); ?>"
                                    title="<?php echo $e(Text::_('COM_PZS_SITE_SHOW_ON_MAP')); ?>"
                                    aria-label="<?php echo $e(Text::_('COM_PZS_SITE_SHOW_ON_MAP') . ': ' . $museum->title); ?>"
                                >
                                    <span class="ico-pin" aria-hidden="true"></span>
                                </button>
                            <?php endif; ?>
                            <?php if ($cnt > 0) : ?>
                                <a class="btn pzs-btn-gold pzs-btn-sm" href="<?php echo $e($catalogUrl); ?>">
                                    <?php echo Text::_('COM_PZS_SITE_MUSEUMS_VIEW_ITEMS'); ?> &rarr;
                                </a>
                            <?php else : ?>
                                <span class="small text-body-secondary pzs-mono"><?php echo Text::_('COM_PZS_SITE_MUSEUMS_PENDING'); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>

    <section class="pzs-panel p-4 p-lg-5 mt-5">
        <div class="row g-4 align-items-center">
            <div class="col-12 col-lg-8">
                <p class="pzs-eyebrow mb-2"><?php echo Text::_('COM_PZS_SITE_MUSEUMS_COOP_EYEBROW'); ?></p>
                <h2 class="h4 pzs-display mb-2"><?php echo Text::_('COM_PZS_SITE_MUSEUMS_COOP_TITLE'); ?></h2>
                <p class="text-body-secondary mb-0"><?php echo Text::_('COM_PZS_SITE_MUSEUMS_COOP_TEXT'); ?></p>
            </div>
            <div class="col-12 col-lg-4 text-lg-end">
                <a class="btn pzs-btn-gold" href="<?php echo Route::_('index.php?option=com_pzs&view=exhibits'); ?>">
                    <?php echo Text::_('COM_PZS_SITE_CATALOG_TITLE'); ?> &rarr;
                </a>
            </div>
        </div>
    </section>
</div>

<div class="modal fade pzs-search-modal" id="pzsMuseumMapModal" tabindex="-1" aria-labelledby="pzsMuseumMapTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header border-bottom">
                <div class="pe-3">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                        <span class="badge bg-dark border pzs-mono text-warning-emphasis" data-pzs-mm-short hidden></span>
                        <span class="pzs-mono small text-body-secondary" data-pzs-mm-city></span>
                        <span class="pzs-mono small text-body-secondary opacity-75" data-pzs-mm-coords></span>
                    </div>
                    <h2 class="modal-title h5 pzs-display mb-0" id="pzsMuseumMapTitle"></h2>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?php echo $e(Text::_('JCLOSE')); ?>"></button>
            </div>
            <div class="modal-body p-0">
                <div id="pzsMuseumModalCanvas" style="width: 100%; height: 440px;"></div>
            </div>
            <div class="modal-footer border-top justify-content-between">
                <a class="small text-decoration-none pzs-mono text-warning-emphasis" data-pzs-mm-website href="#" target="_blank" rel="noopener" hidden></a>
                <div class="d-flex flex-wrap gap-2 ms-auto">
                    <a class="btn pzs-btn-ghost pzs-btn-sm" data-pzs-mm-finds href="#" hidden><?php echo Text::_('COM_PZS_SITE_SHOW_ON_MAP'); ?></a>
                    <a class="btn pzs-btn-gold pzs-btn-sm" data-pzs-mm-catalog href="#" hidden><?php echo Text::_('COM_PZS_SITE_MUSEUMS_VIEW_ITEMS'); ?> &rarr;</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(() => {
  const modalEl = document.getElementById('pzsMuseumMapModal');
  const canvasEl = document.getElementById('pzsMuseumModalCanvas');
  if (!modalEl || !canvasEl) return;

  if (modalEl.parentElement !== document.body) {
    document.body.appendChild(modalEl);
  }

  const titleEl = modalEl.querySelector('#pzsMuseumMapTitle');
  const shortEl = modalEl.querySelector('[data-pzs-mm-short]');
  const cityEl = modalEl.querySelector('[data-pzs-mm-city]');
  const coordsEl = modalEl.querySelector('[data-pzs-mm-coords]');
  const webEl = modalEl.querySelector('[data-pzs-mm-website]');
  const findsEl = modalEl.querySelector('[data-pzs-mm-finds]');
  const catalogEl = modalEl.querySelector('[data-pzs-mm-catalog]');

  let map = null;
  let placemark = null;
  let current = null;

  const renderMap = () => {
    if (!current || typeof window.ymaps === 'undefined') return;
    window.ymaps.ready(() => {
      const center = [current.lat, current.lng];
      if (!map) {
        map = new window.ymaps.Map(canvasEl, {
          center,
          zoom: 15,
          controls: ['zoomControl', 'fullscreenControl'],
        }, { suppressMapOpenBlock: true });
      } else {
        map.setCenter(center, 15);
      }

      if (placemark) {
        map.geoObjects.remove(placemark);
      }
      placemark = new window.ymaps.Placemark(center, {
        balloonContentHeader: current.title,
        balloonContentBody: [current.city, current.address].filter(Boolean).join(', '),
      }, {
        preset: 'islands#darkOrangeDotIcon',
      });
      map.geoObjects.add(placemark);
      map.container.fitToViewport();
    });
  };

  modalEl.addEventListener('show.bs.modal', (ev) => {
    const btn = ev.relatedTarget;
    if (!btn) return;
    current = {
      lat: parseFloat(btn.dataset.lat || '58.0155'),
      lng: parseFloat(btn.dataset.lng || '56.2452'),
      title: btn.dataset.title || '',
      city: btn.dataset.city || '',
      address: btn.dataset.address || '',
      short: btn.dataset.short || '',
      website: btn.dataset.website || '',
      host: btn.dataset.host || '',
      catalogUrl: btn.dataset.catalogUrl || '',
      findsUrl: btn.dataset.findsMapUrl || '',
    };

    if (titleEl) titleEl.textContent = current.title;
    if (shortEl) {
      shortEl.textContent = current.short;
      shortEl.hidden = !current.short;
    }
    if (cityEl) cityEl.textContent = [current.city, current.address].filter(Boolean).join(', ');
    if (coordsEl) coordsEl.textContent = `${current.lat.toFixed(4)}°, ${current.lng.toFixed(4)}°`;

    if (webEl) {
      webEl.href = current.website || '#';
      webEl.innerHTML = current.host ? `${current.host} &nearr;` : '';
      webEl.hidden = !current.website;
    }
    if (findsEl) {
      findsEl.href = current.findsUrl || '#';
      findsEl.hidden = !current.findsUrl;
    }
    if (catalogEl) {
      catalogEl.href = current.catalogUrl || '#';
      catalogEl.hidden = !current.catalogUrl;
    }
  });

  modalEl.addEventListener('shown.bs.modal', () => {
    if (typeof window.ymaps === 'undefined') {
      const t = window.setInterval(() => {
        if (typeof window.ymaps !== 'undefined') {
          window.clearInterval(t);
          renderMap();
        }
      }, 100);
      return;
    }
    renderMap();
  });
})();
</script>
