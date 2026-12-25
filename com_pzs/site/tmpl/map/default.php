<?php

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Pzs\Component\Pzs\Site\Helper\DictionaryHelper;

$st         = $this->state;
$opts       = $this->filterOptions;
$apiUrl     = Route::_('index.php?option=com_pzs&view=map&format=json', false);
$catalogUrl = Route::_('index.php?option=com_pzs&view=exhibits', false);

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

$showCounts      = (int) $this->params->get('filter_show_counts', 1) === 1;
$cascade         = (int) $this->params->get('filter_cascade', 1) === 1;
$facets          = is_array($this->geoJson['facets'] ?? null) ? $this->geoJson['facets'] : [];
$selectedLabel   = Text::_('COM_PZS_SITE_ACTIVE_FILTERS');
$searchOptHolder = Text::_('JSEARCH_FILTER_SUBMIT') . '…';

$renderMultiSelect = static function (string $facetKey, string $name, string $groupLabel, string $placeholder, array $options, array $selected) use ($selectedLabel, $searchOptHolder, $facets, $showCounts, $cascade): string {
    $selectedStr = array_map('strval', $selected);
    $count       = count($selectedStr);
    $e           = static fn ($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
    $facetMap    = $facets[$facetKey] ?? [];

    $html  = '<div class="dropdown pzs-ms" data-pzs-ms data-group-label="' . $e($groupLabel) . '" data-placeholder="' . $e($placeholder) . '" data-selected-label="' . $e($selectedLabel) . '">';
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

$compareUrl  = Route::_('index.php?option=com_pzs&view=compare');
$showCompare = (int) $this->params->get('catalog_show_compare', 1) === 1;
$chestCnt = (int) ($facets['chest_face']['1'] ?? 0);
$chestDis = $cascade && $chestCnt === 0 && $selChest !== 1;
$wingsCnt = (int) ($facets['wings']['1'] ?? 0);
$wingsDis = $cascade && $wingsCnt === 0 && $selWings !== 1;
?>
<div class="pzs-map-page" data-pzs-compare-url="<?php echo htmlspecialchars($compareUrl, ENT_QUOTES, 'UTF-8'); ?>" data-pzs-compare-label="<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_COMPARE_BTN'), ENT_QUOTES, 'UTF-8'); ?>" data-pzs-compare-clear-label="<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_COMPARE_CLEAR'), ENT_QUOTES, 'UTF-8'); ?>" data-pzs-show-compare="<?php echo $showCompare ? '1' : '0'; ?>" data-pzs-label-zoom="<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_ZOOM_PHOTO'), ENT_QUOTES, 'UTF-8'); ?>" data-pzs-reset-all-label="<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_RESET_ALL'), ENT_QUOTES, 'UTF-8'); ?>" data-pzs-label-on-map="<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_ON_MAP'), ENT_QUOTES, 'UTF-8'); ?>" data-pzs-label-sites="<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_SITES_COUNT'), ENT_QUOTES, 'UTF-8'); ?>" data-pzs-label-exhibits="<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_EXHIBITS_COUNT'), ENT_QUOTES, 'UTF-8'); ?>" data-pzs-empty-site-note="<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_MAP_SITE_EMPTY'), ENT_QUOTES, 'UTF-8'); ?>">
    <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-3">
        <div>
            <p class="pzs-eyebrow mb-1"><?php echo Text::_('COM_PZS_SITE_MAP_EYEBROW'); ?></p>
            <h1 class="pzs-display display-6 mb-0"><?php echo Text::_('COM_PZS_SITE_MAP_TITLE'); ?></h1>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2 gap-md-3 small text-body-secondary">
            <span class="pzs-mono" data-pzs-map-stats>
                <?php echo Text::_('COM_PZS_SITE_SITES_COUNT'); ?>: <strong class="text-light"><?php echo (int) ($this->geoJson['sites'] ?? 0); ?></strong> &bull;
                <?php echo Text::_('COM_PZS_SITE_ON_MAP'); ?>: <strong class="text-light"><?php echo (int) $this->geoJson['mapped']; ?></strong> / <?php echo (int) $this->geoJson['total']; ?>
            </span>
            <a class="btn pzs-btn-ghost pzs-btn-sm" href="<?php echo htmlspecialchars($catalogUrl, ENT_QUOTES, 'UTF-8'); ?>" data-pzs-catalog-link data-catalog-base="<?php echo htmlspecialchars($catalogUrl, ENT_QUOTES, 'UTF-8'); ?>">
                <?php echo Text::_('COM_PZS_SITE_OPEN_IN_CATALOG'); ?>
            </a>
            <a class="btn pzs-btn-ghost pzs-btn-sm" href="<?php echo htmlspecialchars($apiUrl, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" data-pzs-geojson-link>GeoJSON</a>
        </div>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2 mb-3 d-none" data-pzs-map-chips></div>

    <div class="row g-4 align-items-stretch">
        <div class="col-12 col-lg-3 d-flex">
            <form class="pzs-panel pzs-filter-panel p-3 d-flex flex-column gap-3 w-100" data-pzs-map-form data-pzs-cascade="<?php echo $cascade ? '1' : '0'; ?>" data-pzs-show-counts="<?php echo $showCounts ? '1' : '0'; ?>">
                <div>
                    <label class="form-label small text-body-secondary mb-1"><?php echo Text::_('JSEARCH_FILTER_SUBMIT'); ?></label>
                    <input type="search" name="q" class="form-control form-control-sm" data-group-label="<?php echo htmlspecialchars(Text::_('JSEARCH_FILTER_SUBMIT'), ENT_QUOTES, 'UTF-8'); ?>" value="<?php echo htmlspecialchars($selSearch, ENT_QUOTES, 'UTF-8'); ?>" placeholder="<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_SEARCH_PLACEHOLDER'), ENT_QUOTES, 'UTF-8'); ?>">
                </div>

                <div>
                    <label class="form-label small text-body-secondary mb-1"><?php echo Text::_('COM_PZS_SITE_CULTURE'); ?></label>
                    <?php echo $renderMultiSelect('culture', 'culture[]', Text::_('COM_PZS_SITE_CULTURE'), Text::_('COM_PZS_SITE_ALL_CULTURES'), $cultureOptions, $selCultures); ?>
                </div>

                <div>
                    <label class="form-label small text-body-secondary mb-1"><?php echo Text::_('COM_PZS_SITE_TYPOLOGY'); ?></label>
                    <?php echo $renderMultiSelect('catid', 'catid[]', Text::_('COM_PZS_SITE_TYPOLOGY'), Text::_('COM_PZS_SITE_ALL_TYPES'), $catOptions, $selCats); ?>
                </div>

                <div>
                    <label class="form-label small text-body-secondary mb-1"><?php echo Text::_('COM_PZS_SITE_MOTIF'); ?></label>
                    <?php echo $renderMultiSelect('motif', 'motif[]', Text::_('COM_PZS_SITE_MOTIF'), Text::_('COM_PZS_SITE_ANY_MOTIF'), $motifs, $selMotifs); ?>
                </div>

                <div>
                    <label class="form-label small text-body-secondary mb-1"><?php echo Text::_('COM_PZS_SITE_LIZARD_DIR'); ?></label>
                    <?php echo $renderMultiSelect('lizard', 'lizard[]', Text::_('COM_PZS_SITE_LIZARD_DIR'), Text::_('COM_PZS_SITE_ANY'), $lizardOpts, $selLizards); ?>
                </div>

                <div>
                    <label class="form-label small text-body-secondary mb-1"><?php echo Text::_('COM_PZS_SITE_PROFILE'); ?></label>
                    <?php echo $renderMultiSelect('profile', 'profile[]', Text::_('COM_PZS_SITE_PROFILE'), Text::_('COM_PZS_SITE_ANY_M'), $profileOpts, $selProfiles); ?>
                </div>

                <div>
                    <label class="form-label small text-body-secondary mb-1"><?php echo Text::_('COM_PZS_SITE_BORDER'); ?></label>
                    <?php echo $renderMultiSelect('border', 'border[]', Text::_('COM_PZS_SITE_BORDER'), Text::_('COM_PZS_SITE_ANY_N'), $borderOpts, $selBorders); ?>
                </div>

                <div>
                    <label class="form-label small text-body-secondary mb-1"><?php echo Text::_('COM_PZS_SITE_BASIN'); ?></label>
                    <?php echo $renderMultiSelect('basin', 'basin[]', Text::_('COM_PZS_SITE_BASIN'), Text::_('COM_PZS_SITE_ALL_BASINS'), $basinOptions, $selBasins); ?>
                </div>

                <div>
                    <label class="form-label small text-body-secondary mb-1"><?php echo Text::_('COM_PZS_SITE_MUSEUM'); ?></label>
                    <?php echo $renderMultiSelect('museum', 'museum[]', Text::_('COM_PZS_SITE_MUSEUM'), Text::_('COM_PZS_SITE_ALL_MUSEUMS'), $museumOptions, $selMuseums); ?>
                </div>

                <div>
                    <label class="form-label small text-body-secondary mb-1"><?php echo Text::_('COM_PZS_SITE_STORAGE_TYPE'); ?></label>
                    <?php echo $renderMultiSelect('storage', 'storage[]', Text::_('COM_PZS_SITE_STORAGE_TYPE'), Text::_('COM_PZS_SITE_STORAGE_ALL'), $storageOpts, $selStorages); ?>
                </div>

                <div>
                    <label class="form-label small text-body-secondary mb-1"><?php echo Text::_('COM_PZS_SITE_CHRONO_YEARS'); ?></label>
                    <div class="input-group input-group-sm">
                        <input type="number" name="from" class="form-control" data-group-label="<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_DATING'), ENT_QUOTES, 'UTF-8'); ?>" placeholder="-700" value="<?php echo htmlspecialchars($selFrom, ENT_QUOTES, 'UTF-8'); ?>">
                        <input type="number" name="to" class="form-control" data-group-label="<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_DATING'), ENT_QUOTES, 'UTF-8'); ?>" placeholder="1200" value="<?php echo htmlspecialchars($selTo, ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                </div>

                <div class="d-flex flex-column gap-1">
                    <div class="form-check form-check-sm<?php echo $chestDis ? ' is-disabled' : ''; ?>" data-facet-key="chest_face" data-facet-val="1">
                        <input class="form-check-input" type="checkbox" name="chest_face" value="1" id="mapChest" <?php echo $selChest === 1 ? 'checked' : ''; ?><?php echo $chestDis ? ' disabled' : ''; ?>>
                        <label class="form-check-label small" for="mapChest">
                            <?php echo Text::_('COM_PZS_SITE_CHEST_FACE'); ?>
                            <?php if ($showCounts) : ?>
                                <span class="pzs-ms__opt-count ms-1" data-pzs-opt-count><?php echo $chestCnt; ?></span>
                            <?php endif; ?>
                        </label>
                    </div>
                    <div class="form-check form-check-sm<?php echo $wingsDis ? ' is-disabled' : ''; ?>" data-facet-key="wings" data-facet-val="1">
                        <input class="form-check-input" type="checkbox" name="wings" value="1" id="mapWings" <?php echo $selWings === 1 ? 'checked' : ''; ?><?php echo $wingsDis ? ' disabled' : ''; ?>>
                        <label class="form-check-label small" for="mapWings">
                            <?php echo Text::_('COM_PZS_SITE_WINGS'); ?>
                            <?php if ($showCounts) : ?>
                                <span class="pzs-ms__opt-count ms-1" data-pzs-opt-count><?php echo $wingsCnt; ?></span>
                            <?php endif; ?>
                        </label>
                    </div>
                </div>

                <div class="d-flex align-items-stretch gap-2 mt-auto pt-1">
                    <button type="submit" class="btn pzs-btn-gold pzs-btn-sm flex-grow-1"><?php echo Text::_('COM_PZS_SITE_FILTER_BTN'); ?></button>
                    <button type="button" class="btn pzs-btn-ghost pzs-btn-sm pzs-btn-icon" data-pzs-map-reset title="<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_RESET'), ENT_QUOTES, 'UTF-8'); ?>" aria-label="<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_RESET'), ENT_QUOTES, 'UTF-8'); ?>">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <path d="M18 6 6 18M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </form>
        </div>

        <div class="col-12 col-lg-9 d-flex">
            <div class="position-relative pzs-map-shell w-100" data-pzs-map-shell>
                <div
                    id="pzsGisMap"
                    class="pzs-gis-map"
                    data-api-url="<?php echo htmlspecialchars($apiUrl, ENT_QUOTES, 'UTF-8'); ?>"
                    data-center-lat="<?php echo (float) $this->params->get('map_center_lat', 59.65); ?>"
                    data-center-lng="<?php echo (float) $this->params->get('map_center_lng', 56.50); ?>"
                    data-zoom="<?php echo (int) $this->params->get('map_zoom', 6); ?>"
                ></div>

                <aside class="pzs-map-drawer d-none" data-pzs-map-drawer>
                    <div class="d-flex justify-content-between align-items-start gap-2 pb-2 mb-2 border-bottom">
                        <div>
                            <h2 class="h6 mb-0" data-pzs-drawer-title></h2>
                            <div class="small text-body-secondary" data-pzs-drawer-meta></div>
                        </div>
                        <button type="button" class="btn-close" data-pzs-drawer-close aria-label="<?php echo Text::_('JCLOSE'); ?>"></button>
                    </div>
                    <div class="d-flex flex-column gap-2" data-pzs-drawer-list></div>
                </aside>
            </div>
        </div>
    </div>

    <script type="application/json" id="pzsInitialGeoJson"><?php echo json_encode($this->geoJson, JSON_UNESCAPED_UNICODE); ?></script>
</div>
