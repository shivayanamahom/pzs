<?php

\defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;

$app = Factory::getApplication();
$app->getLanguage()->load('com_pzs', JPATH_SITE . '/components/com_pzs');

$pzsParams   = ComponentHelper::getParams('com_pzs');
$showCompare = (int) $pzsParams->get('catalog_show_compare', 1) === 1;
$mediaHeight = max(180, min(360, (int) $pzsParams->get('card_media_height', 240)));

$wa = $app->getDocument()->getWebAssetManager();
$wa->getRegistry()->addExtensionRegistryFile('com_pzs');
if ($wa->assetExists('preset', 'wtfancybox')) {
    $wa->usePreset('wtfancybox');
}
if ($wa->assetExists('preset', 'swiper-bundle')) {
    $wa->usePreset('swiper-bundle');
}
$wa->useStyle('com_pzs.site');
if ($showCompare) {
    $wa->useScript('com_pzs.compare.js');
}

$root   = rtrim(Uri::root(), '/') . '/';
$data   = $sectionData ?? [];
$stats  = (array) ($data['stats'] ?? []);
$items  = (array) ($data['items'] ?? []);
$landings = (array) ($data['landings'] ?? []);

$stepNum    = trim((string) $params->get('step_num', '02 / 05')) ?: '02 / 05';
$showStats  = (int) $params->get('show_stats', 1) === 1;
$showPills  = (int) $params->get('show_landings', 1) === 1;
$eyebrow    = trim((string) $params->get('eyebrow_override', '')) ?: Text::_('MOD_PZS_SECTION_ARCHIVE_EYEBROW');
$heading    = trim((string) $params->get('heading_override', '')) ?: Text::_('MOD_PZS_SECTION_ARCHIVE_HEADING');
$note       = trim((string) $params->get('note_override', '')) ?: Text::_('MOD_PZS_SECTION_ARCHIVE_NOTE');

$bgRaw = trim((string) $params->get('bg_image', 'media/templates/site/dharma_starter/images/section-archive-bg.webp'));
$bgRel = ltrim((string) strtok((string) HTMLHelper::cleanImageURL($bgRaw)->url, '#'), '/');
$bgUrl = $bgRel !== '' ? $root . $bgRel : '';

