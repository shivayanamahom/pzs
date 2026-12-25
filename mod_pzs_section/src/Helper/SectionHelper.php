<?php

namespace Pzs\Module\PzsSection\Site\Helper;

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\Database\DatabaseAwareInterface;
use Joomla\Database\DatabaseAwareTrait;
use Joomla\Registry\Registry;
use Pzs\Component\Pzs\Administrator\Helper\TranslationHelper;

class SectionHelper implements DatabaseAwareInterface
{
    use DatabaseAwareTrait;

    public function getData(string $sectionType, Registry $params): array
    {
        return match ($sectionType) {
            'map_chronology' => $this->getMapChronologyData(),
            'cosmology'      => $this->getCosmologyData(),
            'research'       => $this->getResearchData($params),
            default          => $this->getArchiveData($params),
        };
    }

    private function getResearchData(Registry $params): array
    {
        $db          = $this->getDatabase();
        $langTag     = Factory::getApplication()->getLanguage()->getTag();
        $articlesCat = str_starts_with(strtolower((string) $langTag), 'en') ? 22 : 18;
        $nowUtc      = gmdate('Y-m-d H:i:s');

        // 1. Последние статьи (com_content) только из категории статей (без сервисных страниц «О проекте»)
        $aq = $db->createQuery()
            ->select([
                'a.id', 'a.title', 'a.alias', 'a.catid', 'a.introtext', 'a.images', 'a.created', 'a.publish_up', 'a.language',
                'c.title AS category_title', 'c.alias AS category_alias',
            ])
            ->from($db->quoteName('#__content', 'a'))
            ->leftJoin($db->quoteName('#__categories', 'c') . ' ON c.id = a.catid')
            ->where('a.state = 1')
            ->where('(a.catid = :articlesCat1 OR c.parent_id = :articlesCat2)')
            ->where('(a.publish_up IS NULL OR a.publish_up <= :now)')
            ->where('(a.language = :lang OR a.language = ' . $db->quote('*') . ')')
            ->bind(':articlesCat1', $articlesCat, \Joomla\Database\ParameterType::INTEGER)
            ->bind(':articlesCat2', $articlesCat, \Joomla\Database\ParameterType::INTEGER)
            ->bind(':now', $nowUtc)
            ->bind(':lang', $langTag)
            ->order('a.publish_up DESC, a.id DESC')
            ->setLimit(3);

        $articles = $db->setQuery($aq)->loadObjectList() ?: [];

        // 2. Ключевые публикации из библиографии (com_pzs)
        $pq = $db->createQuery()
            ->select([
                'p.*',
                '(SELECT COUNT(*) FROM ' . $db->quoteName('#__pzs_exhibit_publications', 'ep') . ' WHERE ep.publication_id = p.id) AS exhibits_count',
            ])
            ->from($db->quoteName('#__pzs_publications', 'p'))
            ->where('p.state = 1')
            ->order('exhibits_count DESC, p.year ASC')
            ->setLimit(3);

        $publications = $db->setQuery($pq)->loadObjectList() ?: [];
        TranslationHelper::applyToList('publication', $publications);

        return [
            'articles'     => $articles,
            'publications' => $publications,
        ];
    }

    private function getCosmologyData(): array
    {
        $db   = $this->getDatabase();
        $rows = $db->setQuery(
            $db->createQuery()
                ->select(['motifs', 'world_tier'])
                ->from($db->quoteName('#__pzs_exhibits'))
                ->where('state = 1')
        )->loadObjectList() ?: [];

        $motifCounts = [];
        $tierCounts  = ['upper' => 0, 'middle' => 0, 'lower' => 0];

        foreach ($rows as $r) {
            $mList = json_decode((string) ($r->motifs ?? '[]'), true) ?: [];
            foreach ($mList as $mk) {
                $mk = (string) $mk;
                if ($mk !== '') {
                    $motifCounts[$mk] = ($motifCounts[$mk] ?? 0) + 1;
                }
            }
            $t = (string) ($r->world_tier ?? '');
            if ($t === 'triple') {
                $tierCounts['upper']++;
                $tierCounts['middle']++;
                $tierCounts['lower']++;
            } elseif (isset($tierCounts[$t])) {
                $tierCounts[$t]++;
            }
        }

        return [
            'motif_counts' => $motifCounts,
            'tier_counts'  => $tierCounts,
            'total'        => \count($rows),
        ];
    }

