<?php

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Pzs\Component\Pzs\Site\Helper\DictionaryHelper;

$pub         = $this->item;
$root        = rtrim(Uri::root(), '/') . '/';
$cover       = !empty($pub->cover_image) ? $root . ltrim((string) strtok((string) $pub->cover_image, '#'), '/') : '';
$pdfUrl      = !empty($pub->pdf_file) ? $root . ltrim((string) $pub->pdf_file, '/') : '';
$showCompare = (int) $this->params->get('catalog_show_compare', 1) === 1;
$compareUrl  = Route::_('index.php?option=com_pzs&view=compare');

$colsSm      = max(1, min(3, (int) $this->params->get('catalog_cols_sm', 2)));
$colsLg      = max(2, min(4, (int) $this->params->get('catalog_cols_lg', 3)));
$colsXl      = max(3, min(6, (int) $this->params->get('catalog_cols_xl', 4)));
$colsXxl     = max(3, min(6, (int) $this->params->get('catalog_cols_xxl', 5)));
$mediaHeight = max(160, min(360, (int) $this->params->get('card_media_height', 240)));
$gridClass   = "row g-4 row-cols-1 row-cols-sm-{$colsSm} row-cols-lg-{$colsLg} row-cols-xl-{$colsXl} row-cols-xxl-{$colsXxl}";

