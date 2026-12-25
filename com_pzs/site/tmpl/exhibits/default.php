<?php

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Pzs\Component\Pzs\Site\Helper\DictionaryHelper;

$wa = Factory::getApplication()->getDocument()->getWebAssetManager();
if ($wa->assetExists('preset', 'swiper-bundle')) {
    $wa->usePreset('swiper-bundle');
}

$root = rtrim(Uri::root(), '/') . '/';
$st   = $this->state;
$opts = $this->filterOptions;

$motifs = DictionaryHelper::getMotifLabels(false);
$lizardOpts = [
    'left'       => Text::_('COM_PZS_SITE_LIZARD_LEFT'),
    'right'      => Text::_('COM_PZS_SITE_LIZARD_RIGHT'),
    'opposed'    => Text::_('COM_PZS_SITE_LIZARD_OPPOSED'),
    'double'     => Text::_('COM_PZS_SITE_LIZARD_DOUBLE'),
    'two_headed' => Text::_('COM_PZS_SITE_LIZARD_TWO_HEADED'),
];
$profileOpts = [
    'front'     => Text::_('COM_PZS_SITE_PROFILE_FRONT'),
    'left'      => Text::_('COM_PZS_SITE_PROFILE_LEFT'),
    'right'     => Text::_('COM_PZS_SITE_PROFILE_RIGHT'),
    'symmetric' => Text::_('COM_PZS_SITE_PROFILE_SYMMETRIC'),
];
$borderOpts = [
    'rope'     => Text::_('COM_PZS_SITE_BORDER_ROPE'),
    'smooth'   => Text::_('COM_PZS_SITE_BORDER_SMOOTH'),
    'elk_arch' => Text::_('COM_PZS_SITE_BORDER_ELK_ARCH'),
];
$storageOpts = [
    'museum'     => Text::_('COM_PZS_SITE_STORAGE_MUSEUM'),
    'university' => Text::_('COM_PZS_SITE_STORAGE_UNIVERSITY'),
    'private'    => Text::_('COM_PZS_SITE_STORAGE_PRIVATE'),
    'lost'       => Text::_('COM_PZS_SITE_STORAGE_LOST'),
];

$selSearch   = (string) $st->get('filter.search', '');
$selCultures = (array) $st->get('filter.culture_ids', []);
$selCats     = (array) $st->get('filter.catids', []);
$selMotifs   = (array) $st->get('filter.motifs', []);
$selLizards  = (array) $st->get('filter.lizard_directions', []);
$selProfiles = (array) $st->get('filter.profile_directions', []);
$selBorders  = (array) $st->get('filter.border_types', []);
$selBasins   = (array) $st->get('filter.river_basins', []);
$selMuseums  = (array) $st->get('filter.museum_ids', []);
$selStorages = (array) $st->get('filter.storage_types', []);
$selChest    = (int) $st->get('filter.has_chest_face', 0);
$selWings    = (int) $st->get('filter.has_wings', 0);
$selFrom     = (string) $st->get('filter.date_from', '');
$selTo       = (string) $st->get('filter.date_to', '');
$selSort     = (string) $st->get('list.sort', 'newest');

$sortOptions = [
    'newest'      => Text::_('COM_PZS_SITE_SORT_NEWEST'),
    'oldest'      => Text::_('COM_PZS_SITE_SORT_OLDEST'),
    'featured'    => Text::_('COM_PZS_SITE_SORT_FEATURED'),
    'chrono_asc'  => Text::_('COM_PZS_SITE_SORT_CHRONO_ASC'),
    'chrono_desc' => Text::_('COM_PZS_SITE_SORT_CHRONO_DESC'),
    'code_asc'    => Text::_('COM_PZS_SITE_SORT_CODE_ASC'),
    'code_desc'   => Text::_('COM_PZS_SITE_SORT_CODE_DESC'),
    'title'       => Text::_('COM_PZS_SITE_SORT_TITLE'),
];

// Собираем карту подписей для чипсов активных фильтров
$cultureMap = [];
foreach ($opts['cultures'] as $c) {
    $cultureMap[(int) $c->id] = $c->title;
}
$catMap = [];
foreach ($opts['categories'] as $cat) {
    $catMap[(int) $cat->id] = $cat->title;
}
$museumMap = [];
foreach ($opts['museums'] as $m) {
    $museumMap[(int) $m->id] = $m->short_name ?: $m->title;
}

