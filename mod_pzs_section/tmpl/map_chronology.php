<?php

\defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;

$app = Factory::getApplication();
$app->getLanguage()->load('com_pzs', JPATH_SITE . '/components/com_pzs');

$pzsParams = ComponentHelper::getParams('com_pzs');
$langTag   = $app->getLanguage()->getTag();
$ymLang    = str_starts_with(strtolower($langTag), 'en') ? 'en_US' : 'ru_RU';
$apiKey    = trim((string) $pzsParams->get('yandex_api_key', ''));
$ymUrl     = 'https://api-maps.yandex.ru/2.1/?lang=' . $ymLang . ($apiKey !== '' ? '&apikey=' . rawurlencode($apiKey) : '');

$wa = $app->getDocument()->getWebAssetManager();
$wa->getRegistry()->addExtensionRegistryFile('com_pzs');
$wa->registerAndUseScript('com_pzs.ymaps', $ymUrl, [], ['defer' => true]);
$wa->useStyle('com_pzs.site');

$data     = $sectionData ?? [];
$cultures = (array) ($data['cultures'] ?? []);
$sites    = (array) ($data['sites'] ?? []);

$stepNum = trim((string) $params->get('step_num', '03 / 05')) ?: '03 / 05';
$eyebrow = trim((string) $params->get('eyebrow_override', '')) ?: Text::_('MOD_PZS_SECTION_MAP_EYEBROW');
$heading = trim((string) $params->get('heading_override', '')) ?: Text::_('MOD_PZS_SECTION_MAP_HEADING');