    private function getMapChronologyData(): array
    {
        $db = $this->getDatabase();

        // 1. Все опубликованные культуры в хронологическом порядке
        $cq = $db->createQuery()
            ->select([
                'c.id', 'c.title', 'c.alias', 'c.dating_label', 'c.date_from', 'c.date_to',
                'c.color_hex', 'c.summary', 'c.areal',
                '(SELECT COUNT(*) FROM ' . $db->quoteName('#__pzs_exhibits', 'e') . ' WHERE e.culture_id = c.id AND e.state = 1) AS exhibits_count',
            ])
            ->from($db->quoteName('#__pzs_cultures', 'c'))
            ->where('c.state = 1')
            ->order('c.date_from ASC, c.ordering ASC, c.id ASC');

        $cultures = $db->setQuery($cq)->loadObjectList() ?: [];
        TranslationHelper::applyToList('culture', $cultures);

        $cultureColorMap = [];
        $cultureTitleMap = [];
        foreach ($cultures as $c) {
            $cultureColorMap[(int) $c->id] = $c->color_hex ?: '#c9a25d';
            $cultureTitleMap[(int) $c->id] = (string) $c->title;
        }

        // 2. Памятники с координатами и счётчиками экспонатов
        $sq = $db->createQuery()
            ->select([
                's.id', 's.title', 's.district', 's.river_basin', 's.lat', 's.lng',
                's.geo_precision', 's.geo_radius_m',
                'COUNT(e.id) AS exhibits_count',
                'MIN(e.culture_id) AS primary_culture_id',
            ])
            ->from($db->quoteName('#__pzs_sites', 's'))
            ->leftJoin($db->quoteName('#__pzs_exhibits', 'e') . ' ON e.site_id = s.id AND e.state = 1')
            ->where('s.state = 1')
            ->where('s.lat IS NOT NULL')
            ->where('s.lng IS NOT NULL')
            ->group('s.id')
            ->order('exhibits_count DESC, s.id ASC');

        $sites = $db->setQuery($sq)->loadObjectList() ?: [];
        TranslationHelper::applyToList('site', $sites);

        // Привязка всех культур, представленных на каждом памятнике (для подсветки при наведении)
        $scRows = $db->setQuery(
            $db->createQuery()
                ->select('DISTINCT site_id, culture_id')
                ->from($db->quoteName('#__pzs_exhibits'))
                ->where('state = 1 AND site_id > 0 AND culture_id > 0')
        )->loadObjectList() ?: [];

        $siteCultures = [];
        foreach ($scRows as $r) {
            $siteCultures[(int) $r->site_id][] = (int) $r->culture_id;
        }

        foreach ($sites as $s) {
            $cid                = (int) ($s->primary_culture_id ?? 0);
            $s->color           = $cultureColorMap[$cid] ?? '#c9a25d';
            $s->culture_title   = $cultureTitleMap[$cid] ?? '';
            $s->culture_ids     = array_values(array_unique($siteCultures[(int) $s->id] ?? []));
            $s->exhibits_count  = (int) ($s->exhibits_count ?? 0);
            $s->lat             = (float) $s->lat;
            $s->lng             = (float) $s->lng;
            $s->geo_radius_m    = (int) ($s->geo_radius_m ?: 15000);
        }

        return [
            'cultures' => $cultures,
            'sites'    => $sites,
        ];
    }

    private function getArchiveData(Registry $params): array
    {
        $db        = $this->getDatabase();
        $limit     = max(2, min(16, (int) $params->get('items_limit', 8)));
        $orderMode = (string) $params->get('exhibits_order', 'latest');
        $orderSql  = match ($orderMode) {
            'featured' => "a.featured DESC, (a.main_image <> '') DESC, a.ordering ASC, a.id DESC",
            'hits'     => "a.hits DESC, a.id DESC",
            'code_asc' => "a.catalog_code ASC, a.id ASC",
            default    => "(a.main_image <> '') DESC, a.created DESC, a.id DESC",
        };

        $stats = [
            'exhibits'     => (int) $db->setQuery($db->createQuery()->select('COUNT(*)')->from($db->quoteName('#__pzs_exhibits'))->where('state = 1'))->loadResult(),
            'cultures'     => (int) $db->setQuery($db->createQuery()->select('COUNT(*)')->from($db->quoteName('#__pzs_cultures'))->where('state = 1'))->loadResult(),
            'sites'        => (int) $db->setQuery($db->createQuery()->select('COUNT(*)')->from($db->quoteName('#__pzs_sites'))->where('state = 1'))->loadResult(),
            'museums'      => (int) $db->setQuery($db->createQuery()->select('COUNT(*)')->from($db->quoteName('#__pzs_museums'))->where('state = 1'))->loadResult(),
            'publications' => (int) $db->setQuery($db->createQuery()->select('COUNT(*)')->from($db->quoteName('#__pzs_publications'))->where('state = 1'))->loadResult(),
        ];

        $q = $db->createQuery()
            ->select([
                'a.id', 'a.title', 'a.alias', 'a.catalog_code', 'a.dating_label', 'a.main_image',
                'a.culture_id', 'a.site_id', 'a.museum_id',
                'c.title AS culture_title', 'c.color_hex AS culture_color',
                's.title AS site_title',
                'm.short_name AS museum_short',
            ])
            ->from($db->quoteName('#__pzs_exhibits', 'a'))
            ->leftJoin($db->quoteName('#__pzs_cultures', 'c') . ' ON c.id = a.culture_id')
            ->leftJoin($db->quoteName('#__pzs_sites', 's') . ' ON s.id = a.site_id')
            ->leftJoin($db->quoteName('#__pzs_museums', 'm') . ' ON m.id = a.museum_id')
            ->where('a.state = 1')
            ->order($orderSql)
            ->setLimit($limit);

        $items = $db->setQuery($q)->loadObjectList() ?: [];
        TranslationHelper::applyToExhibits($items);

        $lq = $db->createQuery()
            ->select(['id', 'title', 'alias'])
            ->from($db->quoteName('#__pzs_landings'))
            ->where('state = 1')
            ->order('ordering ASC, id ASC')
            ->setLimit(12);

        $landings = $db->setQuery($lq)->loadObjectList() ?: [];
        TranslationHelper::applyToList('landing', $landings);

        return [
            'stats'    => $stats,
            'items'    => $items,
            'landings' => $landings,
        ];
    }
}