$activeChips = [];
if ($selSearch !== '') {
    $activeChips[] = ['group' => Text::_('JSEARCH_FILTER_SUBMIT'), 'label' => $selSearch, 'name' => 'q', 'value' => ''];
}
foreach ($selCultures as $id) {
    if (isset($cultureMap[$id])) {
        $activeChips[] = ['group' => Text::_('COM_PZS_SITE_CULTURE'), 'label' => $cultureMap[$id], 'name' => 'culture[]', 'value' => (string) $id];
    }
}
foreach ($selCats as $id) {
    if (isset($catMap[$id])) {
        $activeChips[] = ['group' => Text::_('COM_PZS_SITE_TYPOLOGY'), 'label' => $catMap[$id], 'name' => 'catid[]', 'value' => (string) $id];
    }
}
foreach ($selMotifs as $v) {
    $activeChips[] = ['group' => Text::_('COM_PZS_SITE_MOTIF'), 'label' => $motifs[$v] ?? $v, 'name' => 'motif[]', 'value' => $v];
}
foreach ($selLizards as $v) {
    $activeChips[] = ['group' => Text::_('COM_PZS_SITE_LIZARD_DIR'), 'label' => $lizardOpts[$v] ?? $v, 'name' => 'lizard[]', 'value' => $v];
}
foreach ($selProfiles as $v) {
    $activeChips[] = ['group' => Text::_('COM_PZS_SITE_PROFILE'), 'label' => $profileOpts[$v] ?? $v, 'name' => 'profile[]', 'value' => $v];
}
foreach ($selBorders as $v) {
    $activeChips[] = ['group' => Text::_('COM_PZS_SITE_BORDER'), 'label' => $borderOpts[$v] ?? $v, 'name' => 'border[]', 'value' => $v];
}
foreach ($selBasins as $v) {
    $activeChips[] = ['group' => Text::_('COM_PZS_SITE_BASIN'), 'label' => $v, 'name' => 'basin[]', 'value' => $v];
}
foreach ($selMuseums as $id) {
    if (isset($museumMap[$id])) {
        $activeChips[] = ['group' => Text::_('COM_PZS_SITE_MUSEUM'), 'label' => $museumMap[$id], 'name' => 'museum[]', 'value' => (string) $id];
    }
}
foreach ($selStorages as $v) {
    $activeChips[] = ['group' => Text::_('COM_PZS_SITE_STORAGE_TYPE'), 'label' => $storageOpts[$v] ?? $v, 'name' => 'storage[]', 'value' => $v];
}
if ($selFrom !== '') {
    $activeChips[] = ['group' => Text::_('COM_PZS_SITE_DATING'), 'label' => '≥ ' . $selFrom, 'name' => 'from', 'value' => ''];
}
if ($selTo !== '') {
    $activeChips[] = ['group' => Text::_('COM_PZS_SITE_DATING'), 'label' => '≤ ' . $selTo, 'name' => 'to', 'value' => ''];
}
if ($selChest === 1) {
    $activeChips[] = ['group' => '', 'label' => Text::_('COM_PZS_SITE_CHEST_FACE'), 'name' => 'chest_face', 'value' => ''];
}
if ($selWings === 1) {
    $activeChips[] = ['group' => '', 'label' => Text::_('COM_PZS_SITE_WINGS'), 'name' => 'wings', 'value' => ''];
}

$landingRules = $this->landing ? (array) ($this->landing->rules ?? []) : [];
$mergeRule    = static function (string $key, array $userVals) use ($landingRules): array {
    $base = isset($landingRules[$key]) ? (array) $landingRules[$key] : [];

    return $userVals ?: $base;
};

$mapQuery = array_filter([
    'q'          => $selSearch,
    'culture'    => $mergeRule('culture', $selCultures),
    'catid'      => $mergeRule('catid', $selCats),
    'site'       => $mergeRule('site', []),
    'basin'      => $mergeRule('basin', $selBasins),
    'museum'     => $mergeRule('museum', $selMuseums),
    'storage'    => $mergeRule('storage', $selStorages),
    'lizard'     => $mergeRule('lizard', $selLizards),
    'profile'    => $mergeRule('profile', $selProfiles),
    'border'     => $mergeRule('border', $selBorders),
    'motif'      => $mergeRule('motif', $selMotifs),
    'chest_face' => $selChest ?: (int) ($landingRules['chest_face'] ?? 0),
    'wings'      => $selWings ?: (int) ($landingRules['wings'] ?? 0),
    'from'       => $selFrom !== '' ? $selFrom : (string) ($landingRules['from'] ?? ''),
    'to'         => $selTo !== '' ? $selTo : (string) ($landingRules['to'] ?? ''),
]);

