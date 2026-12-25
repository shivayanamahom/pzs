<?php

\defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Joomla\Component\Content\Site\Helper\RouteHelper as ContentRouteHelper;
use Pzs\Component\Pzs\Site\Helper\DictionaryHelper;

$item        = $this->item;
$root        = rtrim(Uri::root(), '/') . '/';
$color       = $item->color_hex ?: '#c9a25d';
$showCompare = (int) $this->params->get('catalog_show_compare', 1) === 1;
$compareUrl  = Route::_('index.php?option=com_pzs&view=compare');
$catalogUrl  = Route::_('index.php?option=com_pzs&view=exhibits&culture[]=' . (int) $item->id);
$mapUrl      = Route::_('index.php?option=com_pzs&view=map&culture[]=' . (int) $item->id);

$colsSm      = max(1, min(3, (int) $this->params->get('catalog_cols_sm', 2)));
$colsLg      = max(2, min(4, (int) $this->params->get('catalog_cols_lg', 3)));
$colsXl      = max(3, min(6, (int) $this->params->get('catalog_cols_xl', 4)));
$colsXxl     = max(3, min(6, (int) $this->params->get('catalog_cols_xxl', 5)));
$mediaHeight = max(160, min(360, (int) $this->params->get('card_media_height', 240)));
$gridClass   = "row g-4 row-cols-1 row-cols-sm-{$colsSm} row-cols-lg-{$colsLg} row-cols-xl-{$colsXl} row-cols-xxl-{$colsXxl}";

$motifLabels = DictionaryHelper::getMotifLabels();

$mapPoints = [];
foreach ($item->sites as $s) {
    if ($s->lat !== null && $s->lng !== null) {
        $mapPoints[] = [
            'title'     => $s->title,
            'count'     => (int) $s->count,
            'lat'       => $s->lat,
            'lng'       => $s->lng,
            'precision' => $s->precision,
            'radius_m'  => (int) $s->radius_m,
            'color'     => $color,
        ];
    }
}

