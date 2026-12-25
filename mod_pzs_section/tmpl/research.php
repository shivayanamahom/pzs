<?php

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Joomla\Component\Content\Site\Helper\RouteHelper as ContentRouteHelper;

$app = Factory::getApplication();
$app->getLanguage()->load('com_pzs', JPATH_SITE . '/components/com_pzs');

$wa = $app->getDocument()->getWebAssetManager();
$wa->getRegistry()->addExtensionRegistryFile('com_pzs');
$wa->useStyle('com_pzs.site');

$root         = rtrim(Uri::root(), '/') . '/';
$data         = $sectionData ?? [];
$articles     = (array) ($data['articles'] ?? []);
$publications = (array) ($data['publications'] ?? []);

$stepNum = trim((string) $params->get('step_num', '05 / 05')) ?: '05 / 05';
$eyebrow = trim((string) $params->get('eyebrow_override', '')) ?: Text::_('MOD_PZS_SECTION_RESEARCH_EYEBROW');
$heading = trim((string) $params->get('heading_override', '')) ?: Text::_('MOD_PZS_SECTION_RESEARCH_HEADING');

$langTag     = $app->getLanguage()->getTag();
$articlesCat = str_starts_with(strtolower($langTag), 'en') ? 22 : 18;
$articlesUrl = Route::_(ContentRouteHelper::getCategoryRoute($articlesCat, $langTag));
$pubsUrl     = Route::_('index.php?option=com_pzs&view=publications');
$e           = static fn ($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$typeLabels = [
    'monograph' => Text::_('COM_PZS_SITE_PUB_MONOGRAPH'),
    'catalog'   => Text::_('COM_PZS_SITE_PUB_CATALOG'),
    'article'   => Text::_('COM_PZS_SITE_PUB_ARTICLE'),
    'report'    => Text::_('COM_PZS_SITE_PUB_REPORT'),
];
?>
<div id="pzs-home-research" class="pzs-sec pzs-sec--research position-relative overflow-hidden">
    <div class="pzs-rail pzs-rail--left d-none d-xxl-flex align-items-center gap-3" aria-hidden="true">
        <span class="pzs-rail__bar"></span>
        <span class="pzs-mono"><?php echo $e($stepNum); ?> &bull; <?php echo $e(Text::_('MOD_PZS_SECTION_RESEARCH_STEP')); ?></span>
    </div>

    <div class="container-fluid px-4 px-md-5 position-relative pzs-sec__inner">
        <!-- Шапка секции -->
        <div class="d-flex flex-column flex-xl-row align-items-xl-end justify-content-between gap-3 mb-4 pb-1" data-pzs-reveal>
            <div style="max-width: 48rem;">
                <p class="pzs-eyebrow mb-2"><?php echo $e($eyebrow); ?></p>
                <h2 class="pzs-display display-5 text-uppercase mb-0"><?php echo $e($heading); ?></h2>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn pzs-btn-gold d-inline-flex align-items-center gap-2" href="<?php echo $e($articlesUrl); ?>">
                    <span><?php echo $e(Text::_('MOD_PZS_SECTION_ALL_ARTICLES_BTN')); ?></span>
                    <span class="pzs-btn-arrow" aria-hidden="true">&rarr;</span>
                </a>
                <a class="btn pzs-btn-ghost d-inline-flex align-items-center gap-2" href="<?php echo $e($pubsUrl); ?>">
                    <span><?php echo $e(Text::_('MOD_PZS_SECTION_ALL_PUBS_BTN')); ?></span>
                    <span class="pzs-btn-arrow" aria-hidden="true">&rarr;</span>
                </a>
            </div>
        </div>

        <!-- 3 последние научные статьи -->
        <?php if (!empty($articles)) : ?>
            <div class="row g-4 row-cols-1 row-cols-md-2 row-cols-xl-3 mb-5">
                <?php foreach ($articles as $idx => $art) :
                    $imgs   = json_decode((string) ($art->images ?? '{}'), true) ?: [];
                    $imgRaw = (string) ($imgs['image_intro'] ?? ($imgs['image_fulltext'] ?? ''));
                    $imgUrl = $imgRaw !== '' ? $root . ltrim((string) strtok($imgRaw, '#'), '/') : '';
                    $artUrl = Route::_(ContentRouteHelper::getArticleRoute((int) $art->id . ':' . $art->alias, (int) $art->catid, $art->language));
                    $date   = HTMLHelper::_('date', $art->publish_up ?: $art->created, Text::_('DATE_FORMAT_LC3'));
                    $excerpt = trim(strip_tags((string) $art->introtext));
                    if (mb_strlen($excerpt) > 165) {
                        $excerpt = mb_substr($excerpt, 0, 162) . '…';
                    }
                    ?>
                    <div class="col" data-pzs-reveal style="--pzs-stagger: <?php echo $idx + 1; ?>;">
                        <article class="pzs-surface pzs-blog-card h-100 d-flex flex-column position-relative">
                            <a href="<?php echo $e($artUrl); ?>" class="pzs-blog-card__media text-decoration-none">
                                <?php if ($imgUrl !== '') : ?>
                                    <img src="<?php echo $e($imgUrl); ?>" alt="<?php echo $e($art->title); ?>" loading="lazy" decoding="async">
                                <?php else : ?>
                                    <div class="pzs-blog-card__placeholder">
                                        <span><?php echo $e($art->category_title ?: ''); ?></span>
                                    </div>
                                <?php endif; ?>
                            </a>
                            <div class="p-4 d-flex flex-column flex-grow-1">
                                <div class="d-flex align-items-center justify-content-between gap-2 mb-2 small">
                                    <span style="color: var(--pzs-gold-light);"><?php echo $e($art->category_title); ?></span>
                                    <time class="pzs-mono text-body-secondary" style="font-size: 0.72rem;"><?php echo $e($date); ?></time>
                                </div>
                                <h3 class="h5 pzs-display mb-2">
                                    <a class="text-decoration-none link-light stretched-link" href="<?php echo $e($artUrl); ?>">
                                        <?php echo $e($art->title); ?>
                                    </a>
                                </h3>
                                <?php if ($excerpt !== '') : ?>
                                    <p class="small text-body-secondary mb-3"><?php echo $e($excerpt); ?></p>
                                <?php endif; ?>
                                <div class="mt-auto pt-3 border-top d-flex align-items-center justify-content-between small">
                                    <span class="pzs-mono text-body-secondary" style="font-size: 0.72rem;">PZS</span>
                                    <span style="color: var(--pzs-gold-light);"><?php echo $e(Text::_('MOD_PZS_SECTION_READ_ARTICLE')); ?> &rarr;</span>
                                </div>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Полка ключевых монографий из Библиографии -->
        <?php if (!empty($publications)) : ?>
            <div data-pzs-reveal style="--pzs-stagger: 2;">
                <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                    <span class="pzs-eyebrow"><?php echo $e(Text::_('MOD_PZS_SECTION_PUBS_SUB')); ?></span>
                    <a class="small pzs-mono text-decoration-none" style="color: var(--pzs-gold-light);" href="<?php echo $e($pubsUrl); ?>">
                        <?php echo $e(Text::_('MOD_PZS_SECTION_ALL_PUBS_BTN')); ?> &rarr;
                    </a>
                </div>
                <div class="row g-3 row-cols-1 row-cols-lg-3">
                    <?php foreach ($publications as $pub) :
                        $pUrl    = Route::_('index.php?option=com_pzs&view=publication&id=' . (int) $pub->id . ':' . $pub->alias);
                        $typeLbl = $typeLabels[$pub->pub_type ?? 'monograph'] ?? $typeLabels['monograph'];
                        ?>
                        <div class="col">
                            <article class="pzs-panel p-3 h-100 position-relative d-flex gap-3 align-items-start pzs-culture-card">
                                <div class="pzs-book-spine flex-shrink-0" style="width: 58px; height: 78px;">
                                    <span class="pzs-mono small" style="color: var(--pzs-gold-light); font-size: 0.76rem;"><?php echo $pub->year ? (int) $pub->year : 'ПЗС'; ?></span>
                                </div>
                                <div class="min-w-0 flex-grow-1">
                                    <div class="d-flex align-items-center gap-2 mb-1 small">
                                        <span class="badge bg-dark border text-warning-emphasis fw-normal" style="font-size: 0.65rem;"><?php echo $e($typeLbl); ?></span>
                                        <?php if ((int) $pub->exhibits_count > 0) : ?>
                                            <span class="pzs-mono text-body-secondary" style="font-size: 0.68rem;">
                                                <?php echo (int) $pub->exhibits_count; ?> <?php echo $e(Text::_('MOD_PZS_SECTION_MAP_EXHIBITS')); ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="small text-body-secondary text-truncate mb-1"><?php echo $e($pub->authors); ?></div>
                                    <h3 class="h6 pzs-display mb-0">
                                        <a class="text-decoration-none link-light stretched-link" href="<?php echo $e($pUrl); ?>">
                                            <?php echo $e($pub->title); ?>
                                        </a>
                                    </h3>
                                </div>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
