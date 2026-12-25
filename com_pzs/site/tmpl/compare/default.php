<?php

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Pzs\Component\Pzs\Site\Helper\DictionaryHelper;

$items = $this->items;
$root  = rtrim(Uri::root(), '/') . '/';

$lizardLabels = [
    'left'       => Text::_('COM_PZS_SITE_LIZARD_LEFT'),
    'right'      => Text::_('COM_PZS_SITE_LIZARD_RIGHT'),
    'opposed'    => Text::_('COM_PZS_SITE_LIZARD_OPPOSED'),
    'double'     => Text::_('COM_PZS_SITE_LIZARD_DOUBLE'),
    'two_headed' => Text::_('COM_PZS_SITE_LIZARD_TWO_HEADED'),
];
$profileLabels = [
    'front'     => Text::_('COM_PZS_SITE_PROFILE_FRONT'),
    'left'      => Text::_('COM_PZS_SITE_PROFILE_LEFT'),
    'right'     => Text::_('COM_PZS_SITE_PROFILE_RIGHT'),
    'symmetric' => Text::_('COM_PZS_SITE_PROFILE_SYMMETRIC'),
];
$borderLabels = [
    'rope'     => Text::_('COM_PZS_SITE_BORDER_ROPE'),
    'smooth'   => Text::_('COM_PZS_SITE_BORDER_SMOOTH'),
    'elk_arch' => Text::_('COM_PZS_SITE_BORDER_ELK_ARCH'),
];
$motifLabels   = DictionaryHelper::getMotifLabels();
$castingLabels = DictionaryHelper::getCastingLabels();
$storageLabels = [
    'museum'     => Text::_('COM_PZS_SITE_STORAGE_MUSEUM'),
    'university' => Text::_('COM_PZS_SITE_STORAGE_UNIVERSITY'),
    'private'    => Text::_('COM_PZS_SITE_STORAGE_PRIVATE'),
    'lost'       => Text::_('COM_PZS_SITE_STORAGE_LOST'),
];

$rows = [
    Text::_('COM_PZS_SITE_CULTURE')      => static fn ($x) => $x->culture_title ?: '—',
    Text::_('COM_PZS_SITE_DATING')       => static fn ($x) => $x->dating_label ?: '—',
    Text::_('COM_PZS_SITE_TYPOLOGY')     => static fn ($x) => $x->category_title ?: '—',
    Text::_('COM_PZS_SITE_FINDSPOT')     => static fn ($x) => implode(', ', array_filter([$x->site_title, $x->site_district, $x->site_locality])) ?: '—',
    Text::_('COM_PZS_SITE_BASIN')        => static fn ($x) => $x->site_basin ?: '—',
    Text::_('COM_PZS_SITE_LIZARD_DIR')   => static fn ($x) => $lizardLabels[$x->lizard_direction] ?? '—',
    Text::_('COM_PZS_SITE_PROFILE')      => static fn ($x) => $profileLabels[$x->profile_direction] ?? '—',
    Text::_('COM_PZS_SITE_BORDER')       => static fn ($x) => $borderLabels[$x->border_type] ?? '—',
    Text::_('COM_PZS_SITE_CHEST_FACE')   => static fn ($x) => !empty($x->has_chest_face) ? Text::_('JYES') : Text::_('JNO'),
    Text::_('COM_PZS_SITE_WINGS')        => static fn ($x) => !empty($x->has_wings) ? Text::_('JYES') : Text::_('JNO'),
    Text::_('COM_PZS_SITE_MOTIF')        => static fn ($x) => $x->motif_list ? implode(', ', array_map(static fn ($k) => $motifLabels[$k] ?? $k, $x->motif_list)) : '—',
    Text::_('COM_PZS_SITE_MATERIAL_TECH') => static fn ($x) => implode(' • ', array_filter([$x->material, $x->technique])) ?: '—',
    Text::_('COM_PZS_SITE_DIMS_WEIGHT')  => static function ($x): string {
        $d = array_filter([
            $x->dim_h_mm !== null ? $x->dim_h_mm : null,
            $x->dim_w_mm !== null ? $x->dim_w_mm : null,
            $x->dim_d_mm !== null ? $x->dim_d_mm : null,
        ]);
        $s = $d ? implode(' × ', $d) . ' ' . Text::_('COM_PZS_SITE_UNIT_MM') : '';
        if ($x->weight_g !== null) {
            $s .= ($s ? ' • ' : '') . $x->weight_g . ' ' . Text::_('COM_PZS_SITE_UNIT_G');
        }
        return $s ?: '—';
    },
    Text::_('COM_PZS_SITE_CASTING')      => static fn ($x) => $x->casting_list ? implode(', ', array_map(static fn ($k) => $castingLabels[$k] ?? $k, $x->casting_list)) : '—',
    Text::_('COM_PZS_SITE_STORAGE')      => static fn ($x) => implode(' — ', array_filter([$x->museum_title ?: ($storageLabels[$x->storage_type] ?? ''), $x->inventory_number])) ?: '—',
];

