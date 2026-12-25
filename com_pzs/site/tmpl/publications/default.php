<?php

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;

$root       = rtrim(Uri::root(), '/') . '/';
$st         = $this->state;
$opts       = $this->filterOptions;
$facets     = $this->facets;
$showCounts     = (int) $this->params->get('filter_show_counts', 1) === 1;
$cascade        = (int) $this->params->get('filter_cascade', 1) === 1;
$paginationMode = (string) $this->params->get('publications_pagination_mode', 'loadmore');
$totalCount     = (int) $this->total;
$shownCount     = min($totalCount, (int) $this->state->get('list.start', 0) + \count($this->items));

$selSearch   = (string) $st->get('filter.search', '');
$selAuthors  = (array) $st->get('filter.authors', []);
$selTypes    = (array) $st->get('filter.pub_types', []);
$selCultures = (array) $st->get('filter.cultures', []);
$selFrom     = (string) $st->get('filter.year_from', '');
$selTo       = (string) $st->get('filter.year_to', '');
$selPdf      = (int) $st->get('filter.has_pdf', 0);

$baseUrl    = Route::_('index.php?option=com_pzs&view=publications', false);
$typeLabels = (array) ($opts['types'] ?? []);
$authors    = (array) ($opts['authors'] ?? []);
$cultures   = (array) ($opts['cultures'] ?? []);
$pdfCount   = (int) ($facets['pdf']['1'] ?? 0);

$activeChips = [];
if ($selSearch !== '') {
    $activeChips[] = ['group' => Text::_('JSEARCH_FILTER_SUBMIT'), 'label' => $selSearch, 'name' => 'q', 'value' => ''];
}
foreach ($selAuthors as $a) {
    $activeChips[] = ['group' => Text::_('COM_PZS_SITE_PUB_AUTHOR'), 'label' => $a, 'name' => 'author[]', 'value' => $a];
}
foreach ($selTypes as $t) {
    $activeChips[] = ['group' => Text::_('COM_PZS_SITE_PUB_TYPE'), 'label' => $typeLabels[$t] ?? $t, 'name' => 'type[]', 'value' => $t];
}
foreach ($selCultures as $cid) {
    if (isset($cultures[$cid])) {
        $activeChips[] = ['group' => Text::_('COM_PZS_SITE_CULTURE'), 'label' => $cultures[$cid], 'name' => 'culture[]', 'value' => (string) $cid];
    }
}
if ($selFrom !== '') {
    $activeChips[] = ['group' => Text::_('COM_PZS_SITE_PUB_YEAR_RANGE'), 'label' => '≥ ' . $selFrom, 'name' => 'from', 'value' => ''];
}
if ($selTo !== '') {
    $activeChips[] = ['group' => Text::_('COM_PZS_SITE_PUB_YEAR_RANGE'), 'label' => '≤ ' . $selTo, 'name' => 'to', 'value' => ''];
}
if ($selPdf === 1) {
    $activeChips[] = ['group' => '', 'label' => Text::_('COM_PZS_SITE_PUB_ONLY_PDF'), 'name' => 'pdf', 'value' => ''];
}

$selectedLabel   = Text::_('COM_PZS_SITE_ACTIVE_FILTERS');
$searchOptHolder = Text::_('JSEARCH_FILTER_SUBMIT') . '…';

