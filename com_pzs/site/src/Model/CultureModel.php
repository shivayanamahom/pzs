<?php

namespace Pzs\Component\Pzs\Site\Model;

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;
use Joomla\Database\ParameterType;
use Pzs\Component\Pzs\Administrator\Helper\TranslationHelper;

class CultureModel extends BaseDatabaseModel
{
    public function getItem(?int $pk = null): ?object
    {
        $id = $pk ?: Factory::getApplication()->getInput()->getInt('id', 0);
        if ($id <= 0) {
            return null;
        }

        $db  = $this->getDatabase();
        $q   = $db->createQuery()
            ->select('*')
            ->from($db->quoteName('#__pzs_cultures'))
            ->where($db->quoteName('id') . ' = :id')
            ->where($db->quoteName('state') . ' = 1')
            ->bind(':id', $id, ParameterType::INTEGER);
        $row = $db->setQuery($q)->loadObject();

        if (!$row) {
            return null;
        }

        TranslationHelper::applyToList('culture', [$row]);

        // Все экспонаты культуры
        $langTag = Factory::getApplication()->getLanguage()->getTag();
        $exQ     = $db->createQuery()
            ->select([
                'a.*',
                $db->quoteName('c.title', 'culture_title'),
                $db->quoteName('c.color_hex', 'culture_color'),
                $db->quoteName('s.title', 'site_title'),
                $db->quoteName('s.district', 'site_district'),
                $db->quoteName('s.locality', 'site_locality'),
                $db->quoteName('s.river_basin', 'site_basin'),
                $db->quoteName('s.lat', 'site_lat'),
                $db->quoteName('s.lng', 'site_lng'),
                $db->quoteName('s.geo_precision', 'site_geo_precision'),
                $db->quoteName('s.geo_radius_m', 'site_geo_radius_m'),
                $db->quoteName('m.short_name', 'museum_short'),
                $db->quoteName('m.title', 'museum_title'),
            ])
            ->from($db->quoteName('#__pzs_exhibits', 'a'))
            ->leftJoin($db->quoteName('#__pzs_cultures', 'c') . ' ON c.id = a.culture_id')
            ->leftJoin($db->quoteName('#__pzs_sites', 's') . ' ON s.id = a.site_id')
            ->leftJoin($db->quoteName('#__pzs_museums', 'm') . ' ON m.id = a.museum_id')
            ->where('a.state = 1')
            ->where($db->quoteName('a.culture_id') . ' = :cid')
            ->where("(a.language = '*' OR a.language = :lang)")
            ->bind(':cid', $id, ParameterType::INTEGER)
            ->bind(':lang', $langTag)
            ->order('a.featured DESC, a.ordering ASC, a.id DESC');

        $exhibits = $db->setQuery($exQ)->loadObjectList() ?: [];
        TranslationHelper::applyToExhibits($exhibits);

        // Собираем статистику: мотивы, памятники (с координатами), музеи
        $motifCounts = [];
        $sitesMap    = [];
        $museumIds   = [];

        foreach ($exhibits as $ex) {
            if ((int) $ex->museum_id > 0) {
                $museumIds[(int) $ex->museum_id] = true;
            }
            $ms = json_decode((string) ($ex->motifs ?? '[]'), true);
            if (\is_array($ms)) {
                foreach (array_unique($ms) as $m) {
                    $m = (string) $m;
                    if ($m !== '') {
                        $motifCounts[$m] = ($motifCounts[$m] ?? 0) + 1;
                    }
                }
            }

            $lat = $ex->lat !== null ? (float) $ex->lat : ($ex->site_lat !== null ? (float) $ex->site_lat : null);
            $lng = $ex->lng !== null ? (float) $ex->lng : ($ex->site_lng !== null ? (float) $ex->site_lng : null);
            $sKey = (int) $ex->site_id > 0 ? 'site_' . (int) $ex->site_id : ($lat !== null ? 'ex_' . (int) $ex->id : '');

            if ($sKey !== '') {
                if (!isset($sitesMap[$sKey])) {
                    $sitesMap[$sKey] = (object) [
                        'id'        => (int) $ex->site_id,
                        'title'     => $ex->site_title ?: $ex->title,
                        'district'  => (string) ($ex->site_district ?? ''),
                        'basin'     => (string) ($ex->site_basin ?? ''),
                        'lat'       => $lat,
                        'lng'       => $lng,
                        'precision' => $ex->geo_precision ?: ($ex->site_geo_precision ?: 'locality'),
                        'radius_m'  => (int) ($ex->site_geo_radius_m ?: 15000),
                        'count'     => 0,
                    ];
                }
                $sitesMap[$sKey]->count++;
            }
        }

        arsort($motifCounts);
        $sitesList = array_values($sitesMap);
        usort($sitesList, static fn ($a, $b) => $b->count <=> $a->count);

        $row->exhibits_total = \count($exhibits);
        $row->exhibits       = array_slice($exhibits, 0, 15);
        $row->sites          = $sitesList;
        $row->museums_count  = \count($museumIds);
        $row->motif_counts   = $motifCounts;

        // Связанные статьи из стандартного com_content (отфильтрованные по текущему языку)
        $artQ = $db->createQuery()
            ->select([
                $db->quoteName('ct.id'),
                $db->quoteName('ct.title'),
                $db->quoteName('ct.alias'),
                $db->quoteName('ct.introtext'),
                $db->quoteName('ct.images'),
                $db->quoteName('ct.catid'),
                $db->quoteName('ct.language'),
                $db->quoteName('ct.publish_up'),
                $db->quoteName('ct.created'),
                $db->quoteName('cat.title', 'category_title'),
            ])
            ->from($db->quoteName('#__pzs_culture_articles', 'ca'))
            ->innerJoin($db->quoteName('#__content', 'ct') . ' ON ct.id = ca.article_id')
            ->leftJoin($db->quoteName('#__categories', 'cat') . ' ON cat.id = ct.catid')
            ->where($db->quoteName('ca.culture_id') . ' = :cid2')
            ->where('ct.state = 1')
            ->where("(ct.language = '*' OR ct.language = :lang2)")
            ->bind(':cid2', $id, ParameterType::INTEGER)
            ->bind(':lang2', $langTag)
            ->order('ct.publish_up DESC, ct.id DESC');

        $row->articles = $db->setQuery($artQ)->loadObjectList() ?: [];

        return $row;
    }

    public function getAllCultures(): array
    {
        $db   = $this->getDatabase();
        $rows = $db->setQuery(
            $db->createQuery()
                ->select('id, title, alias, date_from, date_to, dating_label, color_hex')
                ->from($db->quoteName('#__pzs_cultures'))
                ->where('state = 1')
                ->order('ordering ASC, date_from ASC')
        )->loadObjectList() ?: [];

        TranslationHelper::applyToList('culture', $rows);

        return $rows;
    }
}