$mapPoints = [];
foreach ($items as $it) {
    if ($it->effective_lat !== null && $it->effective_lng !== null) {
        $mapPoints[] = [
            'title' => $it->title,
            'code'  => $it->catalog_code,
            'site'  => $it->site_title,
            'lat'   => $it->effective_lat,
            'lng'   => $it->effective_lng,
            'color' => $it->culture_color ?: '#c9a25d',
        ];
    }
}
$compareUrl = Route::_('index.php?option=com_pzs&view=compare');
?>
<div class="pzs-compare-page" data-pzs-compare-page data-pzs-compare-url="<?php echo htmlspecialchars($compareUrl, ENT_QUOTES, 'UTF-8'); ?>">
    <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
        <div>
            <a class="small text-decoration-none d-inline-block mb-2" href="<?php echo Route::_('index.php?option=com_pzs&view=exhibits'); ?>">&larr; <?php echo Text::_('COM_PZS_SITE_BACK_CATALOG'); ?></a>
            <p class="pzs-eyebrow mb-1"><?php echo Text::_('COM_PZS_SITE_COMPARE_EYEBROW'); ?></p>
            <h1 class="pzs-display display-5 mb-0"><?php echo Text::_('COM_PZS_SITE_COMPARE_TITLE'); ?></h1>
        </div>
        <?php if (count($items) > 1) : ?>
            <div class="d-flex align-items-center gap-3">
                <div class="form-check form-switch mb-0">
                    <input class="form-check-input" type="checkbox" id="pzsDiffOnlyToggle">
                    <label class="form-check-label small" for="pzsDiffOnlyToggle"><?php echo Text::_('COM_PZS_SITE_COMPARE_DIFF_ONLY'); ?></label>
                </div>
                <button type="button" class="btn pzs-btn-ghost pzs-btn-sm" data-pzs-compare-clear><?php echo Text::_('COM_PZS_SITE_COMPARE_CLEAR'); ?></button>
            </div>
        <?php endif; ?>
    </div>

    <?php if (empty($items)) : ?>
        <div class="pzs-panel p-5 text-center">
            <p class="text-body-secondary mb-3"><?php echo Text::_('COM_PZS_SITE_COMPARE_EMPTY'); ?></p>
            <a class="btn pzs-btn-gold" href="<?php echo Route::_('index.php?option=com_pzs&view=exhibits'); ?>"><?php echo Text::_('COM_PZS_SITE_CATALOG_TITLE'); ?></a>
        </div>
    <?php else : ?>
        <div class="pzs-panel table-responsive mb-4">
            <table class="table table-dark table-hover align-middle mb-0 pzs-compare-table">
                <thead>
                    <tr>
                        <th style="min-width: 190px; width: 20%;" class="text-body-secondary small text-uppercase pzs-eyebrow align-bottom pb-3">
                            <?php echo Text::_('COM_PZS_SITE_COMPARE_PARAM'); ?>
                        </th>
                        <?php foreach ($items as $it) :
                            $url = Route::_('index.php?option=com_pzs&view=exhibit&id=' . (int) $it->id . ':' . $it->alias);
                            $img = $it->main_image ? $root . ltrim((string) strtok((string) $it->main_image, '#'), '/') : '';
                            ?>
                            <th style="min-width: 220px;" class="p-3 align-top">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="pzs-mono small text-body-secondary"><?php echo htmlspecialchars($it->catalog_code ?: '#' . $it->id, ENT_QUOTES, 'UTF-8'); ?></span>
                                    <button type="button" class="btn-close btn-close-white small" style="font-size: 0.65rem;" data-pzs-compare-remove="<?php echo (int) $it->id; ?>" aria-label="<?php echo Text::_('JACTION_DELETE'); ?>"></button>
                                </div>
                                <a href="<?php echo htmlspecialchars($url, ENT_QUOTES, 'UTF-8'); ?>" class="d-flex align-items-center justify-content-center p-2 mb-2 rounded" style="height: 150px; background: rgba(7,13,14,0.75);">
                                    <?php if ($img) : ?>
                                        <img src="<?php echo htmlspecialchars($img, ENT_QUOTES, 'UTF-8'); ?>" alt="" style="max-height: 135px; max-width: 100%; object-fit: contain;">
                                    <?php else : ?>
                                        <span class="small text-body-secondary pzs-mono"><?php echo Text::_('COM_PZS_SITE_NO_PHOTO'); ?></span>
                                    <?php endif; ?>
                                </a>
                                <a class="text-decoration-none link-light pzs-display fs-6 d-block fw-normal" href="<?php echo htmlspecialchars($url, ENT_QUOTES, 'UTF-8'); ?>">
                                    <?php echo htmlspecialchars($it->title, ENT_QUOTES, 'UTF-8'); ?>
                                </a>
                            </th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $label => $getter) :
                        $vals   = array_map($getter, $items);
                        $isDiff = count(array_unique($vals)) > 1;
                        ?>
                        <tr class="<?php echo $isDiff ? 'is-diff' : 'is-same'; ?>">
                            <th class="small text-body-secondary fw-normal px-3 py-2"><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></th>
                            <?php foreach ($vals as $v) : ?>
                                <td class="small px-3 py-2"><?php echo htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); ?></td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if (!empty($mapPoints)) : ?>
            <div class="pzs-panel p-3">
                <div class="pzs-eyebrow mb-2"><?php echo Text::_('COM_PZS_SITE_COMPARE_MAP'); ?></div>
                <div id="pzsCompareMap" class="pzs-mini-map" style="height: 300px; border-radius: 0.45rem; overflow: hidden;"></div>
            </div>
            <script>
                (function initCompareMap() {
                    if (typeof window.ymaps === 'undefined') {
                        return window.setTimeout(initCompareMap, 150);
                    }
                    window.ymaps.ready(() => {
                        const pts = <?php echo json_encode($mapPoints, JSON_UNESCAPED_UNICODE); ?>;
                        const map = new ymaps.Map('pzsCompareMap', {
                            center: [pts[0].lat, pts[0].lng],
                            zoom: 6,
                            controls: ['zoomControl'],
                        }, { suppressMapOpenBlock: true });
                        const col = new ymaps.GeoObjectCollection();
                        pts.forEach((p, idx) => {
                            const layout = ymaps.templateLayoutFactory.createClass(`<div class="pzs-ym-pin" style="--pin-color:${p.color};">${idx + 1}</div>`);
                            col.add(new ymaps.Placemark([p.lat, p.lng], {
                                hintContent: `${p.code || ''} ${p.title} (${p.site || ''})`,
                            }, { iconLayout: layout }));
                        });
                        map.geoObjects.add(col);
                        if (pts.length > 1) {
                            const b = col.getBounds();
                            if (b) map.setBounds(b, { checkZoomRange: true, zoomMargin: 45 });
                        }
                    });
                })();
            </script>
        <?php endif; ?>
    <?php endif; ?>
</div>
