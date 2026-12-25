<?php

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Pzs\Component\Pzs\Site\Helper\DictionaryHelper;

$root        = rtrim(Uri::root(), '/') . '/';
$data        = $this->iconography;
$counts      = $data['counts'] ?? [];
$landings    = $data['landings'] ?? [];
$motifLabels = DictionaryHelper::getMotifLabels();
$tierMap     = DictionaryHelper::getMotifTierMap();

$buildTierMotifs = static function (array $keys) use ($motifLabels, $counts): array {
    $scored = [];
    foreach ($keys as $k) {
        $cnt = (int) ($counts['motif'][$k] ?? 0);
        if ($cnt <= 0) {
            continue;
        }
        $scored[$k] = $cnt;
    }
    arsort($scored);

    $out = [];
    foreach (array_keys($scored) as $k) {
        $out[$k] = $motifLabels[$k] ?? ucfirst(str_replace('_', ' ', (string) $k));
    }

    return $out;
};

// Автоматически добавляем в Средний мир любые новые мотивы из БД, ещё не привязанные к ярусу или ритуальным формам
$knownKeys   = array_merge($tierMap['upper'] ?? [], $tierMap['middle'] ?? [], $tierMap['lower'] ?? [], $tierMap['ritual'] ?? []);
$extraMiddle = [];
foreach (array_keys((array) ($counts['motif'] ?? [])) as $dbKey) {
    $dbKey = (string) $dbKey;
    if ($dbKey !== '' && !in_array($dbKey, $knownKeys, true)) {
        $extraMiddle[] = $dbKey;
    }
}
$ritualMotifs = $buildTierMotifs($tierMap['ritual'] ?? []);

$tiers = [
    [
        'eyebrow' => Text::_('COM_PZS_SITE_ICONO_TIER_UPPER_SUB'),
        'title'   => Text::_('COM_PZS_SITE_ICONO_TIER_UPPER'),
        'desc'    => Text::_('COM_PZS_SITE_ICONO_TIER_UPPER_DESC'),
        'motifs'  => $buildTierMotifs($tierMap['upper'] ?? []),
    ],
    [
        'eyebrow' => Text::_('COM_PZS_SITE_ICONO_TIER_MIDDLE_SUB'),
        'title'   => Text::_('COM_PZS_SITE_ICONO_TIER_MIDDLE'),
        'desc'    => Text::_('COM_PZS_SITE_ICONO_TIER_MIDDLE_DESC'),
        'motifs'  => $buildTierMotifs(array_merge($tierMap['middle'] ?? [], $extraMiddle)),
    ],
    [
        'eyebrow' => Text::_('COM_PZS_SITE_ICONO_TIER_LOWER_SUB'),
        'title'   => Text::_('COM_PZS_SITE_ICONO_TIER_LOWER'),
        'desc'    => Text::_('COM_PZS_SITE_ICONO_TIER_LOWER_DESC'),
        'motifs'  => $buildTierMotifs($tierMap['lower'] ?? []),
    ],
];