$catalogUrl      = Route::_('index.php?option=com_pzs&view=exhibits');
$mapUrl          = Route::_('index.php?option=com_pzs&view=map');
$culturesUrl     = Route::_('index.php?option=com_pzs&view=cultures');
$museumsUrl      = Route::_('index.php?option=com_pzs&view=museums');
$publicationsUrl = Route::_('index.php?option=com_pzs&view=publications');
$compareUrl      = Route::_('index.php?option=com_pzs&view=compare');
$e               = static fn ($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
?>
<div
    id="pzs-home-archive"
    class="pzs-sec pzs-sec--archive position-relative overflow-hidden"
    style="--pzs-card-media-h: <?php echo $mediaHeight; ?>px;"
    data-pzs-compare-url="<?php echo $e($compareUrl); ?>"
    data-pzs-compare-label="<?php echo $e(Text::_('COM_PZS_SITE_COMPARE_BTN')); ?>"
    data-pzs-compare-clear-label="<?php echo $e(Text::_('COM_PZS_SITE_COMPARE_CLEAR')); ?>"
>
    <?php if ($bgUrl !== '') : ?>
        <div class="pzs-sec__bg" aria-hidden="true">
            <img src="<?php echo $e($bgUrl); ?>" alt="" loading="lazy" decoding="async">
        </div>
    <?php endif; ?>

    <div class="pzs-rail pzs-rail--left d-none d-xxl-flex align-items-center gap-3" aria-hidden="true">
        <span class="pzs-rail__bar"></span>
        <span class="pzs-mono"><?php echo $e($stepNum); ?> &bull; <?php echo $e(Text::_('MOD_PZS_SECTION_ARCHIVE_STEP')); ?></span>
    </div>

    <div class="container-fluid px-4 px-md-5 position-relative pzs-sec__inner">
        <!-- Верхняя строка: заголовок + живые счётчики архива -->
        <div class="d-flex flex-column flex-xl-row align-items-xl-end justify-content-between gap-4 mb-4" data-pzs-reveal>
            <div style="max-width: 46rem;">
                <p class="pzs-eyebrow mb-2"><?php echo $e($eyebrow); ?></p>
                <h2 class="pzs-display display-5 text-uppercase mb-0"><?php echo $e($heading); ?></h2>
            </div>

            <?php if ($showStats) : ?>
                <div class="pzs-sec__stats d-flex flex-wrap align-items-center gap-3 gap-md-4">
                    <a class="pzs-sec__stat text-decoration-none" href="<?php echo $e($catalogUrl); ?>">
                        <span class="pzs-sec__stat-num pzs-display" data-pzs-count="<?php echo (int) ($stats['exhibits'] ?? 0); ?>"><?php echo (int) ($stats['exhibits'] ?? 0); ?></span>
                        <span class="pzs-sec__stat-lbl pzs-mono"><?php echo $e(Text::_('MOD_PZS_SECTION_STAT_EXHIBITS')); ?></span>
                    </a>
                    <a class="pzs-sec__stat text-decoration-none" href="<?php echo $e($culturesUrl); ?>">
                        <span class="pzs-sec__stat-num pzs-display" data-pzs-count="<?php echo (int) ($stats['cultures'] ?? 0); ?>"><?php echo (int) ($stats['cultures'] ?? 0); ?></span>
                        <span class="pzs-sec__stat-lbl pzs-mono"><?php echo $e(Text::_('MOD_PZS_SECTION_STAT_CULTURES')); ?></span>
                    </a>
                    <a class="pzs-sec__stat text-decoration-none" href="<?php echo $e($mapUrl); ?>">
                        <span class="pzs-sec__stat-num pzs-display" data-pzs-count="<?php echo (int) ($stats['sites'] ?? 0); ?>"><?php echo (int) ($stats['sites'] ?? 0); ?></span>
                        <span class="pzs-sec__stat-lbl pzs-mono"><?php echo $e(Text::_('MOD_PZS_SECTION_STAT_SITES')); ?></span>
                    </a>
                    <a class="pzs-sec__stat text-decoration-none" href="<?php echo $e($museumsUrl); ?>">
                        <span class="pzs-sec__stat-num pzs-display" data-pzs-count="<?php echo (int) ($stats['museums'] ?? 0); ?>"><?php echo (int) ($stats['museums'] ?? 0); ?></span>
                        <span class="pzs-sec__stat-lbl pzs-mono"><?php echo $e(Text::_('MOD_PZS_SECTION_STAT_MUSEUMS')); ?></span>
                    </a>
                    <a class="pzs-sec__stat text-decoration-none" href="<?php echo $e($publicationsUrl); ?>">
                        <span class="pzs-sec__stat-num pzs-display" data-pzs-count="<?php echo (int) ($stats['publications'] ?? 0); ?>"><?php echo (int) ($stats['publications'] ?? 0); ?></span>
                        <span class="pzs-sec__stat-lbl pzs-mono"><?php echo $e(Text::_('MOD_PZS_SECTION_STAT_PUBLICATIONS')); ?></span>
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Полоса тематических подборок + управление слайдером -->
        <?php if (($showPills && !empty($landings)) || !empty($items)) : ?>
            <div class="d-flex align-items-center justify-content-between gap-3 mb-4" data-pzs-reveal style="--pzs-stagger: 1;">
                <?php if ($showPills && !empty($landings)) : ?>
                    <div class="pzs-landings-slider flex-grow-1 min-w-0">
                        <div class="swiper pzs-landings-swiper" id="pzsArchiveLandingsSwiper" data-pzs-pills-swiper>
                            <nav class="swiper-wrapper" aria-label="<?php echo $e(Text::_('MOD_PZS_SECTION_ALL_COLLECTIONS')); ?>">
                                <div class="swiper-slide">
                                    <a class="pzs-landing-pill is-active" href="<?php echo $e($catalogUrl); ?>">
                                        <?php echo $e(Text::_('MOD_PZS_SECTION_ALL_COLLECTIONS')); ?>
                                    </a>
                                </div>
                                <?php foreach ($landings as $lp) :
                                    $lpUrl = Route::_('index.php?option=com_pzs&view=landing&id=' . (int) $lp->id . ':' . $lp->alias);
                                    ?>
                                    <div class="swiper-slide">
                                        <a class="pzs-landing-pill" href="<?php echo $e($lpUrl); ?>">
                                            <?php echo $e($lp->title); ?>
                                        </a>
                                    </div>
                                <?php endforeach; ?>
                            </nav>
                        </div>
                        <div class="pzs-pills-nav d-none d-sm-inline-flex">
                            <button type="button" class="pzs-swiper-btn" data-pzs-swiper-prev="pzsArchiveLandingsSwiper" aria-label="<?php echo $e(Text::_('JPREVIOUS')); ?>">&lsaquo;</button>
                            <button type="button" class="pzs-swiper-btn" data-pzs-swiper-next="pzsArchiveLandingsSwiper" aria-label="<?php echo $e(Text::_('JNEXT')); ?>">&rsaquo;</button>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (!empty($items)) : ?>
                    <div class="pzs-swiper-controls d-none d-md-flex align-items-center gap-2 ms-auto flex-shrink-0">
                        <button type="button" class="pzs-swiper-btn" data-pzs-swiper-prev="pzsArchiveSwiper" aria-label="<?php echo $e(Text::_('JPREVIOUS')); ?>">&larr;</button>
                        <button type="button" class="pzs-swiper-btn" data-pzs-swiper-next="pzsArchiveSwiper" aria-label="<?php echo $e(Text::_('JNEXT')); ?>">&rarr;</button>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- Витрина избранных памятников (WT JSwiper) -->
        <?php if (!empty($items)) : ?>
            <div class="swiper pzs-swiper" id="pzsArchiveSwiper" data-pzs-swiper>
                <div class="swiper-wrapper">
                    <?php foreach ($items as $idx => $item) :
                        $url    = Route::_('index.php?option=com_pzs&view=exhibit&id=' . (int) $item->id . ':' . $item->alias);
                        $teaser = class_exists(\Pzs\Component\Pzs\Site\Helper\DictionaryHelper::class)
                            ? \Pzs\Component\Pzs\Site\Helper\DictionaryHelper::getTeaserImage($item)
                            : ['path' => ltrim((string) strtok((string) ($item->main_image ?? ''), '#'), '/'), 'isOriginal' => false];
                        $img    = $teaser['path'] !== '' ? $root . $teaser['path'] : '';
                        $isOrig = $teaser['isOriginal'];
                        ?>
                        <div class="swiper-slide"<?php echo $idx < 4 ? ' data-pzs-reveal style="--pzs-stagger: ' . ($idx + 1) . ';"' : ''; ?>>
                            <article class="card h-100 pzs-card">
                                <?php if ($img || $showCompare) : ?>
                                    <div class="pzs-card__actions">
                                        <?php if ($img) :
                                            $caption = trim(($item->catalog_code ? $item->catalog_code . ' — ' : '') . $item->title);
                                            ?>
                                            <a
                                                href="<?php echo $e($img); ?>"
                                                class="pzs-card-action"
                                                data-fancybox
                                                data-caption="<?php echo $e($caption); ?>"
                                                title="<?php echo $e(Text::_('COM_PZS_SITE_ZOOM_PHOTO')); ?>"
                                                aria-label="<?php echo $e(Text::_('COM_PZS_SITE_ZOOM_PHOTO')); ?>"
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
                                                data-id="<?php echo (int) $item->id; ?>"
                                                data-code="<?php echo $e((string) $item->catalog_code); ?>"
                                                data-title="<?php echo $e((string) $item->title); ?>"
                                                data-image="<?php echo $e($img); ?>"
                                                title="<?php echo $e(Text::_('COM_PZS_SITE_COMPARE_BTN')); ?>"
                                                aria-label="<?php echo $e(Text::_('COM_PZS_SITE_COMPARE_BTN')); ?>"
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

                                <a href="<?php echo $e($url); ?>" class="pzs-card__media<?php echo $isOrig ? ' pzs-card__media--orig' : ''; ?> text-decoration-none d-flex align-items-center justify-content-center p-3">
                                    <?php if ($img) : ?>
                                        <img src="<?php echo $e($img); ?>" alt="<?php echo $e($item->title); ?>" loading="lazy" decoding="async">
                                    <?php else : ?>
                                        <span class="text-body-secondary small pzs-mono"><?php echo $e(Text::_('COM_PZS_SITE_NO_PHOTO')); ?></span>
                                    <?php endif; ?>
                                </a>

                                <div class="card-body d-flex flex-column">
                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2 pzs-mono small" style="color: var(--pzs-gold-light); font-size: 0.72rem;">
                                        <?php if ($item->catalog_code) : ?>
                                            <span><?php echo $e($item->catalog_code); ?></span>
                                        <?php endif; ?>
                                        <?php if ($item->dating_label) : ?>
                                            <span class="text-body-secondary">&bull; <?php echo $e($item->dating_label); ?></span>
                                        <?php endif; ?>
                                    </div>

                                    <h3 class="h5 pzs-display mb-2">
                                        <a class="text-decoration-none link-light stretched-link" href="<?php echo $e($url); ?>">
                                            <?php echo $e($item->title); ?>
                                        </a>
                                    </h3>

                                    <div class="small text-body-secondary mt-auto pt-2 border-top d-flex align-items-center justify-content-between gap-2">
                                        <span class="text-truncate">
                                            <?php echo $e($item->culture_title ?: ($item->site_title ?: '')); ?>
                                        </span>
                                        <span style="color: var(--pzs-gold-light);" aria-hidden="true">&rarr;</span>
                                    </div>
                                </div>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="swiper-pagination pzs-swiper-pagination mt-4 position-static" data-pzs-swiper-pagination="pzsArchiveSwiper"></div>
            </div>
        <?php endif; ?>

        <!-- Нижняя строка с кнопками -->
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3 mt-4 pt-2" data-pzs-reveal style="--pzs-stagger: 2;">
            <p class="small text-body-secondary mb-0" style="max-width: 34rem;">
                <?php echo $e($note); ?>
            </p>
            <div class="d-flex flex-wrap gap-3">
                <a class="btn pzs-btn-gold d-inline-flex align-items-center gap-2" href="<?php echo $e($catalogUrl); ?>">
                    <span><?php echo $e(Text::_('MOD_PZS_SECTION_BTN_CATALOG')); ?></span>
                    <span class="pzs-btn-arrow" aria-hidden="true">&rarr;</span>
                </a>
                <a class="btn pzs-btn-ghost d-inline-flex align-items-center gap-2" href="<?php echo $e($mapUrl); ?>">
                    <span class="ico-pin" aria-hidden="true"></span>
                    <span><?php echo $e(Text::_('MOD_PZS_SECTION_BTN_MAP')); ?></span>
                </a>
            </div>
        </div>
    </div>
</div>