$mapUrl         = Route::_('index.php?option=com_pzs&view=map' . ($mapQuery ? '&' . http_build_query($mapQuery) : ''));
$compareUrl     = Route::_('index.php?option=com_pzs&view=compare');
$catalogHomeUrl = Route::_('index.php?option=com_pzs&view=exhibits');
$formActionUrl  = $this->baseUrl ?: $catalogHomeUrl;
$colsSm         = max(1, min(3, (int) $this->params->get('catalog_cols_sm', 2)));
$colsLg         = max(2, min(4, (int) $this->params->get('catalog_cols_lg', 3)));
$colsXl         = max(3, min(6, (int) $this->params->get('catalog_cols_xl', 4)));
$colsXxl        = max(3, min(6, (int) $this->params->get('catalog_cols_xxl', 5)));
$mediaHeight    = max(160, min(360, (int) $this->params->get('card_media_height', 240)));
$showCompare    = (int) $this->params->get('catalog_show_compare', 1) === 1;
$showMapBtn     = (int) $this->params->get('catalog_show_map_btn', 1) === 1;
$showCounts     = (int) $this->params->get('filter_show_counts', 1) === 1;
$cascade        = (int) $this->params->get('filter_cascade', 1) === 1;
$paginationMode = (string) $this->params->get('pagination_mode', 'ajax');
$facets         = is_array($this->facets ?? null) ? $this->facets : [];
$pageEyebrow    = $this->landing && trim((string) $this->landing->eyebrow) !== ''
    ? (string) $this->landing->eyebrow
    : Text::_('COM_PZS_SITE_CATALOG_EYEBROW');
$pageTitle      = $this->landing
    ? (string) $this->landing->title
    : Text::_('COM_PZS_SITE_CATALOG_TITLE');
$catalogIntro   = $this->landing
    ? trim((string) $this->landing->introtext)
    : trim((string) $this->menuParams->get('catalog_intro', ''));
$catalogBottom  = $this->landing
    ? trim((string) $this->landing->fulltext)
    : trim((string) $this->menuParams->get('catalog_bottom', ''));
$shownCount     = min((int) $this->pagination->total, (int) $this->pagination->limitstart + count($this->items));
$isFirstClean   = (int) $this->pagination->limitstart === 0 && empty($activeChips);
$gridClass      = "row g-4 row-cols-1 row-cols-sm-{$colsSm} row-cols-lg-{$colsLg} row-cols-xl-{$colsXl} row-cols-xxl-{$colsXxl}";

$sciCount = count($selLizards) + count($selProfiles) + count($selBorders) + count($selBasins) + count($selMuseums) + count($selStorages)
    + ($selChest === 1 ? 1 : 0) + ($selWings === 1 ? 1 : 0) + ($selFrom !== '' ? 1 : 0) + ($selTo !== '' ? 1 : 0);
$hasSciFilters = $sciCount > 0;
$totalCount    = (int) $this->pagination->total;

$selectedLabel   = Text::_('COM_PZS_SITE_ACTIVE_FILTERS');
$searchOptHolder = Text::_('JSEARCH_FILTER_SUBMIT') . '…';