$lizardLabels = [
    'left'       => Text::_('COM_PZS_SITE_LIZARD_LEFT'),
    'right'      => Text::_('COM_PZS_SITE_LIZARD_RIGHT'),
    'opposed'    => Text::_('COM_PZS_SITE_LIZARD_OPPOSED'),
    'double'     => Text::_('COM_PZS_SITE_LIZARD_DOUBLE'),
    'two_headed' => Text::_('COM_PZS_SITE_LIZARD_TWO_HEADED'),
];
foreach (array_keys((array) ($counts['lizard'] ?? [])) as $k) {
    if (!isset($lizardLabels[$k])) {
        $lizardLabels[$k] = ucfirst(str_replace('_', ' ', (string) $k));
    }
}
$borderLabels = [
    'rope'     => Text::_('COM_PZS_SITE_BORDER_ROPE'),
    'smooth'   => Text::_('COM_PZS_SITE_BORDER_SMOOTH'),
    'elk_arch' => Text::_('COM_PZS_SITE_BORDER_ELK_ARCH'),
];
foreach (array_keys((array) ($counts['border'] ?? [])) as $k) {
    if (!isset($borderLabels[$k])) {
        $borderLabels[$k] = ucfirst(str_replace('_', ' ', (string) $k));
    }
}
$profileLabels = [
    'front'     => Text::_('COM_PZS_SITE_PROFILE_FRONT'),
    'left'      => Text::_('COM_PZS_SITE_PROFILE_LEFT'),
    'right'     => Text::_('COM_PZS_SITE_PROFILE_RIGHT'),
    'symmetric' => Text::_('COM_PZS_SITE_PROFILE_SYMMETRIC'),
];
foreach (array_keys((array) ($counts['profile'] ?? [])) as $k) {
    if (!isset($profileLabels[$k])) {
        $profileLabels[$k] = ucfirst(str_replace('_', ' ', (string) $k));
    }
}
?>
<div class="pzs-iconography">
    <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
        <div style="max-width: 54rem;">
            <p class="pzs-eyebrow mb-2"><?php echo Text::_('COM_PZS_SITE_ICONO_EYEBROW'); ?></p>
            <h1 class="pzs-display display-5 mb-0"><?php echo Text::_('COM_PZS_SITE_ICONO_TITLE'); ?></h1>
            <p class="text-body-secondary mt-3 mb-0"><?php echo Text::_('COM_PZS_SITE_ICONO_INTRO'); ?></p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a class="btn pzs-btn-gold pzs-btn-sm" href="<?php echo Route::_('index.php?option=com_pzs&view=exhibits'); ?>">
                <?php echo Text::_('COM_PZS_SITE_CATALOG_TITLE'); ?> (<?php echo (int) ($data['total'] ?? 0); ?>)
            </a>
            <a class="btn pzs-btn-ghost pzs-btn-sm d-inline-flex align-items-center gap-2" href="<?php echo Route::_('index.php?option=com_pzs&view=map'); ?>">
                <span class="ico-pin" aria-hidden="true"></span>
                <span><?php echo Text::_('COM_PZS_SITE_SHOW_ON_MAP'); ?></span>
            </a>
        </div>
    </div>

    <?php if (!empty($landings)) : ?>
        <section class="mb-5">
            <div class="d-flex align-items-baseline justify-content-between mb-3">
                <h2 class="h4 pzs-display mb-0"><?php echo Text::_('COM_PZS_SITE_ICONO_COLLECTIONS'); ?></h2>
                <span class="pzs-mono small text-body-secondary"><?php echo count($landings); ?></span>
            </div>
            <div class="row g-4 row-cols-1 row-cols-md-2 row-cols-xl-3 row-cols-xxl-5">
                <?php foreach ($landings as $lp) :
                    $lpUrl    = Route::_($lp->target_url ?? ('index.php?option=com_pzs&view=landing&id=' . (int) $lp->id . ':' . $lp->alias));
                    $teaser   = !empty($lp->preview_image) ? DictionaryHelper::resolveTeaserPath((string) $lp->preview_image) : ['path' => '', 'isOriginal' => false];
                    $img      = $teaser['path'] !== '' ? $root . $teaser['path'] : '';
                    $isOrig   = $teaser['isOriginal'];
                    ?>
                    <div class="col">
                        <article class="card h-100 pzs-card">
                            <a href="<?php echo htmlspecialchars($lpUrl, ENT_QUOTES, 'UTF-8'); ?>" class="pzs-card__media<?php echo $isOrig ? ' pzs-card__media--orig' : ''; ?> text-decoration-none d-flex align-items-center justify-content-center p-3" style="height: 175px;">
                                <?php if ($img) : ?>
                                    <img src="<?php echo htmlspecialchars($img, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($lp->title, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" style="max-height: 145px;">
                                <?php else : ?>
                                    <span class="pzs-mono small text-body-secondary text-uppercase" style="letter-spacing: 0.16em;">
                                        <?php echo (int) $lp->exhibit_count; ?> <?php echo Text::_('COM_PZS_SITE_EXHIBITS_COUNT'); ?>
                                    </span>
                                <?php endif; ?>
                            </a>
                            <div class="card-body d-flex flex-column">
                                <?php if (!empty($lp->eyebrow)) : ?>
                                    <div class="pzs-eyebrow mb-1" style="font-size: 0.62rem;"><?php echo htmlspecialchars((string) $lp->eyebrow, ENT_QUOTES, 'UTF-8'); ?></div>
                                <?php endif; ?>
                                <h3 class="h5 pzs-display mb-2">
                                    <a class="text-decoration-none link-light stretched-link" href="<?php echo htmlspecialchars($lpUrl, ENT_QUOTES, 'UTF-8'); ?>">
                                        <?php echo htmlspecialchars((string) $lp->title, ENT_QUOTES, 'UTF-8'); ?>
                                    </a>
                                </h3>
                                <?php if (!empty($lp->introtext)) : ?>
                                    <div class="small text-body-secondary mb-3"><?php echo strip_tags((string) $lp->introtext); ?></div>
                                <?php endif; ?>
                                <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center small pzs-mono text-body-secondary">
                                    <span><?php echo Text::_('COM_PZS_SITE_EXHIBITS_COUNT'); ?>: <strong class="text-light"><?php echo (int) $lp->exhibit_count; ?></strong></span>
                                    <span class="text-warning-emphasis">&rarr;</span>
                                </div>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <!-- Космология трёх миров -->
    <section class="mb-5">
        <div class="mb-3">
            <p class="pzs-eyebrow mb-1"><?php echo Text::_('COM_PZS_SITE_ICONO_COSMO_EYEBROW'); ?></p>
            <h2 class="h4 pzs-display mb-0"><?php echo Text::_('COM_PZS_SITE_ICONO_COSMO_TITLE'); ?></h2>
        </div>
        <div class="row g-4">
            <?php foreach ($tiers as $tier) : ?>
                <div class="col-12 col-lg-4">
                    <div class="pzs-panel p-4 h-100 d-flex flex-column">
                        <div class="pzs-eyebrow mb-1"><?php echo htmlspecialchars($tier['eyebrow'], ENT_QUOTES, 'UTF-8'); ?></div>
                        <h3 class="h4 pzs-display mb-2"><?php echo htmlspecialchars($tier['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                        <p class="small text-body-secondary mb-3"><?php echo htmlspecialchars($tier['desc'], ENT_QUOTES, 'UTF-8'); ?></p>

                        <div class="d-flex flex-column gap-2">
                            <?php foreach ($tier['motifs'] as $mKey => $mLabel) :
                                $cnt    = (int) ($counts['motif'][$mKey] ?? 0);
                                $catUrl = Route::_('index.php?option=com_pzs&view=exhibits&motif[]=' . urlencode($mKey));
                                $mapUrl = Route::_('index.php?option=com_pzs&view=map&motif[]=' . urlencode($mKey));
                                ?>
                                <div class="pzs-icono-row<?php echo $cnt === 0 ? ' is-empty' : ''; ?>">
                                    <a class="pzs-icono-row__main" href="<?php echo htmlspecialchars($catUrl, ENT_QUOTES, 'UTF-8'); ?>">
                                        <span><?php echo htmlspecialchars($mLabel, ENT_QUOTES, 'UTF-8'); ?></span>
                                        <span class="pzs-mono small pzs-icono-row__cnt"><?php echo $cnt; ?></span>
                                    </a>
                                    <?php if ($cnt > 0) : ?>
                                        <a class="pzs-icono-row__map" href="<?php echo htmlspecialchars($mapUrl, ENT_QUOTES, 'UTF-8'); ?>" title="<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_SHOW_ON_MAP'), ENT_QUOTES, 'UTF-8'); ?>" aria-label="<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_SHOW_ON_MAP'), ENT_QUOTES, 'UTF-8'); ?>">
                                            <span class="ico-pin" aria-hidden="true"></span>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Диагностические морфологические признаки -->
    <section>
        <div class="mb-3">
            <p class="pzs-eyebrow mb-1"><?php echo Text::_('COM_PZS_SITE_ICONO_TRAITS_EYEBROW'); ?></p>
            <h2 class="h4 pzs-display mb-0"><?php echo Text::_('COM_PZS_SITE_ICONO_TRAITS_TITLE'); ?></h2>
        </div>
        <div class="row g-4">
            <div class="col-12 col-md-6 col-xl-3">
                <div class="pzs-panel p-4 h-100">
                    <h3 class="h5 pzs-display mb-3"><?php echo Text::_('COM_PZS_SITE_LIZARD_DIR'); ?></h3>
                    <div class="d-flex flex-column gap-2">
                        <?php foreach ($lizardLabels as $k => $lbl) :
                            $cnt = (int) ($counts['lizard'][$k] ?? 0);
                            if ($cnt <= 0) {
                                continue;
                            }
                            ?>
                            <div class="pzs-icono-row">
                                <a class="pzs-icono-row__main" href="<?php echo Route::_('index.php?option=com_pzs&view=exhibits&lizard[]=' . urlencode($k)); ?>">
                                    <span><?php echo htmlspecialchars($lbl, ENT_QUOTES, 'UTF-8'); ?></span>
                                    <span class="pzs-mono small pzs-icono-row__cnt"><?php echo $cnt; ?></span>
                                </a>
                                <?php if ($cnt > 0) : ?>
                                    <a class="pzs-icono-row__map" href="<?php echo Route::_('index.php?option=com_pzs&view=map&lizard[]=' . urlencode($k)); ?>" title="<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_SHOW_ON_MAP'), ENT_QUOTES, 'UTF-8'); ?>">
                                        <span class="ico-pin" aria-hidden="true"></span>
                                    </a>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-xl-3">
                <div class="pzs-panel p-4 h-100">
                    <h3 class="h5 pzs-display mb-3"><?php echo Text::_('COM_PZS_SITE_BORDER'); ?></h3>
                    <div class="d-flex flex-column gap-2">
                        <?php foreach ($borderLabels as $k => $lbl) :
                            $cnt = (int) ($counts['border'][$k] ?? 0);
                            if ($cnt <= 0) {
                                continue;
                            }
                            ?>
                            <div class="pzs-icono-row">
                                <a class="pzs-icono-row__main" href="<?php echo Route::_('index.php?option=com_pzs&view=exhibits&border[]=' . urlencode($k)); ?>">
                                    <span><?php echo htmlspecialchars($lbl, ENT_QUOTES, 'UTF-8'); ?></span>
                                    <span class="pzs-mono small pzs-icono-row__cnt"><?php echo $cnt; ?></span>
                                </a>
                                <?php if ($cnt > 0) : ?>
                                    <a class="pzs-icono-row__map" href="<?php echo Route::_('index.php?option=com_pzs&view=map&border[]=' . urlencode($k)); ?>" title="<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_SHOW_ON_MAP'), ENT_QUOTES, 'UTF-8'); ?>">
                                        <span class="ico-pin" aria-hidden="true"></span>
                                    </a>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-xl-3">
                <div class="pzs-panel p-4 h-100">
                    <h3 class="h5 pzs-display mb-3"><?php echo Text::_('COM_PZS_SITE_COMP_DETAILS'); ?></h3>
                    <div class="d-flex flex-column gap-2">
                        <?php foreach ($profileLabels as $k => $lbl) :
                            $cnt = (int) ($counts['profile'][$k] ?? 0);
                            if ($cnt <= 0) {
                                continue;
                            }
                            ?>
                            <div class="pzs-icono-row">
                                <a class="pzs-icono-row__main" href="<?php echo Route::_('index.php?option=com_pzs&view=exhibits&profile[]=' . urlencode($k)); ?>">
                                    <span><?php echo htmlspecialchars($lbl, ENT_QUOTES, 'UTF-8'); ?></span>
                                    <span class="pzs-mono small pzs-icono-row__cnt"><?php echo $cnt; ?></span>
                                </a>
                                <?php if ($cnt > 0) : ?>
                                    <a class="pzs-icono-row__map" href="<?php echo Route::_('index.php?option=com_pzs&view=map&profile[]=' . urlencode($k)); ?>" title="<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_SHOW_ON_MAP'), ENT_QUOTES, 'UTF-8'); ?>">
                                        <span class="ico-pin" aria-hidden="true"></span>
                                    </a>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                        <?php
                        $chestCnt = (int) ($counts['chest_face'] ?? 0);
                        $wingsCnt = (int) ($counts['wings'] ?? 0);
                        ?>
                        <?php if ($chestCnt > 0) : ?>
                        <div class="pzs-icono-row">
                            <a class="pzs-icono-row__main" href="<?php echo Route::_('index.php?option=com_pzs&view=exhibits&chest_face=1'); ?>">
                                <span><?php echo Text::_('COM_PZS_SITE_CHEST_FACE'); ?></span>
                                <span class="pzs-mono small pzs-icono-row__cnt"><?php echo $chestCnt; ?></span>
                            </a>
                            <a class="pzs-icono-row__map" href="<?php echo Route::_('index.php?option=com_pzs&view=map&chest_face=1'); ?>" title="<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_SHOW_ON_MAP'), ENT_QUOTES, 'UTF-8'); ?>">
                                <span class="ico-pin" aria-hidden="true"></span>
                            </a>
                        </div>
                        <?php endif; ?>
                        <?php if ($wingsCnt > 0) : ?>
                        <div class="pzs-icono-row">
                            <a class="pzs-icono-row__main" href="<?php echo Route::_('index.php?option=com_pzs&view=exhibits&wings=1'); ?>">
                                <span><?php echo Text::_('COM_PZS_SITE_WINGS'); ?></span>
                                <span class="pzs-mono small pzs-icono-row__cnt"><?php echo $wingsCnt; ?></span>
                            </a>
                            <a class="pzs-icono-row__map" href="<?php echo Route::_('index.php?option=com_pzs&view=map&wings=1'); ?>" title="<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_SHOW_ON_MAP'), ENT_QUOTES, 'UTF-8'); ?>">
                                <span class="ico-pin" aria-hidden="true"></span>
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-xl-3">
                <div class="pzs-panel p-4 h-100">
                    <h3 class="h5 pzs-display mb-3"><?php echo Text::_('COM_PZS_SITE_RITUAL_FORMS'); ?></h3>
                    <div class="d-flex flex-column gap-2">
                        <?php foreach ($ritualMotifs as $mKey => $mLabel) :
                            $cnt = (int) ($counts['motif'][$mKey] ?? 0);
                            ?>
                            <div class="pzs-icono-row<?php echo $cnt === 0 ? ' is-empty' : ''; ?>">
                                <a class="pzs-icono-row__main" href="<?php echo Route::_('index.php?option=com_pzs&view=exhibits&motif[]=' . urlencode($mKey)); ?>">
                                    <span><?php echo htmlspecialchars($mLabel, ENT_QUOTES, 'UTF-8'); ?></span>
                                    <span class="pzs-mono small pzs-icono-row__cnt"><?php echo $cnt; ?></span>
                                </a>
                                <?php if ($cnt > 0) : ?>
                                    <a class="pzs-icono-row__map" href="<?php echo Route::_('index.php?option=com_pzs&view=map&motif[]=' . urlencode($mKey)); ?>" title="<?php echo htmlspecialchars(Text::_('COM_PZS_SITE_SHOW_ON_MAP'), ENT_QUOTES, 'UTF-8'); ?>">
                                        <span class="ico-pin" aria-hidden="true"></span>
                                    </a>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