$renderMultiSelect = static function (string $facetKey, string $name, string $placeholder, array $options, array $selected) use ($selectedLabel, $searchOptHolder, $facets, $showCounts, $cascade): string {
    $selectedStr = array_map('strval', $selected);
    $count       = \count($selectedStr);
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
    if (\count($options) > 5) {
        $html .= '<input type="search" class="form-control form-control-sm pzs-ms__search mb-2" data-pzs-ms-search placeholder="' . $e($searchOptHolder) . '">';
    }
    $html .= '<div class="pzs-ms__list">';
    foreach ($options as $val => $label) {
        $valStr     = (string) $val;
        $isChecked  = \in_array($valStr, $selectedStr, true);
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
?>
<div class="pzs-publications" data-pzs-ajax-filter data-pzs-pagination-mode="<?php echo htmlspecialchars($paginationMode, ENT_QUOTES, 'UTF-8'); ?>">
    <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
        <div style="max-width: 54rem;">
            <p class="pzs-eyebrow mb-2"><?php echo Text::_('COM_PZS_SITE_PUBS_EYEBROW'); ?></p>
            <h1 class="pzs-display display-5 mb-0"><?php echo Text::_('COM_PZS_SITE_PUBS_TITLE'); ?></h1>
            <p class="text-body-secondary mt-3 mb-0"><?php echo Text::_('COM_PZS_SITE_PUBS_INTRO'); ?></p>
        </div>
    </div>

    <!-- Единая панель каскадной AJAX-фильтрации (как в каталоге и на карте) -->
    <form method="get" action="<?php echo htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8'); ?>" class="pzs-panel pzs-filter-panel p-3 p-lg-4 mb-4" data-pzs-catalog-form data-pzs-cascade="<?php echo $cascade ? '1' : '0'; ?>" data-pzs-show-counts="<?php echo $showCounts ? '1' : '0'; ?>">
        <div class="row g-3 align-items-end">
            <div class="col-12 col-md-6 col-xl-3">
                <label class="form-label small text-body-secondary"><?php echo Text::_('COM_PZS_SITE_SEARCH_LABEL'); ?></label>
                <input type="search" name="q" class="form-control form-control-sm pzs-filter-input" value="<?php echo htmlspecialchars($selSearch, ENT_QUOTES, 'UTF-8'); ?>" placeholder="<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_PUB_SEARCH'), ENT_QUOTES, 'UTF-8'); ?>">
            </div>
            <div class="col-12 col-md-6 col-xl-2">
                <label class="form-label small text-body-secondary"><?php echo Text::_('COM_PZS_SITE_PUB_AUTHOR'); ?></label>
                <?php echo $renderMultiSelect('author', 'author[]', Text::_('COM_PZS_SITE_PUB_ALL_AUTHORS'), $authors, $selAuthors); ?>
            </div>
            <div class="col-12 col-md-6 col-xl-2">
                <label class="form-label small text-body-secondary"><?php echo Text::_('COM_PZS_SITE_PUB_TYPE'); ?></label>
                <?php echo $renderMultiSelect('type', 'type[]', Text::_('COM_PZS_SITE_PUB_ALL_TYPES'), $typeLabels, $selTypes); ?>
            </div>
            <div class="col-12 col-md-6 col-xl-2">
                <label class="form-label small text-body-secondary"><?php echo Text::_('COM_PZS_SITE_CULTURE'); ?></label>
                <?php echo $renderMultiSelect('culture', 'culture[]', Text::_('COM_PZS_SITE_ALL_CULTURES'), $cultures, $selCultures); ?>
            </div>
            <div class="col-12 col-xl-3 d-flex align-items-stretch gap-2">
                <button type="submit" class="btn pzs-btn-gold pzs-btn-sm flex-grow-1"><?php echo Text::_('COM_PZS_SITE_APPLY'); ?></button>
                <a class="btn pzs-btn-ghost pzs-btn-sm" data-pzs-filter-reset href="<?php echo htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8'); ?>"><?php echo Text::_('COM_PZS_SITE_RESET'); ?></a>
            </div>
        </div>

        <div class="row g-3 align-items-end pt-3 mt-3 border-top border-secondary-subtle">
            <div class="col-12 col-sm-6 col-md-4 col-xl-3">
                <label class="form-label small text-body-secondary"><?php echo Text::_('COM_PZS_SITE_PUB_YEAR_RANGE'); ?></label>
                <div class="input-group input-group-sm">
                    <input type="number" name="from" min="1800" max="2030" class="form-control pzs-filter-input" value="<?php echo htmlspecialchars($selFrom, ENT_QUOTES, 'UTF-8'); ?>" placeholder="<?php echo (int) ($opts['year_min'] ?? 1906); ?>">
                    <input type="number" name="to" min="1800" max="2030" class="form-control pzs-filter-input" value="<?php echo htmlspecialchars($selTo, ENT_QUOTES, 'UTF-8'); ?>" placeholder="<?php echo (int) ($opts['year_max'] ?? 2026); ?>">
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-4 col-xl-3 d-flex align-items-center" style="min-height: 38px;">
                <label class="form-check form-check-inline mb-0 small d-inline-flex align-items-center gap-2" data-facet-key="pdf" data-facet-val="1">
                    <input class="form-check-input mt-0" type="checkbox" name="pdf" value="1" <?php echo $selPdf === 1 ? 'checked' : ''; ?><?php echo ($cascade && $pdfCount === 0 && $selPdf !== 1) ? ' disabled' : ''; ?>>
                    <span class="form-check-label"><?php echo Text::_('COM_PZS_SITE_PUB_ONLY_PDF'); ?></span>
                    <?php if ($showCounts) : ?>
                        <span class="pzs-ms__opt-count" data-pzs-opt-count><?php echo $pdfCount; ?></span>
                    <?php endif; ?>
                </label>
            </div>
        </div>
    </form>

    <div class="pzs-catalog-results" data-pzs-catalog-results data-pzs-facets="<?php echo htmlspecialchars(json_encode($facets, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8'); ?>">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="pzs-mono small text-body-secondary">
                    <?php echo Text::_('COM_PZS_SITE_FOUND_COUNT'); ?>:
                    <strong class="text-light"><?php echo $totalCount; ?></strong>
                </span>
                <?php foreach ($activeChips as $chip) : ?>
                    <button type="button" class="pzs-active-chip" data-pzs-remove-filter data-filter-name="<?php echo htmlspecialchars($chip['name'], ENT_QUOTES, 'UTF-8'); ?>" data-filter-value="<?php echo htmlspecialchars($chip['value'], ENT_QUOTES, 'UTF-8'); ?>">
                        <?php if ($chip['group'] !== '') : ?>
                            <span class="pzs-active-chip__group"><?php echo htmlspecialchars($chip['group'], ENT_QUOTES, 'UTF-8'); ?>:</span>
                        <?php endif; ?>
                        <span><?php echo htmlspecialchars($chip['label'], ENT_QUOTES, 'UTF-8'); ?></span>
                        <span class="pzs-active-chip__x" aria-hidden="true">&times;</span>
                    </button>
                <?php endforeach; ?>
                <?php if (\count($activeChips) > 1) : ?>
                    <button type="button" class="btn btn-link btn-sm p-0 ms-1 text-decoration-none pzs-mono small" style="color: var(--pzs-gold-light);" data-pzs-filter-reset>
                        <?php echo Text::_('COM_PZS_SITE_RESET_ALL'); ?>
                    </button>
                <?php endif; ?>
            </div>
        </div>

        <?php if (empty($this->items)) : ?>
            <div class="pzs-panel p-5 text-center text-body-secondary">
                <?php echo Text::_('COM_PZS_SITE_NO_RESULTS'); ?>
            </div>
        <?php else : ?>
            <div class="d-flex flex-column gap-3" data-pzs-catalog-grid>
                <?php foreach ($this->items as $pub) :
                    $pubUrl  = Route::_('index.php?option=com_pzs&view=publication&id=' . (int) $pub->id . ':' . $pub->alias);
                    $cover   = !empty($pub->cover_image) ? $root . ltrim((string) strtok((string) $pub->cover_image, '#'), '/') : '';
                    $pdfUrl  = !empty($pub->pdf_file) ? $root . ltrim((string) $pub->pdf_file, '/') : '';
                    $typeLbl = $typeLabels[$pub->pub_type ?? 'monograph'] ?? ($typeLabels['monograph'] ?? '');
                    $gost    = trim((string) ($pub->citation_gost ?: trim($pub->authors . ' ' . $pub->title . ($pub->year ? '. ' . $pub->year . '.' : ''))));
                    ?>
                    <article class="pzs-panel pzs-culture-card p-3 p-lg-4 position-relative">
                        <div class="d-flex flex-column flex-md-row gap-3 gap-lg-4 align-items-md-start">
                            <a href="<?php echo htmlspecialchars($pubUrl, ENT_QUOTES, 'UTF-8'); ?>" class="pzs-book-thumb text-decoration-none flex-shrink-0">
                                <?php if ($cover) : ?>
                                    <img src="<?php echo htmlspecialchars($cover, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($pub->title, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
                                <?php else : ?>
                                    <div class="pzs-book-spine">
                                        <span class="pzs-mono small" style="color: var(--pzs-gold-light);"><?php echo $pub->year ? (int) $pub->year : 'ПЗС'; ?></span>
                                        <span class="small text-body-secondary text-uppercase" style="font-size: 0.56rem; letter-spacing: 0.14em;"><?php echo htmlspecialchars($typeLbl, ENT_QUOTES, 'UTF-8'); ?></span>
                                    </div>
                                <?php endif; ?>
                            </a>

                            <div class="flex-grow-1 min-w-0">
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-1 small text-body-secondary">
                                    <span class="badge bg-dark border text-warning-emphasis fw-normal"><?php echo htmlspecialchars($typeLbl, ENT_QUOTES, 'UTF-8'); ?></span>
                                    <?php if ($pub->authors) : ?>
                                        <strong class="text-light"><?php echo htmlspecialchars($pub->authors, ENT_QUOTES, 'UTF-8'); ?></strong>
                                    <?php endif; ?>
                                    <?php if ($pub->year) : ?>
                                        <span class="pzs-mono">&bull; <?php echo (int) $pub->year; ?></span>
                                    <?php endif; ?>
                                    <?php if ($pub->publisher) : ?>
                                        <span>&bull; <?php echo htmlspecialchars($pub->publisher, ENT_QUOTES, 'UTF-8'); ?></span>
                                    <?php endif; ?>
                                </div>

                                <h2 class="h4 pzs-display mb-2">
                                    <a class="text-decoration-none link-light" href="<?php echo htmlspecialchars($pubUrl, ENT_QUOTES, 'UTF-8'); ?>">
                                        <?php echo htmlspecialchars($pub->title, ENT_QUOTES, 'UTF-8'); ?>
                                    </a>
                                </h2>

                                <?php if (!empty($pub->annotation)) : ?>
                                    <p class="small text-body-secondary mb-2"><?php echo htmlspecialchars(mb_substr(trim(strip_tags((string) $pub->annotation)), 0, 220), ENT_QUOTES, 'UTF-8'); ?></p>
                                <?php endif; ?>

                                <?php if ($gost !== '') : ?>
                                    <div class="small text-body-secondary opacity-75 pzs-mono mb-3" style="font-size: 0.74rem;"><?php echo htmlspecialchars($gost, ENT_QUOTES, 'UTF-8'); ?></div>
                                <?php endif; ?>

                                <div class="d-flex flex-wrap align-items-center gap-2">
                                    <a class="btn pzs-btn-gold pzs-btn-sm" href="<?php echo htmlspecialchars($pubUrl, ENT_QUOTES, 'UTF-8'); ?>">
                                        <?php echo Text::_('COM_PZS_SITE_PUB_DETAILS'); ?>
                                        <?php if ((int) $pub->exhibits_count > 0) : ?>
                                            (<?php echo (int) $pub->exhibits_count; ?>)
                                        <?php endif; ?> &rarr;
                                    </a>
                                    <?php if ($pdfUrl) : ?>
                                        <a class="btn pzs-btn-ghost pzs-btn-sm" href="<?php echo htmlspecialchars($pdfUrl, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener">
                                            PDF &nearr;
                                        </a>
                                    <?php endif; ?>
                                    <?php if ($pub->doi_url) : ?>
                                        <a class="btn pzs-btn-ghost pzs-btn-sm" href="<?php echo htmlspecialchars($pub->doi_url, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener">
                                            <?php echo Text::_('COM_PZS_SITE_SOURCE'); ?> &nearr;
                                        </a>
                                    <?php endif; ?>
                                    <?php if ($gost !== '') : ?>
                                        <button type="button" class="btn pzs-btn-ghost pzs-btn-sm" onclick="navigator.clipboard?.writeText(this.dataset.gost); this.textContent='<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_COPIED'), ENT_QUOTES, 'UTF-8'); ?>';" data-gost="<?php echo htmlspecialchars($gost, ENT_QUOTES, 'UTF-8'); ?>">
                                            <?php echo Text::_('COM_PZS_SITE_CITE_GOST_BTN'); ?>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </article>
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
    </div>
</div>
