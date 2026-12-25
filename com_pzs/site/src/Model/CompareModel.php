<?php

namespace Pzs\Component\Pzs\Site\Model;

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;
use Pzs\Component\Pzs\Administrator\Helper\TranslationHelper;

class CompareModel extends BaseDatabaseModel
{
    public function getItems(): array
    {
        $rawIds = trim(Factory::getApplication()->getInput()->getString('ids', ''));
        if ($rawIds === '') {
            return [];
        }

        $ids = array_values(array_unique(array_filter(
            array_map('intval', explode(',', $rawIds)),
            static fn (int $id): bool => $id > 0
        )));
        $ids = array_slice($ids, 0, 4);

        if (!$ids) {
            return [];
        }

        $db = $this->getDatabase();
        $q  = $db->createQuery()
            ->select([
                'a.*',
                $db->quoteName('c.title', 'culture_title'),
                $db->quoteName('c.color_hex', 'culture_color'),
                $db->quoteName('s.title', 'site_title'),
                $db->quoteName('s.region', 'site_region'),
                $db->quoteName('s.district', 'site_district'),
                $db->quoteName('s.locality', 'site_locality'),
                $db->quoteName('s.river_basin', 'site_basin'),
                $db->quoteName('s.lat', 'site_lat'),
                $db->quoteName('s.lng', 'site_lng'),
                $db->quoteName('m.title', 'museum_title'),
                $db->quoteName('m.short_name', 'museum_short'),
                $db->quoteName('cat.title', 'category_title'),
            ])
            ->from($db->quoteName('#__pzs_exhibits', 'a'))
            ->leftJoin($db->quoteName('#__pzs_cultures', 'c') . ' ON c.id = a.culture_id')
            ->leftJoin($db->quoteName('#__pzs_sites', 's') . ' ON s.id = a.site_id')
            ->leftJoin($db->quoteName('#__pzs_museums', 'm') . ' ON m.id = a.museum_id')
            ->leftJoin($db->quoteName('#__categories', 'cat') . ' ON cat.id = a.catid')
            ->where('a.state = 1')
            ->whereIn($db->quoteName('a.id'), $ids);

        $rows = $db->setQuery($q)->loadObjectList() ?: [];
        TranslationHelper::applyToExhibits($rows);

        // Сохраняем порядок ID, выбранный пользователем
        $byId = [];
        foreach ($rows as $row) {
            $row->motif_list    = json_decode((string) ($row->motifs ?? '[]'), true) ?: [];
            $row->casting_list  = json_decode((string) ($row->casting_features ?? '[]'), true) ?: [];
            $row->effective_lat = $row->lat !== null ? (float) $row->lat : ($row->site_lat !== null ? (float) $row->site_lat : null);
            $row->effective_lng = $row->lng !== null ? (float) $row->lng : ($row->site_lng !== null ? (float) $row->site_lng : null);
            $byId[(int) $row->id] = $row;
        }

        $ordered = [];
        foreach ($ids as $id) {
            if (isset($byId[$id])) {
                $ordered[] = $byId[$id];
            }
        }

        return $ordered;
    }
}
