<?php

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Pzs\Component\Pzs\Site\Helper\DictionaryHelper;

$item = $this->item;
$root = rtrim(Uri::root(), '/') . '/';

$lizardLabels = [
    'left'       => Text::_('COM_PZS_SITE_LIZARD_LEFT'),
    'right'      => Text::_('COM_PZS_SITE_LIZARD_RIGHT'),
    'opposed'    => Text::_('COM_PZS_SITE_LIZARD_OPPOSED'),
    'double'     => Text::_('COM_PZS_SITE_LIZARD_DOUBLE'),
    'two_headed' => Text::_('COM_PZS_SITE_LIZARD_TWO_HEADED'),
];
$storageLabels = [
    'museum'     => Text::_('COM_PZS_SITE_STORAGE_MUSEUM'),
    'university' => Text::_('COM_PZS_SITE_STORAGE_UNIVERSITY'),
    'private'    => Text::_('COM_PZS_SITE_STORAGE_PRIVATE'),
    'lost'       => Text::_('COM_PZS_SITE_STORAGE_LOST'),
];
$castingLabels = DictionaryHelper::getCastingLabels();
$profileLabels = [
    'front'     => Text::_('COM_PZS_SITE_PROFILE_FRONT'),
    'left'      => Text::_('COM_PZS_SITE_PROFILE_LEFT'),
    'right'     => Text::_('COM_PZS_SITE_PROFILE_RIGHT'),
    'symmetric' => Text::_('COM_PZS_SITE_PROFILE_SYMMETRIC'),
];
$borderLabels = [
    'rope'     => Text::_('COM_PZS_SITE_BORDER_ROPE'),
    'smooth'   => Text::_('COM_PZS_SITE_BORDER_SMOOTH'),
    'elk_arch' => Text::_('COM_PZS_SITE_BORDER_ELK_ARCH'),
];
$precisionLabels = DictionaryHelper::getPrecisionLabels();
$motifLabels     = DictionaryHelper::getMotifLabels();

$mainImg = $item->main_image ? $root . ltrim((string) strtok((string) $item->main_image, '#'), '/') : '';
$gostCitation = trim(
    $item->title
    . ($item->catalog_code ? ' [' . $item->catalog_code . ']' : '')
    . ($item->dating_label ? ' // ' . $item->dating_label : '')
    . ($item->site_title ? '. ' . $item->site_title : '')
    . ($item->museum_title ? '. ' . $item->museum_title . ($item->inventory_number ? ', инв. № ' . $item->inventory_number : '') : '')
    . '. Научный каталог «Пермский звериный стиль». URL: ' . Uri::getInstance()->toString()
);

