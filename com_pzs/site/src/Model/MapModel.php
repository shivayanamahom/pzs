<?php

namespace Pzs\Component\Pzs\Site\Model;

\defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Pzs\Component\Pzs\Administrator\Helper\TranslationHelper;

class MapModel extends ExhibitsModel
{
    protected function populateState($ordering = 'a.id', $direction = 'DESC'): void
    {
        parent::populateState($ordering, $direction);
        $this->setState('list.limit', 1000);
        $this->setState('list.start', 0);
    }

    public function getGeoJson(): array
    {
        $items    = $this->getItems() ?: [];
        $root     = rtrim(Uri::root(), '/') . '/';
        $groups   = [];

        foreach ($items as $item) {
            $lat = $item->lat !== null ? (float) $item->lat : ($item->site_lat !== null ? (float) $item->site_lat : null);
            $lng = $item->lng !== null ? (float) $item->lng : ($item->site_lng !== null ? (float) $item->site_lng : null);

            if ($lat === null || $lng === null) {
                continue;
            }

            $key = $item->site_id > 0 && $item->lat === null
                ? 'site_' . $item->site_id
                : 'ex_' . $item->id;

            $precision = $item->geo_precision ?: ($item->site_geo_precision ?: 'locality');
            $radius    = (int) ($item->site_geo_radius_m ?: 15000);
            $imgClean  = $item->main_image ? ltrim((string) strtok((string) $item->main_image, '#'), '/') : '';

            if (!isset($groups[$key])) {
                $groups[$key] = [
                    'type'     => 'Feature',
                    'geometry' => [
                        'type'        => 'Point',
                        'coordinates' => [$lng, $lat],
                    ],
                    'properties' => [
                        'key'           => $key,
                        'site_id'       => (int) $item->site_id,
                        'site_title'    => $item->site_title ?: $item->title,
                        'site_type'     => $item->site_type ?: 'stray',
                        'district'      => $item->site_district ?: '',
                        'river_basin'   => $item->site_basin ?: '',
                        'precision'     => $precision,
                        'radius_m'      => $radius,
                        'color'         => $item->culture_color ?: '#c9a25d',
                        'culture_title' => $item->culture_title ?: '',
                        'exhibits'      => [],
                    ],
                ];
            }

            $groups[$key]['properties']['exhibits'][] = [
                'id'               => (int) $item->id,
                'code'             => (string) $item->catalog_code,
                'title'            => (string) $item->title,
                'dating'           => (string) $item->dating_label,
                'culture'          => (string) ($item->culture_title ?? ''),
                'color'            => (string) ($item->culture_color ?: '#c9a25d'),
                'lizard_direction' => (string) $item->lizard_direction,
                'museum'           => (string) ($item->museum_short ?: $item->museum_title ?: ''),
                'image'            => $imgClean ? $root . $imgClean : '',
                'url'              => Route::_('index.php?option=com_pzs&view=exhibit&id=' . (int) $item->id . ':' . $item->alias),
            ];
        }

        // Когда фильтры по характеристикам экспонатов не заданы, показываем на карте также
        // все опубликованные археологические памятники с координатами (даже при 0 оцифрованных находок)
        if (!$this->hasActiveExhibitFilters()) {
            $db     = $this->getDatabase();
            $siteQ  = $db->createQuery()
                ->select('*')
                ->from($db->quoteName('#__pzs_sites'))
                ->where('state = 1 AND lat IS NOT NULL AND lng IS NOT NULL')
                ->order('ordering ASC, id ASC');

            $filterSites = (array) $this->getState('filter.site_ids', []);
            $siteTypes   = (array) $this->getState('filter.site_types', []);
            $basins      = (array) $this->getState('filter.river_basins', []);
            if ($filterSites) {
                $siteQ->where('id IN (' . implode(',', array_map('intval', $filterSites)) . ')');
            }
            if ($siteTypes) {
                $siteQ->where('site_type IN (' . implode(',', array_map([$db, 'quote'], $siteTypes)) . ')');
            }
            if ($basins) {
                $siteQ->where('river_basin IN (' . implode(',', array_map([$db, 'quote'], $basins)) . ')');
            }

            $allSites = $db->setQuery($siteQ)->loadObjectList() ?: [];
            TranslationHelper::applyToList('site', $allSites);

            foreach ($allSites as $site) {
                $sKey = 'site_' . (int) $site->id;
                if (isset($groups[$sKey])) {
                    $groups[$sKey]['properties']['site_description'] = (string) ($site->description ?? '');
                    continue;
                }
                $groups[$sKey] = [
                    'type'     => 'Feature',
                    'geometry' => [
                        'type'        => 'Point',
                        'coordinates' => [(float) $site->lng, (float) $site->lat],
                    ],
                    'properties' => [
                        'key'              => $sKey,
                        'site_id'          => (int) $site->id,
                        'site_title'       => (string) $site->title,
                        'site_type'        => (string) ($site->site_type ?: 'stray'),
                        'district'         => (string) ($site->district ?: ''),
                        'river_basin'      => (string) ($site->river_basin ?: ''),
                        'site_description' => (string) ($site->description ?? ''),
                        'precision'        => (string) ($site->geo_precision ?: 'locality'),
                        'radius_m'         => (int) ($site->geo_radius_m ?: 15000),
                        'color'            => '#c9a25d',
                        'culture_title'    => '',
                        'exhibits'         => [],
                    ],
                ];
            }
        }

        $params     = ComponentHelper::getParams('com_pzs');
        $showCounts = (int) $params->get('filter_show_counts', 1) === 1;
        $cascade    = (int) $params->get('filter_cascade', 1) === 1;
        $facets     = ($showCounts || $cascade) ? $this->getFacetCounts($cascade) : [];

        return [
            'type'     => 'FeatureCollection',
            'total'    => \count($items),
            'mapped'   => array_sum(array_map(static fn ($g) => \count($g['properties']['exhibits']), $groups)),
            'sites'    => \count($groups),
            'facets'   => $facets,
            'features' => array_values($groups),
        ];
    }

    private function hasActiveExhibitFilters(): bool
    {
        if (trim((string) $this->getState('filter.search', '')) !== '') {
            return true;
        }
        foreach ([
            'filter.culture_ids',
            'filter.catids',
            'filter.museum_ids',
            'filter.storage_types',
            'filter.lizard_directions',
            'filter.profile_directions',
            'filter.border_types',
            'filter.world_tiers',
            'filter.motifs',
        ] as $key) {
            if (!empty($this->getState($key, []))) {
                return true;
            }
        }

        return (int) $this->getState('filter.has_chest_face', 0) === 1
            || (int) $this->getState('filter.has_wings', 0) === 1
            || trim((string) $this->getState('filter.date_from', '')) !== ''
            || trim((string) $this->getState('filter.date_to', '')) !== '';
    }
}