// Хронологический диапазон для шкалы
$minYear = -800;
$maxYear = 1450;
$span    = max(1, $maxYear - $minYear);
$barLeft = max(0, min(100, (((int) $item->date_from - $minYear) / $span) * 100));
$barW    = max(4, min(100 - $barLeft, ((((int) $item->date_to - (int) $item->date_from)) / $span) * 100));
?>
<article class="pzs-culture-page" style="--pzs-card-media-h: <?php echo $mediaHeight; ?>px;" data-pzs-compare-url="<?php echo htmlspecialchars($compareUrl, ENT_QUOTES, 'UTF-8'); ?>" data-pzs-compare-label="<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_COMPARE_BTN'), ENT_QUOTES, 'UTF-8'); ?>" data-pzs-compare-clear-label="<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_COMPARE_CLEAR'), ENT_QUOTES, 'UTF-8'); ?>">
    <div class="mb-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
        <a class="small text-decoration-none" href="<?php echo Route::_('index.php?option=com_pzs&view=cultures'); ?>">&larr; <?php echo Text::_('COM_PZS_SITE_BACK_CULTURES'); ?></a>
        <div class="d-flex flex-wrap gap-2">
            <a class="btn pzs-btn-gold pzs-btn-sm" href="<?php echo htmlspecialchars($catalogUrl, ENT_QUOTES, 'UTF-8'); ?>">
                <?php echo Text::_('COM_PZS_SITE_CULTURE_EXHIBITS'); ?> (<?php echo (int) $item->exhibits_total; ?>)
            </a>
            <a class="btn pzs-btn-ghost pzs-btn-sm d-inline-flex align-items-center gap-2" href="<?php echo htmlspecialchars($mapUrl, ENT_QUOTES, 'UTF-8'); ?>">
                <span class="ico-pin" aria-hidden="true"></span>
                <span><?php echo Text::_('COM_PZS_SITE_CULTURE_MAP'); ?></span>
            </a>
        </div>
    </div>

    <!-- Навигация по культурам (хронологическая полоса) -->
    <?php if (!empty($this->allCultures)) : ?>
        <nav class="pzs-landings-bar d-flex flex-wrap gap-2 mb-4" aria-label="<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_CULTURES_TITLE'), ENT_QUOTES, 'UTF-8'); ?>">
            <?php foreach ($this->allCultures as $c) :
                $cUrl = Route::_('index.php?option=com_pzs&view=culture&id=' . (int) $c->id . ':' . $c->alias);
                $act  = (int) $c->id === (int) $item->id;
                ?>
                <a class="pzs-landing-pill<?php echo $act ? ' is-active' : ''; ?>" href="<?php echo htmlspecialchars($cUrl, ENT_QUOTES, 'UTF-8'); ?>">
                    <span class="pzs-culture-dot"><i style="background: <?php echo htmlspecialchars($c->color_hex ?: '#c9a25d', ENT_QUOTES, 'UTF-8'); ?>"></i></span>
                    <span class="ms-2"><?php echo htmlspecialchars($c->title, ENT_QUOTES, 'UTF-8'); ?></span>
                </a>
            <?php endforeach; ?>
        </nav>
    <?php endif; ?>

    <!-- Основной 2-колоночный монографический блок -->
    <div class="row g-4 align-items-start mb-5">
        <div class="col-12 col-lg-7">
            <div class="pzs-panel p-4 p-lg-5">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <span class="pzs-culture-dot small pzs-mono text-uppercase" style="letter-spacing: 0.14em; color: <?php echo htmlspecialchars($color, ENT_QUOTES, 'UTF-8'); ?>">
                        <i style="background: <?php echo htmlspecialchars($color, ENT_QUOTES, 'UTF-8'); ?>; box-shadow: 0 0 10px <?php echo htmlspecialchars($color, ENT_QUOTES, 'UTF-8'); ?>;"></i>
                        <?php echo htmlspecialchars($item->dating_label ?: '', ENT_QUOTES, 'UTF-8'); ?>
                    </span>
                </div>

                <h1 class="pzs-display display-5 mb-3"><?php echo htmlspecialchars($item->title, ENT_QUOTES, 'UTF-8'); ?></h1>

                <!-- Хронологическая шкала места культуры в истории ПЗС -->
                <div class="mb-4">
                    <div class="pzs-timeline-bar">
                        <span class="pzs-timeline-bar__fill" style="left: <?php echo number_format($barLeft, 2, '.', ''); ?>%; width: <?php echo number_format($barW, 2, '.', ''); ?>%; background: <?php echo htmlspecialchars($color, ENT_QUOTES, 'UTF-8'); ?>;"></span>
                    </div>
                    <div class="d-flex justify-content-between small pzs-mono text-body-secondary mt-1" style="font-size: 0.68rem;">
                        <span>VIII в. до н.э.</span>
                        <span>I в. н.э.</span>
                        <span>XV в. н.э.</span>
                    </div>
                </div>

                <?php if ($item->summary) : ?>
                    <p class="lead mb-4"><?php echo htmlspecialchars($item->summary, ENT_QUOTES, 'UTF-8'); ?></p>
                <?php endif; ?>

                <?php if (!empty($item->areal) || !empty($item->metalwork_traits)) : ?>
                    <dl class="row small g-2 mb-4 p-3 rounded border" style="background: rgba(7, 13, 14, 0.5);">
                        <?php if (!empty($item->areal)) : ?>
                            <dt class="col-sm-4 text-body-secondary"><?php echo Text::_('COM_PZS_SITE_CULTURE_AREAL'); ?></dt>
                            <dd class="col-sm-8 mb-0"><?php echo htmlspecialchars((string) $item->areal, ENT_QUOTES, 'UTF-8'); ?></dd>
                        <?php endif; ?>
                        <?php if (!empty($item->metalwork_traits)) : ?>
                            <dt class="col-sm-4 text-body-secondary"><?php echo Text::_('COM_PZS_SITE_CULTURE_TRAITS'); ?></dt>
                            <dd class="col-sm-8 mb-0"><?php echo htmlspecialchars((string) $item->metalwork_traits, ENT_QUOTES, 'UTF-8'); ?></dd>
                        <?php endif; ?>
                    </dl>
                <?php endif; ?>

                <!-- Ключевые показатели -->
                <div class="row g-3 mb-4">
                    <div class="col-4">
                        <div class="p-3 rounded border" style="background: rgba(7, 13, 14, 0.55);">
                            <div class="pzs-display fs-3" style="color: <?php echo htmlspecialchars($color, ENT_QUOTES, 'UTF-8'); ?>"><?php echo (int) $item->exhibits_total; ?></div>
                            <div class="small text-body-secondary"><?php echo Text::_('COM_PZS_SITE_EXHIBITS_COUNT'); ?></div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 rounded border" style="background: rgba(7, 13, 14, 0.55);">
                            <div class="pzs-display fs-3 text-light"><?php echo count($item->sites); ?></div>
                            <div class="small text-body-secondary"><?php echo Text::_('COM_PZS_SITE_CULTURE_SITES_CNT'); ?></div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 rounded border" style="background: rgba(7, 13, 14, 0.55);">
                            <div class="pzs-display fs-3 text-light"><?php echo (int) $item->museums_count; ?></div>
                            <div class="small text-body-secondary"><?php echo Text::_('COM_PZS_SITE_CULTURE_MUSEUMS_CNT'); ?></div>
                        </div>
                    </div>
                </div>

                <?php if ($item->description) : ?>
                    <div class="pzs-prose mb-4"><?php echo $item->description; ?></div>
                <?php endif; ?>

                <?php if (!empty($item->motif_counts)) : ?>
                    <div class="pt-3 border-top">
                        <div class="pzs-eyebrow mb-2"><?php echo Text::_('COM_PZS_SITE_CULTURE_MOTIFS'); ?></div>
                        <div class="d-flex flex-wrap gap-2">
                            <?php foreach ($item->motif_counts as $mKey => $mCnt) : ?>
                                <a class="pzs-landing-pill" href="<?php echo Route::_('index.php?option=com_pzs&view=exhibits&culture[]=' . (int) $item->id . '&motif[]=' . urlencode($mKey)); ?>">
                                    <span>#<?php echo htmlspecialchars($motifLabels[$mKey] ?? $mKey, ENT_QUOTES, 'UTF-8'); ?></span>
                                    <span class="pzs-mono small ms-2 text-warning-emphasis"><?php echo (int) $mCnt; ?></span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-12 col-lg-5 d-flex flex-column gap-4">
            <?php if (!empty($mapPoints)) : ?>
                <div class="pzs-panel p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="pzs-eyebrow"><?php echo Text::_('COM_PZS_SITE_CULTURE_AREAL'); ?></span>
                        <a class="small pzs-mono text-decoration-none" href="<?php echo htmlspecialchars($mapUrl, ENT_QUOTES, 'UTF-8'); ?>"><?php echo Text::_('COM_PZS_SITE_CULTURE_MAP'); ?> &rarr;</a>
                    </div>
                    <div id="pzsCultureMap" class="pzs-mini-map" style="height: 320px; border-radius: 0.45rem; overflow: hidden;"></div>
                </div>
                <script>
                    (function initCultureMap() {
                        if (typeof window.ymaps === 'undefined') {
                            return window.setTimeout(initCultureMap, 150);
                        }
                        window.ymaps.ready(() => {
                            const pts = <?php echo json_encode($mapPoints, JSON_UNESCAPED_UNICODE); ?>;
                            const map = new ymaps.Map('pzsCultureMap', {
                                center: [pts[0].lat, pts[0].lng],
                                zoom: 7,
                                controls: ['zoomControl', 'fullscreenControl'],
                            }, { suppressMapOpenBlock: true });
                            const col = new ymaps.GeoObjectCollection();
                            pts.forEach((p) => {
                                if (p.radius_m > 0 && ['locality', 'district', 'region'].includes(p.precision)) {
                                    map.geoObjects.add(new ymaps.Circle([[p.lat, p.lng], p.radius_m], {}, {
                                        fillColor: p.color + '22',
                                        strokeColor: p.color,
                                        strokeOpacity: 0.7,
                                        strokeWidth: 1.5,
                                        strokeStyle: 'shortdash',
                                        interactivityModel: 'default#transparent',
                                    }));
                                }
                                const layout = ymaps.templateLayoutFactory.createClass(
                                    `<div class="pzs-ym-wrap"><div class="pzs-ym-pin" style="--pin-color:${p.color};">${p.count > 1 ? p.count : ''}</div><span class="pzs-ym-label">${p.title}</span></div>`
                                );
                                col.add(new ymaps.Placemark([p.lat, p.lng], {
                                    hintContent: `${p.title} (${p.count})`,
                                }, { iconLayout: layout }));
                            });
                            map.geoObjects.add(col);
                            if (pts.length > 1) {
                                const b = col.getBounds();
                                if (b) map.setBounds(b, { checkZoomRange: true, zoomMargin: 45 });
                            }
                        });
                    })();
                </script>
            <?php endif; ?>

            <?php if (!empty($item->sites)) : ?>
                <div class="pzs-panel p-4">
                    <h2 class="h6 pzs-eyebrow mb-3"><?php echo Text::_('COM_PZS_SITE_CULTURE_SITES_TITLE'); ?></h2>
                    <div class="d-flex flex-column gap-2">
                        <?php foreach ($item->sites as $s) :
                            $sUrl = $s->id > 0
                                ? Route::_('index.php?option=com_pzs&view=exhibits&culture[]=' . (int) $item->id . '&site[]=' . (int) $s->id)
                                : $catalogUrl;
                            ?>
                            <a class="pzs-icono-row__main" href="<?php echo htmlspecialchars($sUrl, ENT_QUOTES, 'UTF-8'); ?>">
                                <div>
                                    <div><?php echo htmlspecialchars($s->title, ENT_QUOTES, 'UTF-8'); ?></div>
                                    <?php if ($s->district || $s->basin) : ?>
                                        <div class="small text-body-secondary" style="font-size: 0.74rem;">
                                            <?php echo htmlspecialchars(implode(' • ', array_filter([$s->district, $s->basin])), ENT_QUOTES, 'UTF-8'); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <span class="pzs-mono small pzs-icono-row__cnt"><?php echo (int) $s->count; ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
            <?php if (!empty($item->articles)) : ?>
                <div class="pzs-panel p-4">
                    <h2 class="h6 pzs-eyebrow mb-3"><?php echo Text::_('COM_PZS_SITE_CULTURE_ARTICLES_TITLE'); ?></h2>
                    <div class="d-flex flex-column gap-2">
                        <?php foreach ($item->articles as $art) :
                            $aUrl = Route::_(ContentRouteHelper::getArticleRoute($art->id . ':' . $art->alias, $art->catid, $art->language));
                            $aDate = HTMLHelper::_('date', $art->publish_up ?: $art->created, Text::_('DATE_FORMAT_LC3'));
                            ?>
                            <a class="pzs-icono-row__main" href="<?php echo htmlspecialchars($aUrl, ENT_QUOTES, 'UTF-8'); ?>">
                                <div>
                                    <div class="fw-semibold"><?php echo htmlspecialchars($art->title, ENT_QUOTES, 'UTF-8'); ?></div>
                                    <div class="small text-body-secondary" style="font-size: 0.74rem;">
                                        <?php echo htmlspecialchars(implode(' • ', array_filter([$art->category_title ?? '', $aDate])), ENT_QUOTES, 'UTF-8'); ?>
                                    </div>
                                </div>
                                <span class="pzs-mono small pzs-icono-row__cnt">&rarr;</span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Артефакты культуры -->
    <section>
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-2 mb-4">
            <div>
                <p class="pzs-eyebrow mb-1"><?php echo Text::_('COM_PZS_SITE_CATALOG_EYEBROW'); ?></p>
                <h2 class="h3 pzs-display mb-0"><?php echo Text::_('COM_PZS_SITE_CULTURE_ARTIFACTS_TITLE'); ?></h2>
            </div>
            <?php if ($item->exhibits_total > count($item->exhibits)) : ?>
                <a class="btn pzs-btn-ghost pzs-btn-sm" href="<?php echo htmlspecialchars($catalogUrl, ENT_QUOTES, 'UTF-8'); ?>">
                    <?php echo Text::_('COM_PZS_SITE_CULTURE_EXHIBITS'); ?> (<?php echo (int) $item->exhibits_total; ?>) &rarr;
                </a>
            <?php endif; ?>
        </div>

        <?php if (empty($item->exhibits)) : ?>
            <div class="pzs-panel p-5 text-center text-body-secondary">
                <?php echo Text::_('COM_PZS_SITE_NO_RESULTS'); ?>
            </div>
        <?php else : ?>
            <div class="<?php echo $gridClass; ?>">
                <?php foreach ($item->exhibits as $ex) :
                    $exUrl  = Route::_('index.php?option=com_pzs&view=exhibit&id=' . (int) $ex->id . ':' . $ex->alias);
                    $teaser = DictionaryHelper::getTeaserImage($ex);
                    $exImg  = $teaser['path'] !== '' ? $root . $teaser['path'] : '';
                    $isOrig = $teaser['isOriginal'];
                    ?>
                    <div class="col">
                        <article class="card h-100 pzs-card">
                            <?php if ($exImg || $showCompare) : ?>
                                <div class="pzs-card__actions">
                                    <?php if ($exImg) : ?>
                                        <a href="<?php echo htmlspecialchars($exImg, ENT_QUOTES, 'UTF-8'); ?>" class="pzs-card-action" data-fancybox data-caption="<?php echo htmlspecialchars(trim(($ex->catalog_code ? $ex->catalog_code . ' — ' : '') . $ex->title), ENT_QUOTES, 'UTF-8'); ?>" title="<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_ZOOM_PHOTO'), ENT_QUOTES, 'UTF-8'); ?>">
                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/><path d="M11 8v6M8 11h6"/>
                                            </svg>
                                        </a>
                                    <?php endif; ?>
                                    <?php if ($showCompare) : ?>
                                        <button type="button" class="pzs-card-action pzs-compare-btn" data-pzs-compare-btn data-id="<?php echo (int) $ex->id; ?>" data-code="<?php echo htmlspecialchars((string) $ex->catalog_code, ENT_QUOTES, 'UTF-8'); ?>" data-title="<?php echo htmlspecialchars((string) $ex->title, ENT_QUOTES, 'UTF-8'); ?>" data-image="<?php echo htmlspecialchars($exImg, ENT_QUOTES, 'UTF-8'); ?>" title="<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_COMPARE_BTN'), ENT_QUOTES, 'UTF-8'); ?>" aria-pressed="false">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M4 10.5 20 7.5"/><path d="M12 9v10"/><path d="M9 19h6"/><path d="M3 14.5a3 3 0 0 0 6 0H3Z"/><path d="M15 11.5a3 3 0 0 0 6 0h-6Z"/>
                                            </svg>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                            <a href="<?php echo htmlspecialchars($exUrl, ENT_QUOTES, 'UTF-8'); ?>" class="pzs-card__media<?php echo $isOrig ? ' pzs-card__media--orig' : ''; ?> text-decoration-none d-flex align-items-center justify-content-center p-3">
                                <?php if ($exImg) : ?>
                                    <img src="<?php echo htmlspecialchars($exImg, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($ex->title, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
                                <?php else : ?>
                                    <span class="text-body-secondary small pzs-mono"><?php echo Text::_('COM_PZS_SITE_NO_PHOTO'); ?></span>
                                <?php endif; ?>
                            </a>
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                    <?php if ($ex->catalog_code) : ?>
                                        <span class="pzs-mono small text-body-secondary"><?php echo htmlspecialchars($ex->catalog_code, ENT_QUOTES, 'UTF-8'); ?></span>
                                    <?php endif; ?>
                                    <span class="small text-body-secondary"><?php echo htmlspecialchars($ex->dating_label ?: '', ENT_QUOTES, 'UTF-8'); ?></span>
                                </div>
                                <h3 class="h5 pzs-display mb-2">
                                    <a class="text-decoration-none link-light stretched-link" href="<?php echo htmlspecialchars($exUrl, ENT_QUOTES, 'UTF-8'); ?>">
                                        <?php echo htmlspecialchars($ex->title, ENT_QUOTES, 'UTF-8'); ?>
                                    </a>
                                </h3>
                                <div class="small text-body-secondary mt-auto pt-2 border-top d-flex justify-content-between gap-1">
                                    <span><?php echo htmlspecialchars($ex->site_title ?: '—', ENT_QUOTES, 'UTF-8'); ?></span>
                                    <span><?php echo htmlspecialchars($ex->museum_short ?: '', ENT_QUOTES, 'UTF-8'); ?></span>
                                </div>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</article>
