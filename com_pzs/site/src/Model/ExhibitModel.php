<?php

namespace Pzs\Component\Pzs\Site\Model;

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\ItemModel;
use Joomla\Database\ParameterType;
use Pzs\Component\Pzs\Administrator\Helper\TranslationHelper;

class ExhibitModel extends ItemModel
{
    protected function populateState(): void
    {
        $id = Factory::getApplication()->getInput()->getInt('id', 0);
        $this->setState('exhibit.id', $id);
    }

    public function getItem($pk = null): ?object
    {
        $id = (int) ($pk ?: $this->getState('exhibit.id'));
        if ($id <= 0) {
            return null;
        }

        $db = $this->getDatabase();
        $q  = $db->createQuery()
            ->select([
                'a.*',
                $db->quoteName('c.title', 'culture_title'),
                $db->quoteName('c.dating_label', 'culture_dating'),
                $db->quoteName('c.color_hex', 'culture_color'),
                $db->quoteName('s.title', 'site_title'),
                $db->quoteName('s.site_type', 'site_type'),
                $db->quoteName('s.region', 'site_region'),
                $db->quoteName('s.district', 'site_district'),
                $db->quoteName('s.locality', 'site_locality'),
                $db->quoteName('s.river_basin', 'site_basin'),
                $db->quoteName('s.lat', 'site_lat'),
                $db->quoteName('s.lng', 'site_lng'),
                $db->quoteName('s.geo_precision', 'site_geo_precision'),
                $db->quoteName('s.geo_radius_m', 'site_geo_radius_m'),
                $db->quoteName('m.title', 'museum_title'),
                $db->quoteName('m.short_name', 'museum_short'),
                $db->quoteName('m.city', 'museum_city'),
                $db->quoteName('m.website', 'museum_website'),
                $db->quoteName('cat.title', 'category_title'),
            ])
            ->from($db->quoteName('#__pzs_exhibits', 'a'))
            ->leftJoin($db->quoteName('#__pzs_cultures', 'c') . ' ON c.id = a.culture_id')
            ->leftJoin($db->quoteName('#__pzs_sites', 's') . ' ON s.id = a.site_id')
            ->leftJoin($db->quoteName('#__pzs_museums', 'm') . ' ON m.id = a.museum_id')
            ->leftJoin($db->quoteName('#__categories', 'cat') . ' ON cat.id = a.catid')
            ->where('a.id = :id AND a.state = 1')
            ->bind(':id', $id, ParameterType::INTEGER);

        $item = $db->setQuery($q)->loadObject();
        if (!$item) {
            return null;
        }

        TranslationHelper::applyToExhibits([$item]);

        $item->gallery_items = json_decode((string) ($item->gallery ?? '[]'), true) ?: [];
        $item->motif_list    = json_decode((string) ($item->motifs ?? '[]'), true) ?: [];
        $item->casting_list  = json_decode((string) ($item->casting_features ?? '[]'), true) ?: [];
        $item->traits_list   = json_decode((string) ($item->extra_traits ?? '[]'), true) ?: [];

        // Координаты: свои или унаследованные от памятника
        $item->effective_lat       = $item->lat !== null ? (float) $item->lat : ($item->site_lat !== null ? (float) $item->site_lat : null);
        $item->effective_lng       = $item->lng !== null ? (float) $item->lng : ($item->site_lng !== null ? (float) $item->site_lng : null);
        $item->effective_precision = $item->geo_precision ?: ($item->site_geo_precision ?: 'locality');
        $item->effective_radius    = (int) ($item->site_geo_radius_m ?: 15000);

        // Публикации
        $pubQ = $db->createQuery()
            ->select('p.*, ep.pages_ref')
            ->from($db->quoteName('#__pzs_exhibit_publications', 'ep'))
            ->innerJoin($db->quoteName('#__pzs_publications', 'p') . ' ON p.id = ep.publication_id AND p.state = 1')
            ->where('ep.exhibit_id = :id')
            ->bind(':id', $id, ParameterType::INTEGER)
            ->order('p.year DESC');
        $item->publications = $db->setQuery($pubQ)->loadObjectList() ?: [];
        TranslationHelper::applyToList('publication', $item->publications);

        // Автоматический подбор близких аналогов в каталоге (по культуре, категории, ящеру и мотивам)
        $item->analogies = $this->loadAnalogies($item, 4);

        // Увеличиваем счётчик просмотров
        $hitQ = $db->createQuery()
            ->update($db->quoteName('#__pzs_exhibits'))
            ->set('hits = hits + 1')
            ->where('id = :id')
            ->bind(':id', $id, ParameterType::INTEGER);
        $db->setQuery($hitQ)->execute();

        return $item;
    }

    private function loadAnalogies(object $item, int $limit = 4): array
    {
        $db = $this->getDatabase();
        $id = (int) $item->id;

        $scoreParts = ['0'];
        if ((int) $item->culture_id > 0) {
            $scoreParts[] = '(CASE WHEN a.culture_id = ' . (int) $item->culture_id . ' THEN 3 ELSE 0 END)';
        }
        if ((int) $item->catid > 0) {
            $scoreParts[] = '(CASE WHEN a.catid = ' . (int) $item->catid . ' THEN 3 ELSE 0 END)';
        }
        if (!empty($item->lizard_direction)) {
            $scoreParts[] = '(CASE WHEN a.lizard_direction = ' . $db->quote((string) $item->lizard_direction) . ' THEN 2 ELSE 0 END)';
        }
        if (!empty($item->border_type)) {
            $scoreParts[] = '(CASE WHEN a.border_type = ' . $db->quote((string) $item->border_type) . ' THEN 1 ELSE 0 END)';
        }

        $q = $db->createQuery()
            ->select([
                'a.id', 'a.title', 'a.alias', 'a.catalog_code', 'a.dating_label', 'a.main_image',
                'a.culture_id', 'a.site_id', 'a.museum_id',
                $db->quoteName('c.title', 'culture_title'),
                $db->quoteName('c.color_hex', 'culture_color'),
                $db->quoteName('s.title', 'site_title'),
                '(' . implode(' + ', $scoreParts) . ') AS rel_score',
            ])
            ->from($db->quoteName('#__pzs_exhibits', 'a'))
            ->leftJoin($db->quoteName('#__pzs_cultures', 'c') . ' ON c.id = a.culture_id')
            ->leftJoin($db->quoteName('#__pzs_sites', 's') . ' ON s.id = a.site_id')
            ->where('a.state = 1 AND a.id <> :id')
            ->bind(':id', $id, ParameterType::INTEGER)
            ->order('rel_score DESC, a.featured DESC, a.id DESC');

        $rows = $db->setQuery($q, 0, $limit)->loadObjectList() ?: [];
        TranslationHelper::applyToExhibits($rows);

        return $rows;
    }
}
