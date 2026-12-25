<?php

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;

$app = Factory::getApplication();
$app->getLanguage()->load('com_pzs', JPATH_SITE . '/components/com_pzs');

$wa = $app->getDocument()->getWebAssetManager();
$wa->getRegistry()->addExtensionRegistryFile('com_pzs');
$wa->useStyle('com_pzs.site');

$data        = $sectionData ?? [];
$motifCounts = (array) ($data['motif_counts'] ?? []);
$tierCounts  = (array) ($data['tier_counts'] ?? []);

$stepNum = trim((string) $params->get('step_num', '04 / 05')) ?: '04 / 05';
$eyebrow = trim((string) $params->get('eyebrow_override', '')) ?: Text::_('MOD_PZS_SECTION_COSMO_EYEBROW');
$heading = trim((string) $params->get('heading_override', '')) ?: Text::_('MOD_PZS_SECTION_COSMO_HEADING');
$lead    = trim((string) $params->get('note_override', '')) ?: Text::_('MOD_PZS_SECTION_COSMO_LEAD');

$iconoUrl = Route::_('index.php?option=com_pzs&view=exhibits&layout=iconography');
$e        = static fn ($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$motifLabels = [
    'bird'          => Text::_('COM_PZS_MOTIF_BIRD'),
    'birdman'       => Text::_('COM_PZS_MOTIF_BIRDMAN'),
    'solar'         => Text::_('COM_PZS_MOTIF_SOLAR'),
    'elk'           => Text::_('COM_PZS_MOTIF_ELK'),
    'human'         => Text::_('COM_PZS_MOTIF_HUMAN'),
    'goddess'       => Text::_('COM_PZS_MOTIF_GODDESS'),
    'elkman'        => Text::_('COM_PZS_MOTIF_ELKMAN'),
    'bear'          => Text::_('COM_PZS_MOTIF_BEAR'),
    'rider'         => Text::_('COM_PZS_MOTIF_RIDER'),
    'horse'         => Text::_('COM_PZS_MOTIF_HORSE'),
    'wolf'          => Text::_('COM_PZS_MOTIF_WOLF'),
    'beaver'        => Text::_('COM_PZS_MOTIF_BEAVER'),
    'lizard'        => Text::_('COM_PZS_MOTIF_LIZARD'),
    'boat'          => Text::_('COM_PZS_MOTIF_BOAT'),
    'face'          => Text::_('COM_PZS_MOTIF_FACE'),
    'animal_circle' => Text::_('COM_PZS_MOTIF_ANIMAL_CIRCLE'),
];

$tiers = [
    [
        'key'    => 'upper',
        'num'    => 'I',
        'sub'    => Text::_('COM_PZS_SITE_ICONO_TIER_UPPER_SUB'),
        'title'  => Text::_('COM_PZS_SITE_ICONO_TIER_UPPER'),
        'desc'   => Text::_('COM_PZS_SITE_ICONO_TIER_UPPER_DESC'),
        'accent' => '#e2c182',
        'motifs' => ['bird', 'birdman', 'solar', 'elk'],
    ],
    [
        'key'    => 'middle',
        'num'    => 'II',
        'sub'    => Text::_('COM_PZS_SITE_ICONO_TIER_MIDDLE_SUB'),
        'title'  => Text::_('COM_PZS_SITE_ICONO_TIER_MIDDLE'),
        'desc'   => Text::_('COM_PZS_SITE_ICONO_TIER_MIDDLE_DESC'),
        'accent' => '#73c7a7',
        'motifs' => ['human', 'goddess', 'elkman', 'bear', 'rider', 'horse', 'beaver', 'wolf'],
    ],
    [
        'key'    => 'lower',
        'num'    => 'III',
        'sub'    => Text::_('COM_PZS_SITE_ICONO_TIER_LOWER_SUB'),
        'title'  => Text::_('COM_PZS_SITE_ICONO_TIER_LOWER'),
        'desc'   => Text::_('COM_PZS_SITE_ICONO_TIER_LOWER_DESC'),
        'accent' => '#66b9cc',
        'motifs' => ['lizard', 'boat', 'face', 'animal_circle'],
    ],
];
?>
<div id="pzs-home-cosmology" class="pzs-sec pzs-sec--cosmo position-relative overflow-hidden" data-pzs-cosmo data-active-tier="middle">
    <!-- Живой астральный canvas: полярные потоки и созвездия трёх миров -->
    <canvas class="pzs-cosmo__canvas" data-pzs-cosmo-canvas aria-hidden="true"></canvas>
    <div class="pzs-cosmo__aurora" aria-hidden="true"></div>

    <div class="pzs-rail pzs-rail--left d-none d-xxl-flex align-items-center gap-3" aria-hidden="true">
        <span class="pzs-rail__bar"></span>
        <span class="pzs-mono"><?php echo $e($stepNum); ?> &bull; <?php echo $e(Text::_('MOD_PZS_SECTION_COSMO_STEP')); ?></span>
    </div>

    <div class="container-fluid px-4 px-md-5 position-relative pzs-sec__inner">
        <!-- Шапка секции -->
        <div class="d-flex flex-column flex-xl-row align-items-xl-end justify-content-between gap-4 mb-5" data-pzs-reveal>
            <div style="max-width: 48rem;">
                <p class="pzs-eyebrow mb-2"><?php echo $e($eyebrow); ?></p>
                <h2 class="pzs-display display-5 text-uppercase mb-3"><?php echo $e($heading); ?></h2>
                <p class="text-body-secondary mb-0" style="max-width: 42rem;"><?php echo $e($lead); ?></p>
            </div>
            <div class="flex-shrink-0">
                <a class="btn pzs-btn-gold d-inline-flex align-items-center gap-2" href="<?php echo $e($iconoUrl); ?>">
                    <span><?php echo $e(Text::_('MOD_PZS_SECTION_COSMO_ATLAS_BTN')); ?></span>
                    <span class="pzs-btn-arrow" aria-hidden="true">&rarr;</span>
                </a>
            </div>
        </div>

        <!-- Основная композиция: Интерактивная Космограмма (5) + 3 Яруса Миров (7) -->
        <div class="row g-4 g-xl-5 align-items-center">
            <!-- Слева: Мистическая SVG-космограмма Оси Мира -->
            <div class="col-12 col-lg-5" data-pzs-reveal style="--pzs-stagger: 1;">
                <div class="pzs-cosmo-stage mx-auto position-relative">
                    <svg class="pzs-cosmo-svg w-100 h-auto" viewBox="0 0 380 540" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="<?php echo $e($heading); ?>">
                        <defs>
                            <linearGradient id="cosmoAxisGrad" x1="190" y1="28" x2="190" y2="512" gradientUnits="userSpaceOnUse">
                                <stop offset="0%" stop-color="#e2c182" stop-opacity="0.1"/>
                                <stop offset="22%" stop-color="#e2c182" stop-opacity="0.85"/>
                                <stop offset="50%" stop-color="#73c7a7" stop-opacity="0.9"/>
                                <stop offset="78%" stop-color="#66b9cc" stop-opacity="0.85"/>
                                <stop offset="100%" stop-color="#66b9cc" stop-opacity="0.1"/>
                            </linearGradient>
                            <linearGradient id="cosmoArchGrad" x1="190" y1="16" x2="190" y2="520" gradientUnits="userSpaceOnUse">
                                <stop offset="0%" stop-color="#e2c182" stop-opacity="0.55"/>
                                <stop offset="52%" stop-color="#73c7a7" stop-opacity="0.26"/>
                                <stop offset="100%" stop-color="#66b9cc" stop-opacity="0.45"/>
                            </linearGradient>
                        </defs>

                        <!-- Внешний сакральный арочный контур (отсылка к ломоватовским бляхам) -->
                        <path d="M52 508 V192 C52 94 112 28 190 28 C268 28 328 94 328 192 V508" stroke="url(#cosmoArchGrad)" stroke-width="1.2"/>
                        <path d="M64 504 V194 C64 104 119 42 190 42 C261 42 316 104 316 194 V504" stroke="#e2c182" stroke-opacity="0.22" stroke-width="1.4" stroke-linecap="round" stroke-dasharray="1.5 9"/>

                        <!-- Центральная Ось Мира + бегущий энергетический импульс -->
                        <line x1="190" y1="36" x2="190" y2="504" stroke="url(#cosmoAxisGrad)" stroke-width="1.2"/>
                        <line class="pzs-cosmo-svg__pulse" x1="190" y1="36" x2="190" y2="504" stroke="#f5dfa9" stroke-width="2" stroke-linecap="round" stroke-dasharray="28 140"/>

                        <!-- Разделители горизонтов миров -->
                        <line x1="78" y1="195" x2="302" y2="195" stroke="#d6e4e4" stroke-opacity="0.12" stroke-dasharray="3 6"/>
                        <line x1="78" y1="345" x2="302" y2="345" stroke="#d6e4e4" stroke-opacity="0.12" stroke-dasharray="3 6"/>

                        <!-- I ЯРУС: ВЕРХНИЙ МИР (НЕБО — СОЛЯРНОЕ КОЛЕСО И КРЫЛЬЯ) -->
                        <g class="pzs-cosmo-svg__tier" data-cosmo-tier="upper" tabindex="0" role="button" aria-label="<?php echo $e(Text::_('COM_PZS_SITE_ICONO_TIER_UPPER')); ?>">
                            <circle class="pzs-cosmo-svg__halo" cx="190" cy="118" r="62" fill="#e2c182"/>
                            <g class="pzs-cosmo-svg__spin-cw" style="transform-origin: 190px 118px;">
                                <circle cx="190" cy="118" r="54" stroke="#e2c182" stroke-opacity="0.45" stroke-width="1" stroke-dasharray="4 6"/>
                                <circle cx="190" cy="64" r="3" fill="#f3dca4"/>
                                <circle cx="190" cy="172" r="2.2" fill="#e2c182" fill-opacity="0.7"/>
                            </g>
                            <circle cx="190" cy="118" r="36" stroke="#e2c182" stroke-opacity="0.62" stroke-width="1.2"/>
                            <!-- Символ крыльев и солярного знака -->
                            <path d="M126 118 C144 102 164 104 176 114 M254 118 C236 102 216 104 204 114" stroke="#f3dca4" stroke-width="1.6" stroke-linecap="round"/>
                            <path d="M136 128 C152 118 168 119 178 122 M244 128 C228 118 212 119 202 122" stroke="#e2c182" stroke-opacity="0.7" stroke-width="1.2" stroke-linecap="round"/>
                            <circle cx="190" cy="118" r="10" stroke="#f3dca4" stroke-width="1.5"/>
                            <circle cx="190" cy="118" r="3.5" fill="#f3dca4"/>
                            <text x="190" y="186" text-anchor="middle" fill="#e2c182" font-size="9.5" letter-spacing="2.4" class="pzs-mono">I &bull; <?php echo $e(mb_strtoupper(Text::_('COM_PZS_SITE_ICONO_TIER_UPPER'))); ?></text>
                        </g>

                        <!-- II ЯРУС: СРЕДНИЙ МИР (ЗЕМЛЯ — МЕДИАТОР И 4 СТОРОНЫ СВЕТА) -->
                        <g class="pzs-cosmo-svg__tier is-active" data-cosmo-tier="middle" tabindex="0" role="button" aria-label="<?php echo $e(Text::_('COM_PZS_SITE_ICONO_TIER_MIDDLE')); ?>">
                            <circle class="pzs-cosmo-svg__halo" cx="190" cy="270" r="68" fill="#73c7a7"/>
                            <g class="pzs-cosmo-svg__spin-ccw" style="transform-origin: 190px 270px;">
                                <circle cx="190" cy="270" r="60" stroke="#73c7a7" stroke-opacity="0.48" stroke-width="1" stroke-dasharray="2 6"/>
                                <circle cx="250" cy="270" r="3" fill="#9de3c8"/>
                                <circle cx="130" cy="270" r="2.5" fill="#e2c182"/>
                            </g>
                            <circle cx="190" cy="270" r="42" stroke="#73c7a7" stroke-opacity="0.7" stroke-width="1.3"/>
                            <!-- Ромб четырёх сторон света и сакральный лик -->
                            <path d="M190 226 L234 270 L190 314 L146 270 Z" stroke="#e2c182" stroke-opacity="0.55" stroke-width="1.1"/>
                            <path d="M178 263 C182 257 187 257 190 261 C193 257 198 257 202 263 M190 261 V276 M183 283 H197" stroke="#eef2f0" stroke-width="1.5" stroke-linecap="round"/>
                            <circle cx="183" cy="268" r="2" fill="#e2c182"/>
                            <circle cx="197" cy="268" r="2" fill="#e2c182"/>
                            <text x="190" y="336" text-anchor="middle" fill="#9de3c8" font-size="9.5" letter-spacing="2.4" class="pzs-mono">II &bull; <?php echo $e(mb_strtoupper(Text::_('COM_PZS_SITE_ICONO_TIER_MIDDLE'))); ?></text>
                        </g>

                        <!-- III ЯРУС: НИЖНИЙ МИР (ВОДА И ЯЩЕР — ОПОРА МИРОЗДАНИЯ) -->
                        <g class="pzs-cosmo-svg__tier" data-cosmo-tier="lower" tabindex="0" role="button" aria-label="<?php echo $e(Text::_('COM_PZS_SITE_ICONO_TIER_LOWER')); ?>">
                            <circle class="pzs-cosmo-svg__halo" cx="190" cy="422" r="62" fill="#66b9cc"/>
                            <g class="pzs-cosmo-svg__spin-cw" style="transform-origin: 190px 422px;">
                                <circle cx="190" cy="422" r="54" stroke="#66b9cc" stroke-opacity="0.45" stroke-width="1" stroke-dasharray="5 7"/>
                                <circle cx="190" cy="476" r="3" fill="#8ad8eb"/>
                            </g>
                            <circle cx="190" cy="422" r="36" stroke="#66b9cc" stroke-opacity="0.62" stroke-width="1.2"/>
                            <!-- Чаша нижнего мира и волна ящера -->
                            <path d="M132 424 Q161 446 190 434 T248 424" stroke="#8ad8eb" stroke-width="1.6" stroke-linecap="round"/>
                            <path d="M144 414 Q167 428 190 418 T236 414" stroke="#66b9cc" stroke-opacity="0.7" stroke-width="1.2" stroke-linecap="round"/>
                            <path d="M150 438 C172 454 208 454 230 438" stroke="#e2c182" stroke-opacity="0.55" stroke-width="1.2" stroke-linecap="round"/>
                            <text x="190" y="492" text-anchor="middle" fill="#8ad8eb" font-size="9.5" letter-spacing="2.4" class="pzs-mono">III &bull; <?php echo $e(mb_strtoupper(Text::_('COM_PZS_SITE_ICONO_TIER_LOWER'))); ?></text>
                        </g>
                    </svg>
                    <div class="text-center pzs-mono small text-body-secondary mt-2" style="font-size: 0.68rem; letter-spacing: 0.14em; opacity: 0.72;">
                        <?php echo $e(Text::_('MOD_PZS_SECTION_COSMO_HINT')); ?>
                    </div>
                </div>
            </div>

            <!-- Справа: 3 интерактивные ярусные панели с живыми мотивами из БД -->
            <div class="col-12 col-lg-7 d-flex flex-column gap-3">
                <?php foreach ($tiers as $idx => $tier) :
                    $isDef = $tier['key'] === 'middle';
                    ?>
                    <div
                        class="pzs-cosmo-card pzs-panel p-4<?php echo $isDef ? ' is-active' : ''; ?>"
                        data-cosmo-tier="<?php echo $e($tier['key']); ?>"
                        data-pzs-reveal
                        style="--tier-accent: <?php echo $e($tier['accent']); ?>; --pzs-stagger: <?php echo $idx + 1; ?>;"
                    >
                        <div class="d-flex align-items-start justify-content-between gap-3 mb-2">
                            <div>
                                <div class="pzs-mono small mb-1" style="color: var(--tier-accent); font-size: 0.7rem; letter-spacing: 0.16em;">
                                    <?php echo $e($tier['sub']); ?>
                                </div>
                                <h3 class="h4 pzs-display mb-0"><?php echo $e($tier['title']); ?></h3>
                            </div>
                            <span class="pzs-cosmo-card__roman pzs-display" aria-hidden="true"><?php echo $e($tier['num']); ?></span>
                        </div>

                        <p class="small text-body-secondary mb-3"><?php echo $e($tier['desc']); ?></p>

                        <div class="d-flex flex-wrap gap-2">
                            <?php foreach ($tier['motifs'] as $mk) :
                                $cnt  = (int) ($motifCounts[$mk] ?? 0);
                                $mUrl = Route::_('index.php?option=com_pzs&view=exhibits&motif[]=' . urlencode($mk));
                                ?>
                                <a class="pzs-cosmo-motif" href="<?php echo $e($mUrl); ?>">
                                    <span><?php echo $e($motifLabels[$mk] ?? $mk); ?></span>
                                    <?php if ($cnt > 0) : ?>
                                        <span class="pzs-mono small opacity-75"><?php echo $cnt; ?></span>
                                    <?php endif; ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