$renderMultiSelect = static function (string $facetKey, string $name, string $placeholder, array $options, array $selected) use ($selectedLabel, $searchOptHolder, $facets, $showCounts, $cascade): string {
    $selectedStr = array_map('strval', $selected);
    $count       = count($selectedStr);
    $e           = static fn ($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
    $facetMap    = $facets[$facetKey] ?? [];

    $html  = '<div class="dropdown pzs-ms" data-pzs-ms data-placeholder="' . $e($placeholder) . '" data-selected-label="' . $e($selectedLabel) . '">';
    $html .= '<button type="button" class="pzs-ms__btn' . ($count ? ' has-value' : '') . '" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">';
    $html .= '<span class="pzs-ms__label text-truncate" data-pzs-ms-label>' . $e($count ? $selectedLabel : $placeholder) . '</span>';
    $html .= '<span class="pzs-ms__right">';
    $html .= '<span class="pzs-ms__count' . ($count ? '' : ' d-none') . '" data-pzs-ms-count>' . $count . '</span>';
    $html .= '<span class="icon-chevron-down pzs-ms__caret" aria-hidden="true"></span>';
    $html .= '</span></button>';
    $html .= '<div class="dropdown-menu pzs-ms__menu w-100 p-2">';
    if (count($options) > 6) {
        $html .= '<input type="search" class="form-control form-control-sm pzs-ms__search mb-2" data-pzs-ms-search placeholder="' . $e($searchOptHolder) . '">';
    }
    $html .= '<div class="pzs-ms__list">';
    foreach ($options as $val => $label) {
        $valStr     = (string) $val;
        $isChecked  = in_array($valStr, $selectedStr, true);
        $cnt        = (int) ($facetMap[$valStr] ?? 0);
        $isDisabled = $cascade && $cnt === 0 && !$isChecked;
        $checked    = $isChecked ? ' checked' : '';
        $disabled   = $isDisabled ? ' disabled' : '';

        $html .= '<label class="pzs-ms__opt' . ($isDisabled ? ' is-disabled' : '') . '" data-pzs-ms-opt data-facet-key="' . $e($facetKey) . '" data-facet-val="' . $e($valStr) . '">';
        $html .= '<input type="checkbox" class="form-check-input mt-0 flex-shrink-0" name="' . $e($name) . '" value="' . $e($valStr) . '"' . $checked . $disabled . '>';
        $html .= '<span class="pzs-ms__opt-text">' . $e($label) . '</span>';
        if ($showCounts) {
            $html .= '<span class="pzs-ms__opt-count" data-pzs-opt-count>' . $cnt . '</span>';
        }
        $html .= '</label>';
    }
    $html .= '</div></div></div>';

    return $html;
};

$cultureOptions = [];
foreach ($opts['cultures'] as $c) {
    $cultureOptions[(int) $c->id] = $c->title;
}
$catOptions = [];
foreach ($opts['categories'] as $cat) {
    $catOptions[(int) $cat->id] = str_repeat('— ', max(0, (int) $cat->level - 1)) . $cat->title;
}
$museumOptions = [];
foreach ($opts['museums'] as $m) {
    $museumOptions[(int) $m->id] = $m->short_name ?: $m->title;
}
$basinOptions = [];
foreach ($opts['basins'] as $b) {
    $basinOptions[$b] = $b;
}
?>
<div class="pzs-catalog" style="--pzs-card-media-h: <?php echo $mediaHeight; ?>px;" data-pzs-pagination-mode="<?php echo htmlspecialchars($paginationMode, ENT_QUOTES, 'UTF-8'); ?>" data-pzs-compare-url="<?php echo htmlspecialchars($compareUrl, ENT_QUOTES, 'UTF-8'); ?>" data-pzs-compare-label="<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_COMPARE_BTN'), ENT_QUOTES, 'UTF-8'); ?>" data-pzs-compare-clear-label="<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_COMPARE_CLEAR'), ENT_QUOTES, 'UTF-8'); ?>">
    <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
        <div class="flex-grow-1" style="max-width: 54rem;">
            <p class="pzs-eyebrow mb-2"><?php echo htmlspecialchars($pageEyebrow, ENT_QUOTES, 'UTF-8'); ?></p>
            <h1 class="pzs-display display-5 mb-0"><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></h1>
            <?php if ($catalogIntro !== '') : ?>
                <div class="pzs-catalog__intro text-body-secondary mt-3"><?php echo $catalogIntro; ?></div>
            <?php endif; ?>
        </div>
        <?php if ($showMapBtn) : ?>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn pzs-btn-gold pzs-btn-sm d-inline-flex align-items-center gap-2" data-pzs-map-link href="<?php echo htmlspecialchars($mapUrl, ENT_QUOTES, 'UTF-8'); ?>">
                    <span class="ico-pin" aria-hidden="true"></span>
                    <span><?php echo Text::_('COM_PZS_SITE_SHOW_ON_MAP'); ?></span>
                </a>
            </div>
        <?php endif; ?>
    </div>

    <?php if (!empty($this->landings)) : ?>
        <div class="pzs-landings-slider mb-3">
            <div class="swiper pzs-landings-swiper" id="pzsCatalogLandingsSwiper" data-pzs-pills-swiper>
                <nav class="swiper-wrapper" aria-label="<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_TYPOLOGY'), ENT_QUOTES, 'UTF-8'); ?>">
                    <div class="swiper-slide">
                        <a class="pzs-landing-pill<?php echo !$this->landing ? ' is-active' : ''; ?>" href="<?php echo htmlspecialchars($catalogHomeUrl, ENT_QUOTES, 'UTF-8'); ?>">
                            <?php echo Text::_('COM_PZS_SITE_ALL_EXHIBITS'); ?>
                        </a>
                    </div>
                    <?php foreach ($this->landings as $lp) :
                        $lpUrl    = Route::_('index.php?option=com_pzs&view=landing&id=' . (int) $lp->id . ':' . $lp->alias);
                        $isActive = $this->landing && (int) $this->landing->id === (int) $lp->id;
                        ?>
                        <div class="swiper-slide">
                            <a class="pzs-landing-pill<?php echo $isActive ? ' is-active' : ''; ?>" href="<?php echo htmlspecialchars($lpUrl, ENT_QUOTES, 'UTF-8'); ?>">
                                <?php echo htmlspecialchars($lp->title, ENT_QUOTES, 'UTF-8'); ?>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </nav>
            </div>
            <div class="pzs-pills-nav d-none d-sm-inline-flex">
                <button type="button" class="pzs-swiper-btn" data-pzs-swiper-prev="pzsCatalogLandingsSwiper" aria-label="<?php echo htmlspecialchars(Text::_('JPREVIOUS'), ENT_QUOTES, 'UTF-8'); ?>">&lsaquo;</button>
                <button type="button" class="pzs-swiper-btn" data-pzs-swiper-next="pzsCatalogLandingsSwiper" aria-label="<?php echo htmlspecialchars(Text::_('JNEXT'), ENT_QUOTES, 'UTF-8'); ?>">&rsaquo;</button>
            </div>
        </div>
    <?php endif; ?>

    <form id="pzsCatalogForm" method="get" action="<?php echo htmlspecialchars($formActionUrl, ENT_QUOTES, 'UTF-8'); ?>" class="pzs-panel pzs-filter-panel p-3 p-lg-4 mb-4" data-pzs-catalog-form data-pzs-cascade="<?php echo $cascade ? '1' : '0'; ?>" data-pzs-show-counts="<?php echo $showCounts ? '1' : '0'; ?>">
        <div class="row g-3 align-items-end">
            <div class="col-12 col-md-6 col-xl-3">
                <label class="form-label small text-body-secondary"><?php echo Text::_('COM_PZS_SITE_SEARCH_LABEL'); ?></label>
                <input type="search" name="q" class="form-control form-control-sm pzs-filter-input" value="<?php echo htmlspecialchars($selSearch, ENT_QUOTES, 'UTF-8'); ?>" placeholder="<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_SEARCH_PLACEHOLDER'), ENT_QUOTES, 'UTF-8'); ?>">
            </div>
            <div class="col-12 col-md-6 col-xl-2">
                <label class="form-label small text-body-secondary"><?php echo Text::_('COM_PZS_SITE_CULTURE'); ?></label>
                <?php echo $renderMultiSelect('culture', 'culture[]', Text::_('COM_PZS_SITE_ALL_CULTURES'), $cultureOptions, $selCultures); ?>
            </div>
            <div class="col-12 col-md-6 col-xl-2">
                <label class="form-label small text-body-secondary"><?php echo Text::_('COM_PZS_SITE_TYPOLOGY'); ?></label>
                <?php echo $renderMultiSelect('catid', 'catid[]', Text::_('COM_PZS_SITE_ALL_TYPES'), $catOptions, $selCats); ?>
            </div>
            <div class="col-12 col-md-6 col-xl-2">
                <label class="form-label small text-body-secondary"><?php echo Text::_('COM_PZS_SITE_MOTIF'); ?></label>
                <?php echo $renderMultiSelect('motif', 'motif[]', Text::_('COM_PZS_SITE_ANY_MOTIF'), $motifs, $selMotifs); ?>
            </div>
            <div class="col-12 col-xl-3 d-flex align-items-stretch gap-2">
                <button type="submit" class="btn pzs-btn-gold pzs-btn-sm flex-grow-1"><?php echo Text::_('COM_PZS_SITE_APPLY'); ?></button>
                <button type="button" class="btn pzs-btn-ghost pzs-btn-sm d-inline-flex align-items-center gap-2" data-bs-toggle="collapse" data-bs-target="#pzsSciFilters" aria-expanded="<?php echo $hasSciFilters ? 'true' : 'false'; ?>">
                    <span><?php echo Text::_('COM_PZS_SITE_TRAITS_BTN'); ?></span>
                    <span class="pzs-filter-badge<?php echo $sciCount === 0 ? ' d-none' : ''; ?>" data-pzs-sci-count><?php echo $sciCount; ?></span>
                </button>
                <a href="<?php echo htmlspecialchars($formActionUrl, ENT_QUOTES, 'UTF-8'); ?>" class="btn pzs-btn-ghost pzs-btn-sm pzs-btn-icon" data-pzs-filter-reset title="<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_RESET'), ENT_QUOTES, 'UTF-8'); ?>" aria-label="<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_RESET'), ENT_QUOTES, 'UTF-8'); ?>">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="M18 6 6 18M6 6l12 12"/>
                    </svg>
                </a>
            </div>
        </div>

        <div class="collapse<?php echo $hasSciFilters ? ' show' : ''; ?> mt-3 pt-3 border-top" id="pzsSciFilters">
            <div class="row g-3">
                <div class="col-12 col-md-6 col-lg-3">
                    <label class="form-label small text-body-secondary"><?php echo Text::_('COM_PZS_SITE_LIZARD_DIR'); ?></label>
                    <?php echo $renderMultiSelect('lizard', 'lizard[]', Text::_('COM_PZS_SITE_ANY'), $lizardOpts, $selLizards); ?>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <label class="form-label small text-body-secondary"><?php echo Text::_('COM_PZS_SITE_PROFILE'); ?></label>
                    <?php echo $renderMultiSelect('profile', 'profile[]', Text::_('COM_PZS_SITE_ANY_M'), $profileOpts, $selProfiles); ?>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <label class="form-label small text-body-secondary"><?php echo Text::_('COM_PZS_SITE_BORDER'); ?></label>
                    <?php echo $renderMultiSelect('border', 'border[]', Text::_('COM_PZS_SITE_ANY_N'), $borderOpts, $selBorders); ?>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <label class="form-label small text-body-secondary"><?php echo Text::_('COM_PZS_SITE_BASIN'); ?></label>
                    <?php echo $renderMultiSelect('basin', 'basin[]', Text::_('COM_PZS_SITE_ALL_BASINS'), $basinOptions, $selBasins); ?>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <label class="form-label small text-body-secondary"><?php echo Text::_('COM_PZS_SITE_MUSEUM'); ?></label>
                    <?php echo $renderMultiSelect('museum', 'museum[]', Text::_('COM_PZS_SITE_ALL_MUSEUMS'), $museumOptions, $selMuseums); ?>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <label class="form-label small text-body-secondary"><?php echo Text::_('COM_PZS_SITE_STORAGE_TYPE'); ?></label>
                    <?php echo $renderMultiSelect('storage', 'storage[]', Text::_('COM_PZS_SITE_STORAGE_ALL'), $storageOpts, $selStorages); ?>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <label class="form-label small text-body-secondary"><?php echo Text::_('COM_PZS_SITE_DATING_RANGE'); ?></label>
                    <div class="input-group input-group-sm">
                        <input type="number" name="from" class="form-control pzs-filter-input" placeholder="-700" value="<?php echo htmlspecialchars($selFrom, ENT_QUOTES, 'UTF-8'); ?>">
                        <input type="number" name="to" class="form-control pzs-filter-input" placeholder="1200" value="<?php echo htmlspecialchars($selTo, ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                </div>
                <?php
                $chestCnt = (int) ($facets['chest_face']['1'] ?? 0);
                $chestDis = $cascade && $chestCnt === 0 && $selChest !== 1;
                $wingsCnt = (int) ($facets['wings']['1'] ?? 0);
                $wingsDis = $cascade && $wingsCnt === 0 && $selWings !== 1;
                ?>
                <div class="col-12 col-md-6 col-lg-3 d-flex flex-wrap align-items-end gap-4 pb-1">
                    <div class="form-check<?php echo $chestDis ? ' is-disabled' : ''; ?>" data-facet-key="chest_face" data-facet-val="1">
                        <input class="form-check-input" type="checkbox" name="chest_face" value="1" id="fltChest" <?php echo $selChest === 1 ? 'checked' : ''; ?><?php echo $chestDis ? ' disabled' : ''; ?>>
                        <label class="form-check-label small" for="fltChest">
                            <?php echo Text::_('COM_PZS_SITE_CHEST_FACE'); ?>
                            <?php if ($showCounts) : ?>
                                <span class="pzs-ms__opt-count ms-1" data-pzs-opt-count><?php echo $chestCnt; ?></span>
                            <?php endif; ?>
                        </label>
                    </div>
                    <div class="form-check<?php echo $wingsDis ? ' is-disabled' : ''; ?>" data-facet-key="wings" data-facet-val="1">
                        <input class="form-check-input" type="checkbox" name="wings" value="1" id="fltWings" <?php echo $selWings === 1 ? 'checked' : ''; ?><?php echo $wingsDis ? ' disabled' : ''; ?>>
                        <label class="form-check-label small" for="fltWings">
                            <?php echo Text::_('COM_PZS_SITE_WINGS'); ?>
                            <?php if ($showCounts) : ?>
                                <span class="pzs-ms__opt-count ms-1" data-pzs-opt-count><?php echo $wingsCnt; ?></span>
                            <?php endif; ?>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <div class="pzs-catalog-results" data-pzs-catalog-results data-pzs-facets="<?php echo htmlspecialchars(json_encode($facets, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8'); ?>">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="pzs-mono small text-body-secondary">
                    <?php echo Text::_('COM_PZS_SITE_FOUND_COUNT'); ?>: <strong class="text-light"><?php echo $totalCount; ?></strong>
                </span>
                <?php if (!empty($activeChips)) : ?>
                    <span class="text-body-secondary opacity-25">|</span>
                    <?php foreach ($activeChips as $chip) : ?>
                        <button
                            type="button"
                            class="pzs-active-chip"
                            data-pzs-remove-filter
                            data-filter-name="<?php echo htmlspecialchars($chip['name'], ENT_QUOTES, 'UTF-8'); ?>"
                            data-filter-value="<?php echo htmlspecialchars($chip['value'], ENT_QUOTES, 'UTF-8'); ?>"
                        >
                            <?php if ($chip['group'] !== '') : ?>
                                <span class="pzs-active-chip__group"><?php echo htmlspecialchars($chip['group'], ENT_QUOTES, 'UTF-8'); ?>:</span>
                            <?php endif; ?>
                            <span><?php echo htmlspecialchars($chip['label'], ENT_QUOTES, 'UTF-8'); ?></span>
                            <span class="pzs-active-chip__x" aria-hidden="true">&times;</span>
                        </button>
                    <?php endforeach; ?>
                    <button type="button" class="btn btn-link btn-sm p-0 ms-1 text-decoration-none pzs-mono small" data-pzs-filter-reset>
                        <?php echo Text::_('COM_PZS_SITE_RESET_ALL'); ?>
                    </button>
                <?php endif; ?>
            </div>
            <div class="d-flex align-items-center gap-2 ms-auto">
                <label for="pzsSortSelect" class="pzs-mono small text-body-secondary text-nowrap mb-0"><?php echo Text::_('COM_PZS_SITE_SORT_LABEL'); ?>:</label>
                <select id="pzsSortSelect" name="sort" form="pzsCatalogForm" class="form-select form-select-sm pzs-filter-input w-auto" onchange="this.form && (this.form.requestSubmit ? this.form.requestSubmit() : this.form.submit())">
                    <?php foreach ($sortOptions as $sKey => $sLabel) : ?>
                        <option value="<?php echo htmlspecialchars($sKey, ENT_QUOTES, 'UTF-8'); ?>"<?php echo $selSort === $sKey ? ' selected' : ''; ?>>
                            <?php echo htmlspecialchars($sLabel, ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <?php if (empty($this->items)) : ?>
            <div class="pzs-panel p-5 text-center text-body-secondary">
                <?php echo Text::_('COM_PZS_SITE_NO_RESULTS'); ?>
            </div>
        <?php else : ?>
            <div class="<?php echo $gridClass; ?>" data-pzs-catalog-grid>
                <?php foreach ($this->items as $item) :
                    $url      = Route::_('index.php?option=com_pzs&view=exhibit&id=' . (int) $item->id . ':' . $item->alias);
                    $teaser   = DictionaryHelper::getTeaserImage($item);
                    $img      = $teaser['path'] !== '' ? $root . $teaser['path'] : '';
                    $isOrig   = $teaser['isOriginal'];
                    ?>
                    <div class="col">
                        <article class="card h-100 pzs-card">
                            <?php if ($img || $showCompare) : ?>
                                <div class="pzs-card__actions">
                                    <?php if ($img) :
                                        $caption = trim(($item->catalog_code ? $item->catalog_code . ' — ' : '') . $item->title);
                                        ?>
                                        <a
                                            href="<?php echo htmlspecialchars($img, ENT_QUOTES, 'UTF-8'); ?>"
                                            class="pzs-card-action"
                                            data-fancybox
                                            data-caption="<?php echo htmlspecialchars($caption, ENT_QUOTES, 'UTF-8'); ?>"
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
                                            data-id="<?php echo (int) $item->id; ?>"
                                            data-code="<?php echo htmlspecialchars((string) $item->catalog_code, ENT_QUOTES, 'UTF-8'); ?>"
                                            data-title="<?php echo htmlspecialchars((string) $item->title, ENT_QUOTES, 'UTF-8'); ?>"
                                            data-image="<?php echo htmlspecialchars($img, ENT_QUOTES, 'UTF-8'); ?>"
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
                            <a href="<?php echo htmlspecialchars($url, ENT_QUOTES, 'UTF-8'); ?>" class="pzs-card__media<?php echo $isOrig ? ' pzs-card__media--orig' : ''; ?> text-decoration-none d-flex align-items-center justify-content-center p-3">
                                <?php if ($img) : ?>
                                    <img src="<?php echo htmlspecialchars($img, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($item->title, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" decoding="async">
                                <?php else : ?>
                                    <span class="text-body-secondary small pzs-mono"><?php echo Text::_('COM_PZS_SITE_NO_PHOTO'); ?></span>
                                <?php endif; ?>
                            </a>
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                    <?php if ($item->catalog_code) : ?>
                                        <span class="pzs-mono small text-body-secondary"><?php echo htmlspecialchars($item->catalog_code, ENT_QUOTES, 'UTF-8'); ?></span>
                                    <?php endif; ?>
                                    <?php if ($item->culture_title) : ?>
                                        <span class="pzs-culture-dot small">
                                            <i style="background: <?php echo htmlspecialchars($item->culture_color ?: '#c9a25d', ENT_QUOTES, 'UTF-8'); ?>"></i>
                                            <?php echo htmlspecialchars($item->culture_title, ENT_QUOTES, 'UTF-8'); ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <h2 class="h5 pzs-display mb-2">
                                    <a class="text-decoration-none link-light stretched-link" href="<?php echo htmlspecialchars($url, ENT_QUOTES, 'UTF-8'); ?>">
                                        <?php echo htmlspecialchars($item->title, ENT_QUOTES, 'UTF-8'); ?>
                                    </a>
                                </h2>
                                <div class="small text-body-secondary mt-auto pt-2 border-top d-flex flex-wrap justify-content-between gap-1">
                                    <span><?php echo htmlspecialchars($item->dating_label ?: '—', ENT_QUOTES, 'UTF-8'); ?></span>
                                    <span><?php echo htmlspecialchars($item->site_title ?: ($item->museum_short ?: ''), ENT_QUOTES, 'UTF-8'); ?></span>
                                </div>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="mt-4 d-flex flex-column align-items-center gap-2" data-pzs-pagination-wrap>
                <?php if ($paginationMode === 'loadmore') : ?>
                    <?php if ($this->nextPageUrl !== '') : ?>
                        <button type="button" class="btn pzs-btn-gold pzs-btn-sm" data-pzs-load-more data-next-url="<?php echo htmlspecialchars($this->nextPageUrl, ENT_QUOTES, 'UTF-8'); ?>">
                            <?php echo Text::_('COM_PZS_SITE_LOAD_MORE'); ?>
                        </button>
                    <?php endif; ?>
                    <?php if ($totalCount > 0) : ?>
                        <div class="small pzs-mono text-body-secondary">
                            <?php echo Text::sprintf('COM_PZS_SITE_SHOWN_OF', $shownCount, $totalCount); ?>
                        </div>
                    <?php endif; ?>
                <?php else : ?>
                    <?php echo $this->pagination->getPagesLinks(); ?>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if ($catalogBottom !== '' && $isFirstClean) : ?>
            <section class="pzs-panel p-4 p-lg-5 mt-5 pzs-prose">
                <?php echo $catalogBottom; ?>
            </section>
        <?php endif; ?>
    </div>
</div>