$mapUrl      = Route::_('index.php?option=com_pzs&view=map');
$culturesUrl = Route::_('index.php?option=com_pzs&view=cultures');
$e           = static fn ($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

// Общий диапазон эпох для пропорциональной визуальной шкалы (-700 .. 1500)
$minY = -700;
$maxY = 1500;
$span = max(1, $maxY - $minY);

// Подготовка точек для JS-карты
$mapPoints = [];
foreach ($sites as $s) {
    $mapPoints[] = [
        'id'            => (int) $s->id,
        'title'         => (string) $s->title,
        'district'      => (string) ($s->district ?? ''),
        'basin'         => (string) ($s->river_basin ?? ''),
        'lat'           => (float) $s->lat,
        'lng'           => (float) $s->lng,
        'precision'     => (string) ($s->geo_precision ?: 'locality'),
        'radius_m'      => (int) $s->geo_radius_m,
        'count'         => (int) $s->exhibits_count,
        'color'         => (string) $s->color,
        'culture_title' => (string) $s->culture_title,
        'culture_ids'   => $s->culture_ids,
        'url'           => Route::_('index.php?option=com_pzs&view=exhibits&site[]=' . (int) $s->id, false),
    ];
}
$firstPoint = $mapPoints[0] ?? null;
?>
<div id="pzs-home-map" class="pzs-sec pzs-sec--map position-relative overflow-hidden">
    <div class="pzs-sec__grid-bg" aria-hidden="true"></div>

    <div class="pzs-rail pzs-rail--left d-none d-xxl-flex align-items-center gap-3" aria-hidden="true">
        <span class="pzs-rail__bar"></span>
        <span class="pzs-mono"><?php echo $e($stepNum); ?> &bull; <?php echo $e(Text::_('MOD_PZS_SECTION_MAP_STEP')); ?></span>
    </div>

    <div class="container-fluid px-4 px-md-5 position-relative pzs-sec__inner">
        <!-- Шапка секции -->
        <div class="d-flex flex-column flex-xl-row align-items-xl-end justify-content-between gap-3 mb-4 pb-1" data-pzs-reveal>
            <div style="max-width: 48rem;">
                <p class="pzs-eyebrow mb-2"><?php echo $e($eyebrow); ?></p>
                <h2 class="pzs-display display-5 text-uppercase mb-0"><?php echo $e($heading); ?></h2>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-3">
                <span class="pzs-mono small text-body-secondary d-none d-md-inline" style="letter-spacing: 0.14em;">
                    <?php echo $e(Text::_('MOD_PZS_SECTION_MAP_SPAN')); ?>
                </span>
                <a class="btn pzs-btn-gold d-inline-flex align-items-center gap-2" href="<?php echo $e($mapUrl); ?>">
                    <span class="ico-pin" aria-hidden="true"></span>
                    <span><?php echo $e(Text::_('MOD_PZS_SECTION_MAP_FULL_BTN')); ?></span>
                    <span class="pzs-btn-arrow" aria-hidden="true">&rarr;</span>
                </a>
            </div>
        </div>

        <!-- Основная двухколоночная композиция: Карта (7) + Хронологический меридиан (5) -->
        <div class="row g-4 align-items-stretch">
            <!-- Слева: Интерактивная ГИС-карта -->
            <div class="col-12 col-xl-7 d-flex" data-pzs-reveal style="--pzs-stagger: 1;">
                <div class="pzs-home-map-shell pzs-panel position-relative w-100 d-flex flex-column overflow-hidden">
                    <div id="pzsHomeGisMap" class="pzs-gis-map flex-grow-1" style="min-height: 490px;"></div>

                    <?php if ($firstPoint) : ?>
                        <div class="pzs-home-map-card" data-pzs-home-map-card>
                            <div class="d-flex align-items-start justify-content-between gap-3">
                                <div class="min-w-0">
                                    <div class="pzs-mono small mb-1" style="color: var(--pzs-gold-light); font-size: 0.68rem;" data-hm-meta>
                                        <?php echo $e(implode(' • ', array_filter([$firstPoint['basin'], $firstPoint['culture_title']]))); ?>
                                    </div>
                                    <h3 class="h5 pzs-display mb-1 text-truncate" data-hm-title><?php echo $e($firstPoint['title']); ?></h3>
                                    <div class="small text-body-secondary" data-hm-sub>
                                        <?php echo $e($firstPoint['district']); ?>
                                        <?php if ($firstPoint['count'] > 0) : ?>
                                            &bull; <strong class="text-light"><?php echo (int) $firstPoint['count']; ?></strong> <?php echo $e(Text::_('MOD_PZS_SECTION_MAP_EXHIBITS')); ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <a class="btn pzs-btn-ghost pzs-btn-sm flex-shrink-0" href="<?php echo $e($firstPoint['url']); ?>" data-hm-link>
                                    <?php echo $e(Text::_('MOD_PZS_SECTION_MAP_SITE_VIEW')); ?> &rarr;
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Справа: Вертикальный хронологический меридиан культур -->
            <div class="col-12 col-xl-5 d-flex" data-pzs-reveal style="--pzs-stagger: 2;">
                <div class="pzs-panel p-4 w-100 d-flex flex-column">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                        <span class="pzs-eyebrow"><?php echo $e(Text::_('MOD_PZS_SECTION_CHRONO_EYEBROW')); ?></span>
                        <span class="pzs-mono small text-body-secondary"><?php echo \count($cultures); ?></span>
                    </div>

                    <div class="pzs-chrono-list flex-grow-1">
                        <?php foreach ($cultures as $c) :
                            $cUrl   = Route::_('index.php?option=com_pzs&view=culture&id=' . (int) $c->id . ':' . $c->alias);
                            $color  = $c->color_hex ?: '#c9a25d';
                            $df     = (int) ($c->date_from ?? $minY);
                            $dt     = (int) ($c->date_to ?? $maxY);
                            $leftP  = max(0, min(92, round((($df - $minY) / $span) * 100, 1)));
                            $widthP = max(8, min(100 - $leftP, round((($dt - $df) / $span) * 100, 1)));
                            $isPeak = ($c->alias === 'lomovatovo');
                            ?>
                            <a
                                class="pzs-chrono-item<?php echo $isPeak ? ' is-peak' : ''; ?>"
                                href="<?php echo $e($cUrl); ?>"
                                data-pzs-chrono-culture="<?php echo (int) $c->id; ?>"
                                style="--c-color: <?php echo $e($color); ?>;"
                            >
                                <span class="pzs-chrono-item__node" aria-hidden="true"></span>
                                <div class="pzs-chrono-item__body min-w-0 flex-grow-1">
                                    <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                                        <span class="pzs-mono small" style="color: var(--c-color); font-size: 0.7rem;">
                                            <?php echo $e($c->dating_label); ?>
                                        </span>
                                        <span class="pzs-mono small text-body-secondary" style="font-size: 0.7rem;">
                                            <?php echo (int) $c->exhibits_count; ?> &rarr;
                                        </span>
                                    </div>
                                    <div class="pzs-display h6 mb-2 text-light text-truncate">
                                        <?php echo $e($c->title); ?>
                                    </div>
                                    <div class="pzs-chrono-bar" aria-hidden="true">
                                        <span style="left: <?php echo $leftP; ?>%; width: <?php echo $widthP; ?>%; background: <?php echo $e($color); ?>;"></span>
                                    </div>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>

                    <div class="pt-3 mt-3 border-top">
                        <a class="btn pzs-btn-ghost pzs-btn-sm w-100 d-inline-flex align-items-center justify-content-center gap-2" href="<?php echo $e($culturesUrl); ?>">
                            <span><?php echo $e(Text::_('MOD_PZS_SECTION_ALL_CULTURES_BTN')); ?></span>
                            <span class="pzs-btn-arrow" aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($mapPoints)) : ?>
