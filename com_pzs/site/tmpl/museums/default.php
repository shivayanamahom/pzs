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
                            <?php if ($cnt > 0) : ?>
                                <a class="btn pzs-btn-ghost pzs-btn-sm" href="<?php echo $e($mapUrl); ?>" title="<?php echo $e(Text::_('COM_PZS_SITE_SHOW_ON_MAP')); ?>">
                                    <span class="ico-pin" aria-hidden="true"></span>
                                </a>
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
