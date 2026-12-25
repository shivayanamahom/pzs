<?php

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;

$minYear = -800;
$maxYear = 1450;
$span    = max(1, $maxYear - $minYear);
?>
<div class="pzs-cultures">
    <p class="pzs-eyebrow mb-2"><?php echo Text::_('COM_PZS_SITE_CULTURES_EYEBROW'); ?></p>
    <h1 class="pzs-display display-5 mb-4"><?php echo Text::_('COM_PZS_SITE_CULTURES_TITLE'); ?></h1>

    <div class="row g-4">
        <?php foreach ($this->items as $c) :
            $cUrl    = Route::_('index.php?option=com_pzs&view=culture&id=' . (int) $c->id . ':' . $c->alias);
            $color   = $c->color_hex ?: '#c9a25d';
            $barLeft = max(0, min(100, (((int) $c->date_from - $minYear) / $span) * 100));
            $barW    = max(4, min(100 - $barLeft, ((((int) $c->date_to - (int) $c->date_from)) / $span) * 100));
            ?>
            <div class="col-12 col-lg-6">
                <article class="pzs-panel pzs-culture-card p-4 h-100 d-flex flex-column position-relative">
                    <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                        <span class="pzs-culture-dot pzs-mono small" style="color: <?php echo htmlspecialchars($color, ENT_QUOTES, 'UTF-8'); ?>">
                            <i style="background: <?php echo htmlspecialchars($color, ENT_QUOTES, 'UTF-8'); ?>; box-shadow: 0 0 8px <?php echo htmlspecialchars($color, ENT_QUOTES, 'UTF-8'); ?>;"></i>
                            <?php echo htmlspecialchars($c->dating_label, ENT_QUOTES, 'UTF-8'); ?>
                        </span>
                        <span class="badge bg-dark border pzs-mono"><?php echo Text::_('COM_PZS_SITE_EXHIBITS_COUNT'); ?>: <?php echo (int) $c->exhibits_count; ?></span>
                    </div>

                    <h2 class="h3 pzs-display mb-2">
                        <a class="text-decoration-none link-light stretched-link" href="<?php echo htmlspecialchars($cUrl, ENT_QUOTES, 'UTF-8'); ?>">
                            <?php echo htmlspecialchars($c->title, ENT_QUOTES, 'UTF-8'); ?>
                        </a>
                    </h2>

                    <div class="pzs-timeline-bar mb-3">
                        <span class="pzs-timeline-bar__fill" style="left: <?php echo number_format($barLeft, 2, '.', ''); ?>%; width: <?php echo number_format($barW, 2, '.', ''); ?>%; background: <?php echo htmlspecialchars($color, ENT_QUOTES, 'UTF-8'); ?>;"></span>
                    </div>

                    <?php if ($c->summary) : ?>
                        <p class="text-body-secondary mb-3"><?php echo htmlspecialchars($c->summary, ENT_QUOTES, 'UTF-8'); ?></p>
                    <?php endif; ?>

                    <div class="mt-auto pt-3 border-top d-flex flex-wrap gap-2 position-relative" style="z-index: 2;">
                        <a class="btn pzs-btn-gold pzs-btn-sm" href="<?php echo htmlspecialchars($cUrl, ENT_QUOTES, 'UTF-8'); ?>">
                            <?php echo Text::_('COM_PZS_SITE_CULTURE_MORE'); ?> &rarr;
                        </a>
                        <a class="btn pzs-btn-ghost pzs-btn-sm" href="<?php echo Route::_('index.php?option=com_pzs&view=exhibits&culture[]=' . (int) $c->id); ?>">
                            <?php echo Text::_('COM_PZS_SITE_CULTURE_EXHIBITS'); ?>
                        </a>
                        <a class="btn pzs-btn-ghost pzs-btn-sm" href="<?php echo Route::_('index.php?option=com_pzs&view=map&culture[]=' . (int) $c->id); ?>">
                            <?php echo Text::_('COM_PZS_SITE_CULTURE_MAP'); ?>
                        </a>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>
</div>