$typeLabels = [
    'monograph' => Text::_('COM_PZS_SITE_PUB_MONOGRAPH'),
    'catalog'   => Text::_('COM_PZS_SITE_PUB_CATALOG'),
    'article'   => Text::_('COM_PZS_SITE_PUB_ARTICLE'),
    'report'    => Text::_('COM_PZS_SITE_PUB_REPORT'),
];
$typeLbl = $typeLabels[$pub->pub_type ?? 'monograph'] ?? $typeLabels['monograph'];
$gost    = trim((string) ($pub->citation_gost ?: trim($pub->authors . ' ' . $pub->title . ($pub->year ? '. ' . $pub->year . '.' : ''))));
?>
<article class="pzs-publication-page" style="--pzs-card-media-h: <?php echo $mediaHeight; ?>px;" data-pzs-compare-url="<?php echo htmlspecialchars($compareUrl, ENT_QUOTES, 'UTF-8'); ?>" data-pzs-compare-label="<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_COMPARE_BTN'), ENT_QUOTES, 'UTF-8'); ?>" data-pzs-compare-clear-label="<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_COMPARE_CLEAR'), ENT_QUOTES, 'UTF-8'); ?>">
    <div class="mb-3">
        <a class="small text-decoration-none" href="<?php echo Route::_('index.php?option=com_pzs&view=publications'); ?>">&larr; <?php echo Text::_('COM_PZS_SITE_BACK_PUBS'); ?></a>
    </div>

    <div class="pzs-panel p-4 p-lg-5 mb-5">
        <div class="row g-4 g-lg-5 align-items-start">
            <div class="col-12 col-md-4 col-lg-3">
                <?php if ($cover) : ?>
                    <a href="<?php echo htmlspecialchars($cover, ENT_QUOTES, 'UTF-8'); ?>" data-fancybox="pzs-pub-cover" class="d-block rounded overflow-hidden border mb-3">
                        <img src="<?php echo htmlspecialchars($cover, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($pub->title, ENT_QUOTES, 'UTF-8'); ?>" class="w-100 d-block">
                    </a>
                <?php else : ?>
                    <div class="pzs-book-spine pzs-book-spine--lg mb-3">
                        <span class="pzs-eyebrow" style="color: var(--pzs-gold-light);"><?php echo htmlspecialchars($typeLbl, ENT_QUOTES, 'UTF-8'); ?></span>
                        <span class="pzs-display fs-1 text-light my-2"><?php echo $pub->year ? (int) $pub->year : 'ПЗС'; ?></span>
                        <span class="small text-body-secondary text-center"><?php echo htmlspecialchars($pub->authors, ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>
                <?php endif; ?>

                <div class="d-grid gap-2">
                    <?php if ($pdfUrl) : ?>
                        <a class="btn pzs-btn-gold pzs-btn-sm" href="<?php echo htmlspecialchars($pdfUrl, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener">
                            <?php echo Text::_('COM_PZS_SITE_PUB_OPEN_PDF'); ?> &nearr;
                        </a>
                        <a class="btn pzs-btn-ghost pzs-btn-sm" href="<?php echo htmlspecialchars($pdfUrl, ENT_QUOTES, 'UTF-8'); ?>" download>
                            <?php echo Text::_('COM_PZS_SITE_PUB_DOWNLOAD_PDF'); ?> &darr;
                        </a>
                    <?php endif; ?>
                    <?php if ($pub->doi_url) : ?>
                        <a class="btn pzs-btn-ghost pzs-btn-sm" href="<?php echo htmlspecialchars($pub->doi_url, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener">
                            <?php echo Text::_('COM_PZS_SITE_SOURCE'); ?> &nearr;
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-12 col-md-8 col-lg-9">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <span class="badge bg-dark border text-warning-emphasis fw-normal"><?php echo htmlspecialchars($typeLbl, ENT_QUOTES, 'UTF-8'); ?></span>
                    <?php if ($pub->year) : ?>
                        <span class="badge bg-dark border pzs-mono"><?php echo (int) $pub->year; ?></span>
                    <?php endif; ?>
                    <?php if ($pdfUrl) : ?>
                        <span class="badge bg-dark border pzs-mono text-success-emphasis">PDF</span>
                    <?php endif; ?>
                </div>

                <h1 class="pzs-display display-5 mb-2"><?php echo htmlspecialchars($pub->title, ENT_QUOTES, 'UTF-8'); ?></h1>
                <?php if ($pub->authors) : ?>
                    <p class="lead mb-3"><?php echo htmlspecialchars($pub->authors, ENT_QUOTES, 'UTF-8'); ?></p>
                <?php endif; ?>

                <dl class="row small g-2 mb-4">
                    <?php if ($pub->publisher) : ?>
                        <dt class="col-sm-3 text-body-secondary"><?php echo Text::_('COM_PZS_SITE_PUB_PUBLISHER'); ?></dt>
                        <dd class="col-sm-9 mb-0"><?php echo htmlspecialchars($pub->publisher, ENT_QUOTES, 'UTF-8'); ?></dd>
                    <?php endif; ?>
                    <?php if (!empty($pub->isbn)) : ?>
                        <dt class="col-sm-3 text-body-secondary">ISBN / DOI</dt>
                        <dd class="col-sm-9 mb-0 pzs-mono"><?php echo htmlspecialchars($pub->isbn, ENT_QUOTES, 'UTF-8'); ?></dd>
                    <?php endif; ?>
                </dl>

                <?php if (!empty($pub->annotation)) : ?>
                    <div class="pzs-prose mb-4"><?php echo $pub->annotation; ?></div>
                <?php endif; ?>

                <?php if ($gost !== '') : ?>
                    <div class="p-3 rounded border d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2" style="background: rgba(7, 13, 14, 0.55);">
                        <div class="small text-body-secondary">
                            <strong class="text-light d-block"><?php echo Text::_('COM_PZS_SITE_CITE_TITLE'); ?></strong>
                            <span id="pzsPubGost"><?php echo htmlspecialchars($gost, ENT_QUOTES, 'UTF-8'); ?></span>
                        </div>
                        <button type="button" class="btn pzs-btn-ghost pzs-btn-sm flex-shrink-0" onclick="navigator.clipboard?.writeText(document.getElementById('pzsPubGost').textContent); this.textContent='<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_COPIED'), ENT_QUOTES, 'UTF-8'); ?>';">
                            <?php echo Text::_('COM_PZS_SITE_COPY'); ?>
                        </button>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php if (!empty($pub->exhibits)) : ?>
        <section>
            <div class="mb-4">
                <p class="pzs-eyebrow mb-1"><?php echo Text::_('COM_PZS_SITE_CATALOG_EYEBROW'); ?></p>
                <h2 class="h3 pzs-display mb-0"><?php echo Text::_('COM_PZS_SITE_PUB_EXHIBITS_TITLE'); ?> (<?php echo count($pub->exhibits); ?>)</h2>
            </div>

            <div class="<?php echo $gridClass; ?>">
                <?php foreach ($pub->exhibits as $ex) :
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
                                    <?php if (!empty($ex->pages_ref)) : ?>
                                        <span class="badge bg-dark border pzs-mono text-warning-emphasis fw-normal"><?php echo htmlspecialchars($ex->pages_ref, ENT_QUOTES, 'UTF-8'); ?></span>
                                    <?php endif; ?>
                                </div>
                                <h3 class="h5 pzs-display mb-2">
                                    <a class="text-decoration-none link-light stretched-link" href="<?php echo htmlspecialchars($exUrl, ENT_QUOTES, 'UTF-8'); ?>">
                                        <?php echo htmlspecialchars($ex->title, ENT_QUOTES, 'UTF-8'); ?>
                                    </a>
                                </h3>
                                <div class="small text-body-secondary mt-auto pt-2 border-top d-flex justify-content-between gap-1">
                                    <span><?php echo htmlspecialchars($ex->dating_label ?: '—', ENT_QUOTES, 'UTF-8'); ?></span>
                                    <span><?php echo htmlspecialchars($ex->site_title ?: ($ex->museum_short ?: ''), ENT_QUOTES, 'UTF-8'); ?></span>
                                </div>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</article>