$dims = array_filter([
    $item->dim_h_mm !== null ? $item->dim_h_mm . ' мм (В)' : null,
    $item->dim_w_mm !== null ? $item->dim_w_mm . ' мм (Ш)' : null,
    $item->dim_d_mm !== null ? $item->dim_d_mm . ' мм (Т)' : null,
]);
$compareUrl  = Route::_('index.php?option=com_pzs&view=compare');
$showCompare = (int) $this->params->get('catalog_show_compare', 1) === 1;
$anColsXl    = max(3, min(5, (int) $this->params->get('analogies_cols_xl', 4)));
?>
<article class="pzs-exhibit" data-pzs-compare-url="<?php echo htmlspecialchars($compareUrl, ENT_QUOTES, 'UTF-8'); ?>" data-pzs-compare-label="<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_COMPARE_BTN'), ENT_QUOTES, 'UTF-8'); ?>" data-pzs-compare-clear-label="<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_COMPARE_CLEAR'), ENT_QUOTES, 'UTF-8'); ?>">
    <div class="mb-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
        <a class="small text-decoration-none" href="<?php echo Route::_('index.php?option=com_pzs&view=exhibits'); ?>">&larr; <?php echo Text::_('COM_PZS_SITE_BACK_CATALOG'); ?></a>
        <?php if ($showCompare) : ?>
            <button
                type="button"
                class="btn pzs-btn-ghost pzs-btn-sm d-inline-flex align-items-center gap-2 pzs-compare-toggle"
                data-pzs-compare-btn
                data-id="<?php echo (int) $item->id; ?>"
                data-code="<?php echo htmlspecialchars((string) $item->catalog_code, ENT_QUOTES, 'UTF-8'); ?>"
                data-title="<?php echo htmlspecialchars((string) $item->title, ENT_QUOTES, 'UTF-8'); ?>"
                data-image="<?php echo htmlspecialchars($mainImg, ENT_QUOTES, 'UTF-8'); ?>"
                data-label-add="<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_COMPARE_BTN'), ENT_QUOTES, 'UTF-8'); ?>"
                data-label-added="<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_COMPARE_ADDED'), ENT_QUOTES, 'UTF-8'); ?>"
                aria-pressed="false"
            >
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 10.5 20 7.5"/>
                    <path d="M12 9v10"/>
                    <path d="M9 19h6"/>
                    <path d="M3 14.5a3 3 0 0 0 6 0H3Z"/>
                    <path d="M15 11.5a3 3 0 0 0 6 0h-6Z"/>
                </svg>
                <span data-compare-label><?php echo Text::_('COM_PZS_SITE_COMPARE_BTN'); ?></span>
            </button>
        <?php endif; ?>
    </div>

    <div class="row g-4 g-lg-5 align-items-start">
        <?php
        $viewTypeLabels = [
            'front'    => Text::_('COM_PZS_VIEW_TYPE_FRONT'),
            'back'     => Text::_('COM_PZS_VIEW_TYPE_BACK'),
            'cutout'   => Text::_('COM_PZS_VIEW_TYPE_CUTOUT'),
            'original' => Text::_('COM_PZS_VIEW_TYPE_ORIGINAL'),
            'drawing'  => Text::_('COM_PZS_VIEW_TYPE_DRAWING'),
            'macro'    => Text::_('COM_PZS_VIEW_TYPE_MACRO'),
            'xray'     => Text::_('COM_PZS_VIEW_TYPE_XRAY'),
        ];

        $mediaSlides  = [];
        $seenSrcs     = [];
        $mainCleanRel = $item->main_image ? ltrim((string) strtok((string) $item->main_image, '#'), '/') : '';

        // Если основное фото есть и оно уже присутствует в галерее — берём его метаданные оттуда
        $mainFromGallery = null;
        foreach ($item->gallery_items as $g) {
            $gRel = ltrim((string) strtok((string) ($g['src'] ?? ''), '#'), '/');
            if ($mainCleanRel !== '' && $gRel === $mainCleanRel) {
                $mainFromGallery = $g;
                break;
            }
        }

        if ($mainImg !== '') {
            $mediaSlides[] = [
                'src'     => $mainImg,
                'thumb'   => $mainFromGallery && !empty($mainFromGallery['thumb'])
                    ? $root . ltrim((string) strtok((string) $mainFromGallery['thumb'], '#'), '/')
                    : $mainImg,
                'type'    => (string) ($mainFromGallery['type'] ?? ''),
                'caption' => (string) ($mainFromGallery['caption'] ?? ''),
                'credit'  => (string) ($mainFromGallery['credit'] ?? ''),
            ];
            $seenSrcs[$mainCleanRel] = true;
        }

        foreach ($item->gallery_items as $g) {
            $gRel = ltrim((string) strtok((string) ($g['src'] ?? ''), '#'), '/');
            if ($gRel === '' || isset($seenSrcs[$gRel])) {
                continue;
            }
            $seenSrcs[$gRel] = true;
            $tRel            = ltrim((string) strtok((string) ($g['thumb'] ?? $gRel), '#'), '/');
            $mediaSlides[]   = [
                'src'     => $root . $gRel,
                'thumb'   => $root . ($tRel !== '' ? $tRel : $gRel),
                'type'    => (string) ($g['type'] ?? ''),
                'caption' => (string) ($g['caption'] ?? ''),
                'credit'  => (string) ($g['credit'] ?? ''),
            ];
        }

        $slidesCount = count($mediaSlides);
        $baseCaption = trim(($item->catalog_code ? $item->catalog_code . ' — ' : '') . $item->title);
        ?>
        <div class="col-12 col-lg-5">
            <div class="pzs-exhibit-gallery"<?php echo $slidesCount > 1 ? ' data-pzs-exhibit-gallery' : ''; ?>>
                <div class="pzs-panel pzs-exhibit-stage p-3 p-sm-4 text-center mb-3 position-relative">
                    <?php if ($slidesCount > 1) : ?>
                        <div class="swiper pzs-exhibit-swiper" data-pzs-exhibit-main>
                            <div class="swiper-wrapper">
                                <?php foreach ($mediaSlides as $sIdx => $slide) :
                                    $typeLabel  = $viewTypeLabels[$slide['type']] ?? '';
                                    $captionParts = array_filter([$baseCaption, $typeLabel, $slide['caption'], $slide['credit']]);
                                    $fbCaption  = implode(' • ', $captionParts);
                                    ?>
                                    <div class="swiper-slide pzs-exhibit-slide">
                                        <?php if ($typeLabel !== '') : ?>
                                            <span class="pzs-exhibit-slide-badge"><?php echo htmlspecialchars($typeLabel, ENT_QUOTES, 'UTF-8'); ?></span>
                                        <?php endif; ?>
                                        <a href="<?php echo htmlspecialchars($slide['src'], ENT_QUOTES, 'UTF-8'); ?>" data-fancybox="pzs-exhibit" data-caption="<?php echo htmlspecialchars($fbCaption, ENT_QUOTES, 'UTF-8'); ?>" class="d-flex align-items-center justify-content-center w-100 h-100">
                                            <img src="<?php echo htmlspecialchars($slide['src'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($slide['caption'] ?: $item->title, ENT_QUOTES, 'UTF-8'); ?>" class="img-fluid pzs-exhibit__photo"<?php echo $sIdx > 0 ? ' loading="lazy"' : ''; ?>>
                                        </a>
                                        <?php if ($slide['caption'] !== '' || $slide['credit'] !== '') : ?>
                                            <div class="pzs-exhibit-slide-caption small text-body-secondary mt-2">
                                                <?php echo htmlspecialchars(implode(' — ', array_filter([$slide['caption'], $slide['credit']])), ENT_QUOTES, 'UTF-8'); ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <button type="button" class="pzs-swiper-btn pzs-exhibit-nav pzs-exhibit-nav--prev" data-pzs-exhibit-prev aria-label="<?php echo htmlspecialchars(Text::_('JPREVIOUS'), ENT_QUOTES, 'UTF-8'); ?>">&larr;</button>
                        <button type="button" class="pzs-swiper-btn pzs-exhibit-nav pzs-exhibit-nav--next" data-pzs-exhibit-next aria-label="<?php echo htmlspecialchars(Text::_('JNEXT'), ENT_QUOTES, 'UTF-8'); ?>">&rarr;</button>
                        <span class="pzs-exhibit-counter pzs-mono" data-pzs-exhibit-counter>1 / <?php echo $slidesCount; ?></span>
                        <button type="button" class="pzs-card-action position-absolute" style="top: 0.85rem; right: 0.85rem; z-index: 5;" data-pzs-exhibit-zoom title="<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_ZOOM_PHOTO'), ENT_QUOTES, 'UTF-8'); ?>" aria-label="<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_ZOOM_PHOTO'), ENT_QUOTES, 'UTF-8'); ?>">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="11" cy="11" r="7"/>
                                <path d="m20 20-3.5-3.5"/>
                                <path d="M11 8v6M8 11h6"/>
                            </svg>
                        </button>
                    <?php elseif ($slidesCount === 1) :
                        $slide     = $mediaSlides[0];
                        $typeLabel = $viewTypeLabels[$slide['type']] ?? '';
                        $fbCaption = implode(' • ', array_filter([$baseCaption, $typeLabel, $slide['caption'], $slide['credit']]));
                        ?>
                        <?php if ($typeLabel !== '') : ?>
                            <span class="pzs-exhibit-slide-badge"><?php echo htmlspecialchars($typeLabel, ENT_QUOTES, 'UTF-8'); ?></span>
                        <?php endif; ?>
                        <a id="pzsMainPhotoLink" href="<?php echo htmlspecialchars($slide['src'], ENT_QUOTES, 'UTF-8'); ?>" data-fancybox="pzs-exhibit" data-caption="<?php echo htmlspecialchars($fbCaption, ENT_QUOTES, 'UTF-8'); ?>" class="d-inline-block">
                            <img id="pzsMainPhoto" src="<?php echo htmlspecialchars($slide['src'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($slide['caption'] ?: $item->title, ENT_QUOTES, 'UTF-8'); ?>" class="img-fluid pzs-exhibit__photo">
                        </a>
                        <a href="<?php echo htmlspecialchars($slide['src'], ENT_QUOTES, 'UTF-8'); ?>" class="pzs-card-action position-absolute" style="top: 0.85rem; right: 0.85rem;" onclick="event.preventDefault(); document.getElementById('pzsMainPhotoLink')?.click();" title="<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_ZOOM_PHOTO'), ENT_QUOTES, 'UTF-8'); ?>" aria-label="<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_ZOOM_PHOTO'), ENT_QUOTES, 'UTF-8'); ?>">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="11" cy="11" r="7"/>
                                <path d="m20 20-3.5-3.5"/>
                                <path d="M11 8v6M8 11h6"/>
                            </svg>
                        </a>
                    <?php else : ?>
                        <div class="py-5 text-body-secondary pzs-mono"><?php echo Text::_('COM_PZS_SITE_NO_PHOTO'); ?></div>
                    <?php endif; ?>
                </div>

                <?php if ($slidesCount > 1) : ?>
                    <div class="swiper pzs-exhibit-thumbs" data-pzs-exhibit-thumbs>
                        <div class="swiper-wrapper">
                            <?php foreach ($mediaSlides as $slide) :
                                $typeLabel = $viewTypeLabels[$slide['type']] ?? '';
                                ?>
                                <div class="swiper-slide pzs-exhibit-thumb pzs-panel">
                                    <img src="<?php echo htmlspecialchars($slide['thumb'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($slide['caption'] ?: $typeLabel ?: $item->title, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
                                    <?php if ($typeLabel !== '') : ?>
                                        <span class="pzs-exhibit-thumb__tag"><?php echo htmlspecialchars($typeLabel, ENT_QUOTES, 'UTF-8'); ?></span>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <?php if (!empty($item->model_3d_url)) :
                $m3dUrl     = trim((string) $item->model_3d_url);
                $isGlb      = (bool) preg_match('/\.(glb|gltf)(\?.*)?$/i', $m3dUrl);
                $embedUrl   = '';
                if (preg_match('#sketchfab\.com/(?:3d-models/[^/]*-)?([a-f0-9]{32})#i', $m3dUrl, $sfMatch)) {
                    $embedUrl = 'https://sketchfab.com/models/' . $sfMatch[1] . '/embed?ui_theme=dark&transparent=1';
                } elseif (str_contains($m3dUrl, '/embed')) {
                    $embedUrl = $m3dUrl;
                }
                ?>
                <div class="pzs-panel p-3 mt-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="pzs-eyebrow"><?php echo Text::_('COM_PZS_SITE_MODEL_3D_TITLE'); ?></span>
                        <a class="pzs-mono small text-warning-emphasis text-decoration-none" href="<?php echo htmlspecialchars($m3dUrl, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener">
                            <?php echo Text::_('COM_PZS_SITE_MODEL_3D_OPEN'); ?> &nearr;
                        </a>
                    </div>
                    <?php if ($embedUrl !== '') : ?>
                        <div class="ratio ratio-4x3 rounded overflow-hidden border">
                            <iframe src="<?php echo htmlspecialchars($embedUrl, ENT_QUOTES, 'UTF-8'); ?>" title="<?php echo htmlspecialchars($item->title, ENT_QUOTES, 'UTF-8'); ?> — 3D" allow="autoplay; fullscreen; xr-spatial-tracking" loading="lazy" allowfullscreen></iframe>
                        </div>
                    <?php elseif ($isGlb) : ?>
                        <script type="module" src="https://ajax.googleapis.com/ajax/libs/model-viewer/3.5.0/model-viewer.min.js"></script>
                        <model-viewer
                            src="<?php echo htmlspecialchars($m3dUrl, ENT_QUOTES, 'UTF-8'); ?>"
                            alt="<?php echo htmlspecialchars($item->title, ENT_QUOTES, 'UTF-8'); ?>"
                            camera-controls
                            auto-rotate
                            shadow-intensity="0.8"
                            style="width: 100%; height: 320px; background: rgba(7, 13, 14, 0.72); border-radius: 0.4rem;"
                        ></model-viewer>
                    <?php else : ?>
                        <p class="small text-body-secondary mb-2"><?php echo Text::_('COM_PZS_SITE_MODEL_3D_DESC'); ?></p>
                        <a class="btn pzs-btn-gold pzs-btn-sm" href="<?php echo htmlspecialchars($m3dUrl, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener">
                            <?php echo Text::_('COM_PZS_SITE_MODEL_3D_OPEN'); ?> &nearr;
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php if ($item->effective_lat !== null && $item->effective_lng !== null) : ?>
                <div class="pzs-panel p-3 mt-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="pzs-eyebrow"><?php echo Text::_('COM_PZS_SITE_LOCALIZATION'); ?></span>
                        <span class="pzs-mono small text-body-secondary">
                            <?php echo number_format($item->effective_lat, 4); ?>&deg; N, <?php echo number_format($item->effective_lng, 4); ?>&deg; E
                        </span>
                    </div>
                    <div id="pzsExhibitMiniMap" class="pzs-mini-map" style="height: 240px; border-radius: 0.4rem; overflow: hidden;"></div>
                    <div class="small text-body-secondary mt-2">
                        <?php echo Text::_('COM_PZS_SITE_PRECISION'); ?>: <?php echo htmlspecialchars($precisionLabels[$item->effective_precision] ?? $item->effective_precision, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                </div>
                <script>
                    (function initMiniMap() {
                        if (typeof window.ymaps === 'undefined') {
                            return window.setTimeout(initMiniMap, 150);
                        }
                        window.ymaps.ready(() => {
                            const lat = <?php echo json_encode($item->effective_lat); ?>;
                            const lng = <?php echo json_encode($item->effective_lng); ?>;
                            const prec = <?php echo json_encode($item->effective_precision); ?>;
                            const rad = <?php echo (int) $item->effective_radius; ?>;
                            const color = <?php echo json_encode($item->culture_color ?: '#c9a25d'); ?>;
                            const map = new ymaps.Map('pzsExhibitMiniMap', {
                                center: [lat, lng],
                                zoom: prec === 'exact' ? 10 : 8,
                                controls: ['zoomControl'],
                            }, { suppressMapOpenBlock: true });
                            if (rad > 0 && ['locality', 'district', 'region'].includes(prec)) {
                                map.geoObjects.add(new ymaps.Circle([[lat, lng], rad], {}, {
                                    fillColor: color + '26',
                                    strokeColor: color,
                                    strokeWidth: 1.5,
                                    strokeStyle: 'shortdash',
                                }));
                            }
                            const layout = ymaps.templateLayoutFactory.createClass(`<div class="pzs-ym-pin" style="--pin-color:${color};"></div>`);
                            map.geoObjects.add(new ymaps.Placemark([lat, lng], {}, { iconLayout: layout }));
                        });
                    })();
                </script>
            <?php endif; ?>
        </div>

        <div class="col-12 col-lg-7">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <?php if ($item->catalog_code) : ?>
                    <span class="badge bg-dark border pzs-mono"><?php echo htmlspecialchars($item->catalog_code, ENT_QUOTES, 'UTF-8'); ?></span>
                <?php endif; ?>
                <?php if ($item->culture_title) : ?>
                    <span class="badge" style="background: <?php echo htmlspecialchars($item->culture_color ?: '#c9a25d', ENT_QUOTES, 'UTF-8'); ?>; color: #070d0e;">
                        <?php echo htmlspecialchars($item->culture_title, ENT_QUOTES, 'UTF-8'); ?>
                    </span>
                <?php endif; ?>
                <?php if ($item->category_title) : ?>
                    <span class="badge bg-dark border text-body-secondary"><?php echo htmlspecialchars($item->category_title, ENT_QUOTES, 'UTF-8'); ?></span>
                <?php endif; ?>
            </div>

            <h1 class="pzs-display display-5 mb-2"><?php echo htmlspecialchars($item->title, ENT_QUOTES, 'UTF-8'); ?></h1>
            <?php if ($item->alt_names) : ?>
                <p class="small text-body-secondary mb-3"><?php echo Text::_('COM_PZS_SITE_ALSO_KNOWN'); ?>: <?php echo htmlspecialchars($item->alt_names, ENT_QUOTES, 'UTF-8'); ?></p>
            <?php endif; ?>

            <?php if ($item->introtext) : ?>
                <div class="lead mb-4"><?php echo $item->introtext; ?></div>
            <?php endif; ?>

            <!-- Иконографические и морфологические признаки -->
            <div class="pzs-panel p-3 p-lg-4 mb-4">
                <h2 class="h6 pzs-eyebrow mb-3"><?php echo Text::_('COM_PZS_SITE_PASSPORT_TITLE'); ?></h2>
                <dl class="row mb-0 small g-2">
                    <?php if ($item->dating_label) : ?>
                        <dt class="col-sm-4 text-body-secondary"><?php echo Text::_('COM_PZS_SITE_DATING'); ?></dt>
                        <dd class="col-sm-8 pzs-mono"><?php echo htmlspecialchars($item->dating_label, ENT_QUOTES, 'UTF-8'); ?></dd>
                    <?php endif; ?>
                    <?php if ($item->site_title) : ?>
                        <dt class="col-sm-4 text-body-secondary"><?php echo Text::_('COM_PZS_SITE_FINDSPOT'); ?></dt>
                        <dd class="col-sm-8">
                            <?php echo htmlspecialchars($item->site_title, ENT_QUOTES, 'UTF-8'); ?>
                            <?php
                            $geoMeta = array_filter([$item->site_region ?? '', $item->site_district ?? '', $item->site_locality ?? '', $item->site_basin ?? '']);
                            if ($geoMeta) : ?>
                                <span class="text-body-secondary">(<?php echo htmlspecialchars(implode(', ', $geoMeta), ENT_QUOTES, 'UTF-8'); ?>)</span>
                            <?php endif; ?>
                        </dd>
                    <?php endif; ?>
                    <?php if ($item->find_year || $item->discoverer) : ?>
                        <dt class="col-sm-4 text-body-secondary"><?php echo Text::_('COM_PZS_SITE_FIND_CIRCUMSTANCES'); ?></dt>
                        <dd class="col-sm-8"><?php echo htmlspecialchars(implode(', ', array_filter([$item->find_year ? (string) $item->find_year : '', $item->discoverer])), ENT_QUOTES, 'UTF-8'); ?></dd>
                    <?php endif; ?>
                    <?php if ($item->material || $item->technique) : ?>
                        <dt class="col-sm-4 text-body-secondary"><?php echo Text::_('COM_PZS_SITE_MATERIAL_TECH'); ?></dt>
                        <dd class="col-sm-8"><?php echo htmlspecialchars(implode(' • ', array_filter([$item->material, $item->technique])), ENT_QUOTES, 'UTF-8'); ?></dd>
                    <?php endif; ?>
                    <?php if ($dims || $item->weight_g !== null) : ?>
                        <dt class="col-sm-4 text-body-secondary"><?php echo Text::_('COM_PZS_SITE_DIMS_WEIGHT'); ?></dt>
                        <dd class="col-sm-8 pzs-mono">
                            <?php echo htmlspecialchars(implode(' × ', $dims), ENT_QUOTES, 'UTF-8'); ?>
                            <?php if ($item->weight_g !== null) : ?> &bull; <?php echo $item->weight_g . ' ' . Text::_('COM_PZS_SITE_UNIT_G'); ?><?php endif; ?>
                        </dd>
                    <?php endif; ?>
                    <?php if ($item->lizard_direction) : ?>
                        <dt class="col-sm-4 text-body-secondary"><?php echo Text::_('COM_PZS_SITE_LIZARD_DIR'); ?></dt>
                        <dd class="col-sm-8"><?php echo htmlspecialchars($lizardLabels[$item->lizard_direction] ?? $item->lizard_direction, ENT_QUOTES, 'UTF-8'); ?></dd>
                    <?php endif; ?>
                    <?php if ($item->profile_direction) : ?>
                        <dt class="col-sm-4 text-body-secondary"><?php echo Text::_('COM_PZS_SITE_PROFILE'); ?></dt>
                        <dd class="col-sm-8"><?php echo htmlspecialchars($profileLabels[$item->profile_direction] ?? $item->profile_direction, ENT_QUOTES, 'UTF-8'); ?></dd>
                    <?php endif; ?>
                    <?php if ($item->border_type) : ?>
                        <dt class="col-sm-4 text-body-secondary"><?php echo Text::_('COM_PZS_SITE_BORDER'); ?></dt>
                        <dd class="col-sm-8"><?php echo htmlspecialchars($borderLabels[$item->border_type] ?? $item->border_type, ENT_QUOTES, 'UTF-8'); ?></dd>
                    <?php endif; ?>
                    <?php if ($item->has_chest_face || $item->has_wings || $item->elk_heads > 0) : ?>
                        <dt class="col-sm-4 text-body-secondary"><?php echo Text::_('COM_PZS_SITE_COMP_DETAILS'); ?></dt>
                        <dd class="col-sm-8">
                            <?php
                            $details = [];
                            if ($item->has_chest_face) $details[] = Text::_('COM_PZS_SITE_CHEST_FACE');
                            if ($item->has_wings) $details[] = Text::_('COM_PZS_SITE_WINGS');
                            if ($item->elk_heads > 0) $details[] = '×' . (int) $item->elk_heads;
                            echo htmlspecialchars(implode(' • ', $details), ENT_QUOTES, 'UTF-8');
                            ?>
                        </dd>
                    <?php endif; ?>
                    <?php foreach ($item->traits_list as $tr) :
                        if (empty($tr['name']) || empty($tr['value'])) continue; ?>
                        <dt class="col-sm-4 text-body-secondary"><?php echo htmlspecialchars((string) $tr['name'], ENT_QUOTES, 'UTF-8'); ?></dt>
                        <dd class="col-sm-8"><?php echo htmlspecialchars((string) $tr['value'], ENT_QUOTES, 'UTF-8'); ?></dd>
                    <?php endforeach; ?>
                    <?php if (!empty($item->casting_list)) : ?>
                        <dt class="col-sm-4 text-body-secondary"><?php echo Text::_('COM_PZS_SITE_CASTING'); ?></dt>
                        <dd class="col-sm-8"><?php echo htmlspecialchars(implode(' • ', array_map(static fn ($k) => $castingLabels[$k] ?? $k, $item->casting_list)), ENT_QUOTES, 'UTF-8'); ?></dd>
                    <?php endif; ?>
                    <?php if ($item->museum_title || $item->storage_type || $item->collection_name) : ?>
                        <dt class="col-sm-4 text-body-secondary"><?php echo Text::_('COM_PZS_SITE_STORAGE'); ?></dt>
                        <dd class="col-sm-8">
                            <?php echo htmlspecialchars($item->museum_title ?: ($storageLabels[$item->storage_type] ?? ''), ENT_QUOTES, 'UTF-8'); ?>
                            <?php if ($item->museum_title && !empty($item->storage_type) && $item->storage_type !== 'museum') : ?>
                                <span class="text-body-secondary">(<?php echo htmlspecialchars($storageLabels[$item->storage_type] ?? '', ENT_QUOTES, 'UTF-8'); ?>)</span>
                            <?php endif; ?>
                            <?php if ($item->collection_name) : ?>
                                <div class="text-body-secondary"><?php echo Text::_('COM_PZS_SITE_COLLECTION'); ?>: <?php echo htmlspecialchars($item->collection_name, ENT_QUOTES, 'UTF-8'); ?></div>
                            <?php endif; ?>
                            <?php if ($item->inventory_number || $item->goskatalog_id) : ?>
                                <div class="pzs-mono">
                                    <?php echo htmlspecialchars(implode(' • КП/ГК: ', array_filter([$item->inventory_number, $item->goskatalog_id])), ENT_QUOTES, 'UTF-8'); ?>
                                </div>
                            <?php endif; ?>
                            <?php if ($item->goskatalog_url) : ?>
                                <div><a href="<?php echo htmlspecialchars($item->goskatalog_url, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener"><?php echo Text::_('COM_PZS_SITE_GOSKATALOG'); ?> &nearr;</a></div>
                            <?php endif; ?>
                        </dd>
                    <?php endif; ?>
                </dl>

                <?php if (!empty($item->motif_list)) : ?>
                    <div class="d-flex flex-wrap gap-2 mt-3 pt-3 border-top">
                        <?php foreach ($item->motif_list as $mKey) : ?>
                            <a class="badge bg-dark border text-decoration-none link-light" href="<?php echo Route::_('index.php?option=com_pzs&view=exhibits&motif=' . urlencode((string) $mKey)); ?>">
                                #<?php echo htmlspecialchars($motifLabels[$mKey] ?? (string) $mKey, ENT_QUOTES, 'UTF-8'); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <?php if ($item->fulltext) : ?>
                <div class="mb-4">
                    <h2 class="h5 pzs-display mb-3"><?php echo Text::_('COM_PZS_SITE_SCHOLARLY_DESC'); ?></h2>
                    <div class="pzs-prose"><?php echo $item->fulltext; ?></div>
                </div>
            <?php endif; ?>

            <?php if (!empty($item->publications)) : ?>
                <div class="pzs-panel p-3 p-lg-4 mb-4">
                    <h2 class="h6 pzs-eyebrow mb-3"><?php echo Text::_('COM_PZS_SITE_LITERATURE'); ?></h2>
                    <ul class="list-unstyled mb-0 d-flex flex-column gap-2 small">
                        <?php foreach ($item->publications as $pub) :
                            $pUrl = Route::_('index.php?option=com_pzs&view=publication&id=' . (int) $pub->id . ':' . ($pub->alias ?: $pub->id));
                            ?>
                            <li>
                                <a class="text-decoration-none link-light" href="<?php echo htmlspecialchars($pUrl, ENT_QUOTES, 'UTF-8'); ?>">
                                    <strong><?php echo htmlspecialchars($pub->authors, ENT_QUOTES, 'UTF-8'); ?></strong>
                                    <?php echo $pub->year ? '(' . (int) $pub->year . '). ' : ''; ?>
                                    <?php echo htmlspecialchars($pub->title, ENT_QUOTES, 'UTF-8'); ?>
                                </a>
                                <?php if ($pub->pages_ref) : ?>
                                    <span class="pzs-mono text-warning-emphasis ms-2">&mdash;&nbsp;<?php echo htmlspecialchars($pub->pages_ref, ENT_QUOTES, 'UTF-8'); ?></span>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="pzs-panel p-3 d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2">
                <div class="small text-body-secondary">
                    <strong class="text-light d-block"><?php echo Text::_('COM_PZS_SITE_CITE_TITLE'); ?></strong>
                    <span id="pzsCitationText"><?php echo htmlspecialchars($gostCitation, ENT_QUOTES, 'UTF-8'); ?></span>
                </div>
                <button type="button" class="btn pzs-btn-ghost pzs-btn-sm flex-shrink-0" onclick="navigator.clipboard?.writeText(document.getElementById('pzsCitationText').textContent); this.textContent='<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_COPIED'), ENT_QUOTES, 'UTF-8'); ?>';">
                    <?php echo Text::_('COM_PZS_SITE_COPY'); ?>
                </button>
            </div>
        </div>
    </div>

    <?php if (!empty($item->analogies)) : ?>
        <section class="mt-5 pt-4 border-top">
            <h2 class="h4 pzs-display mb-4"><?php echo Text::_('COM_PZS_SITE_ANALOGIES'); ?></h2>
            <div class="row g-4 row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-<?php echo $anColsXl; ?>">
                <?php foreach ($item->analogies as $an) :
                    $anUrl  = Route::_('index.php?option=com_pzs&view=exhibit&id=' . (int) $an->id . ':' . $an->alias);
                    $teaser = DictionaryHelper::getTeaserImage($an);
                    $anImg  = $teaser['path'] !== '' ? $root . $teaser['path'] : '';
                    $isOrig = $teaser['isOriginal'];
                    ?>
                    <div class="col">
                        <article class="card h-100 pzs-card">
                            <?php if ($anImg || $showCompare) : ?>
                                <div class="pzs-card__actions">
                                    <?php if ($anImg) : ?>
                                        <a
                                            href="<?php echo htmlspecialchars($anImg, ENT_QUOTES, 'UTF-8'); ?>"
                                            class="pzs-card-action"
                                            data-fancybox
                                            data-caption="<?php echo htmlspecialchars($an->title, ENT_QUOTES, 'UTF-8'); ?>"
                                            title="<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_ZOOM_PHOTO'), ENT_QUOTES, 'UTF-8'); ?>"
                                            aria-label="<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_ZOOM_PHOTO'), ENT_QUOTES, 'UTF-8'); ?>"
                                        >
                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <circle cx="11" cy="11" r="7"/>
                                                <path d="m20 20-3.5-3.5"/>
                                                <path d="M11 8v6M8 11h6"/>
                                            </svg>
                                        </a>
                                    <?php endif; ?>
                                    <?php if ($showCompare) : ?>
                                        <button
                                            type="button"
                                            class="pzs-card-action pzs-compare-btn"
                                            data-pzs-compare-btn
                                            data-id="<?php echo (int) $an->id; ?>"
                                            data-code="<?php echo htmlspecialchars((string) $an->catalog_code, ENT_QUOTES, 'UTF-8'); ?>"
                                            data-title="<?php echo htmlspecialchars((string) $an->title, ENT_QUOTES, 'UTF-8'); ?>"
                                            data-image="<?php echo htmlspecialchars($anImg, ENT_QUOTES, 'UTF-8'); ?>"
                                            title="<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_COMPARE_BTN'), ENT_QUOTES, 'UTF-8'); ?>"
                                            aria-label="<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_COMPARE_BTN'), ENT_QUOTES, 'UTF-8'); ?>"
                                            aria-pressed="false"
                                        >
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M4 10.5 20 7.5"/>
                                                <path d="M12 9v10"/>
                                                <path d="M9 19h6"/>
                                                <path d="M3 14.5a3 3 0 0 0 6 0H3Z"/>
                                                <path d="M15 11.5a3 3 0 0 0 6 0h-6Z"/>
                                            </svg>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                            <a href="<?php echo htmlspecialchars($anUrl, ENT_QUOTES, 'UTF-8'); ?>" class="pzs-card__media<?php echo $isOrig ? ' pzs-card__media--orig' : ''; ?> text-decoration-none d-flex align-items-center justify-content-center p-3" style="height: 170px;">
                                <?php if ($anImg) : ?>
                                    <img src="<?php echo htmlspecialchars($anImg, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($an->title, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" style="max-height: 145px;">
                                <?php else : ?>
                                    <span class="text-body-secondary small pzs-mono"><?php echo Text::_('COM_PZS_SITE_NO_PHOTO'); ?></span>
                                <?php endif; ?>
                            </a>
                            <div class="card-body d-flex flex-column">
                                <div class="small text-body-secondary pzs-mono mb-1"><?php echo htmlspecialchars($an->catalog_code ?: $an->dating_label, ENT_QUOTES, 'UTF-8'); ?></div>
                                <h3 class="h6 pzs-display mb-2">
                                    <a class="text-decoration-none link-light stretched-link" href="<?php echo htmlspecialchars($anUrl, ENT_QUOTES, 'UTF-8'); ?>">
                                        <?php echo htmlspecialchars($an->title, ENT_QUOTES, 'UTF-8'); ?>
                                    </a>
                                </h3>
                                <div class="small text-body-secondary mt-auto"><?php echo htmlspecialchars($an->site_title ?: ($an->culture_title ?? ''), ENT_QUOTES, 'UTF-8'); ?></div>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</article>