<script>
(function initHomeGisMap() {
  const host = document.getElementById('pzsHomeGisMap');
  if (!host) return;
  if (typeof window.ymaps === 'undefined') {
    window.setTimeout(initHomeGisMap, 160);
    return;
  }

  window.ymaps.ready(() => {
    const pts = <?php echo json_encode($mapPoints, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;
    const labelEx = <?php echo json_encode(Text::_('MOD_PZS_SECTION_MAP_EXHIBITS'), JSON_UNESCAPED_UNICODE); ?>;
    const card = document.querySelector('[data-pzs-home-map-card]');
    const elMeta = card?.querySelector('[data-hm-meta]');
    const elTitle = card?.querySelector('[data-hm-title]');
    const elSub = card?.querySelector('[data-hm-sub]');
    const elLink = card?.querySelector('[data-hm-link]');

    const map = new window.ymaps.Map(host, {
      center: [pts[0].lat, pts[0].lng],
      zoom: 6,
      controls: ['zoomControl', 'typeSelector', 'fullscreenControl'],
    }, { suppressMapOpenBlock: true });

    host.classList.add('pzs-hide-pin-labels');
    map.behaviors.enable('scrollZoom');

    const escHtml = (v) => String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    const clusterLayout = window.ymaps.templateLayoutFactory.createClass(
      '<div class="pzs-ym-cluster"><span>{{ properties.geoObjects.length }}</span></div>'
    );
    const clusterer = new window.ymaps.Clusterer({
      clusterIconLayout: clusterLayout,
      clusterIconShape: { type: 'Circle', coordinates: [0, 0], radius: 22 },
      gridSize: 48,
      zoomMargin: 48,
      groupByCoordinates: false,
      clusterDisableClickZoom: false,
    });
    const placemarks = [];

    const selectPoint = (p) => {
      if (!card) return;
      if (elMeta) elMeta.textContent = [p.basin, p.culture_title].filter(Boolean).join(' • ');
      if (elTitle) elTitle.textContent = p.title;
      if (elSub) {
        elSub.innerHTML = `${p.district ? escHtml(p.district) + ' &bull; ' : ''}<strong class="text-light">${p.count}</strong> ${escHtml(labelEx)}`;
      }
      if (elLink) elLink.setAttribute('href', p.url);
      host.querySelectorAll('[data-hm-pin]').forEach((el) => {
        el.classList.toggle('is-active-pin', Number(el.dataset.hmPin) === Number(p.id));
      });
    };

    pts.forEach((p) => {
      if (p.radius_m > 0 && ['locality', 'district', 'region'].includes(p.precision)) {
        map.geoObjects.add(new window.ymaps.Circle([[p.lat, p.lng], p.radius_m], {}, {
          fillColor: p.color + '22',
          strokeColor: p.color,
          strokeOpacity: 0.65,
          strokeWidth: 1.5,
          strokeStyle: 'shortdash',
          interactivityModel: 'default#transparent',
        }));
      }

      const layout = window.ymaps.templateLayoutFactory.createClass(
        `<div class="pzs-ym-wrap${Number(p.id) === Number(pts[0]?.id) ? ' is-active-pin' : ''}" data-hm-pin="${p.id}"><div class="pzs-ym-pin" style="--pin-color:${p.color};">${p.count > 1 ? p.count : ''}</div><span class="pzs-ym-label">${escHtml(p.title)}</span></div>`
      );
      const pm = new window.ymaps.Placemark([p.lat, p.lng], {
        hintContent: `${p.title} (${p.count})`,
      }, {
        iconLayout: layout,
        iconShape: { type: 'Circle', coordinates: [0, 0], radius: 22 },
      });

      pm.events.add('click', () => {
        selectPoint(p);
        map.panTo([p.lat, p.lng], { duration: 400 });
      });

      clusterer.add(pm);
      placemarks.push({ p, pm });
    });

    host.addEventListener('click', (ev) => {
      const pinEl = ev.target.closest?.('[data-hm-pin]');
      if (!pinEl) return;
      const pid = Number(pinEl.dataset.hmPin);
      const found = pts.find((pt) => Number(pt.id) === pid);
      if (found) selectPoint(found);
    });

    map.geoObjects.add(clusterer);
    if (pts.length > 1) {
      const bounds = clusterer.getBounds();
      if (bounds) {
        map.setBounds(bounds, { checkZoomRange: true, zoomMargin: 56 });
      }
    }

    // При наведении на культуру в хронологии — мягкий фокус на соответствующем памятнике
    document.querySelectorAll('[data-pzs-chrono-culture]').forEach((row) => {
      row.addEventListener('mouseenter', () => {
        const cid = Number(row.dataset.pzsChronoCulture);
        const match = pts.find((pt) => Array.isArray(pt.culture_ids) && pt.culture_ids.includes(cid));
        if (match) selectPoint(match);
      });
    });

    if ('ResizeObserver' in window) {
      new ResizeObserver(() => map.container.fitToViewport()).observe(host);
    }
  });
})();
</script>
<?php endif; ?>
