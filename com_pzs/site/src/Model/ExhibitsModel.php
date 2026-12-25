<?php

namespace Pzs\Component\Pzs\Site\Model;

\defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\ListModel;
use Joomla\Database\ParameterType;
use Joomla\Database\QueryInterface;
use Pzs\Component\Pzs\Administrator\Helper\TranslationHelper;

class ExhibitsModel extends ListModel
{
    private function readIntList($input, string $name): array
    {
        $raw = $input->get($name, null, 'raw');
        if ($raw === null || $raw === '' || $raw === []) {
            return [];
        }
        $list = \is_array($raw) ? $raw : explode(',', (string) $raw);

        return array_values(array_unique(array_filter(
            array_map('intval', $list),
            static fn (int $v): bool => $v > 0
        )));
    }

    private function readStrList($input, string $name, bool $cmd = true): array
    {
        $raw = $input->get($name, null, 'raw');
        if ($raw === null || $raw === '' || $raw === []) {
            return [];
        }
        $list = \is_array($raw) ? $raw : [(string) $raw];
        $out  = [];
        foreach ($list as $v) {
            $s = trim((string) $v);
            if ($cmd) {
                $s = (string) preg_replace('/[^a-zA-Z0-9_\-]/', '', $s);
            }
            if ($s !== '') {
                $out[] = $s;
            }
        }

        return array_values(array_unique($out));
    }

    protected function populateState($ordering = 'a.featured DESC, a.id', $direction = 'DESC'): void
    {
        $app    = Factory::getApplication();
        $input  = $app->getInput();
        $params = ComponentHelper::getParams('com_pzs');

        $this->setState('filter.search', trim($input->getString('q', '')));
        $this->setState('filter.culture_ids', $this->readIntList($input, 'culture'));
        $this->setState('filter.catids', $this->readIntList($input, 'catid'));
        $this->setState('filter.site_ids', $this->readIntList($input, 'site'));
        $this->setState('filter.site_types', $this->readStrList($input, 'site_type'));
        $this->setState('filter.river_basins', $this->readStrList($input, 'basin', false));
        $this->setState('filter.museum_ids', $this->readIntList($input, 'museum'));
        $this->setState('filter.storage_types', $this->readStrList($input, 'storage'));
        $this->setState('filter.lizard_directions', $this->readStrList($input, 'lizard'));
        $this->setState('filter.profile_directions', $this->readStrList($input, 'profile'));
        $this->setState('filter.border_types', $this->readStrList($input, 'border'));
        $this->setState('filter.world_tiers', $this->readStrList($input, 'tier'));
        $this->setState('filter.motifs', $this->readStrList($input, 'motif'));
        $this->setState('filter.has_chest_face', $input->getInt('chest_face', 0));
        $this->setState('filter.has_wings', $input->getInt('wings', 0));
        $this->setState('filter.date_from', trim($input->getString('from', '')));
        $this->setState('filter.date_to', trim($input->getString('to', '')));

        $defaultLimit = max(6, min(100, (int) $params->get('items_per_page', 24)));
        $this->setState('list.page_size', $defaultLimit);
        $rawLimitStart = $input->get('limitstart', null, 'raw');
        $rawStart      = $input->getInt('start', 0);
        $show          = $input->getInt('show', 0);
        if ($show > 0 && $rawLimitStart === null && $rawStart === 0) {
            $limit = max($defaultLimit, min(500, $show));
        } else {
            $limit = max(6, min(500, $input->getInt('limit', $defaultLimit)));
        }
        $this->setState('list.limit', $limit);
        $start = $rawLimitStart !== null
            ? $input->getInt('limitstart', 0)
            : $rawStart;
        $this->setState('list.start', max(0, $start));

        $defaultSort = (string) $params->get('catalog_default_sort', 'newest');
        $sort        = $input->getCmd('sort', $defaultSort) ?: $defaultSort;
        $this->setState('list.sort', $sort);
    }

    protected function getListQuery(): QueryInterface
    {
        $db    = $this->getDatabase();
        $query = $db->createQuery();

        $query->select([
            'a.*',
            $db->quoteName('c.title', 'culture_title'),
            $db->quoteName('c.color_hex', 'culture_color'),
            $db->quoteName('s.title', 'site_title'),
            $db->quoteName('s.site_type', 'site_type'),
            $db->quoteName('s.district', 'site_district'),
            $db->quoteName('s.locality', 'site_locality'),
            $db->quoteName('s.river_basin', 'site_basin'),
            $db->quoteName('s.lat', 'site_lat'),
            $db->quoteName('s.lng', 'site_lng'),
            $db->quoteName('s.geo_precision', 'site_geo_precision'),
            $db->quoteName('s.geo_radius_m', 'site_geo_radius_m'),
            $db->quoteName('m.title', 'museum_title'),
            $db->quoteName('m.short_name', 'museum_short'),
            $db->quoteName('cat.title', 'category_title'),
        ])
            ->from($db->quoteName('#__pzs_exhibits', 'a'))
            ->leftJoin($db->quoteName('#__pzs_cultures', 'c') . ' ON c.id = a.culture_id')
            ->leftJoin($db->quoteName('#__pzs_sites', 's') . ' ON s.id = a.site_id')
            ->leftJoin($db->quoteName('#__pzs_museums', 'm') . ' ON m.id = a.museum_id')
            ->leftJoin($db->quoteName('#__categories', 'cat') . ' ON cat.id = a.catid')
            ->where('a.state = 1');

        $langTag = Factory::getApplication()->getLanguage()->getTag();
        $query->where("(a.language = '*' OR a.language = :lang)")->bind(':lang', $langTag);

        $this->applySharedFilters($query);

        $sort = (string) $this->getState('list.sort', 'newest');
        $orderSql = match ($sort) {
            'newest'      => 'a.id DESC',
            'oldest'      => 'a.id ASC',
            'featured'    => 'a.featured DESC, a.ordering ASC, a.id DESC',
            'chrono_asc'  => 'COALESCE(a.date_from, 9999) ASC, a.id ASC',
            'chrono_desc' => 'COALESCE(a.date_to, a.date_from, -9999) DESC, a.id DESC',
            'code_asc'    => 'a.catalog_code ASC, a.id ASC',
            'code_desc'   => 'a.catalog_code DESC, a.id DESC',
            'title'       => 'a.title ASC, a.id ASC',
            default       => 'a.id DESC',
        };
        $query->order($orderSql);

        return $query;
    }

    public function applySharedFilters(QueryInterface $query, ?string $exclude = null): void
    {
        $db = $this->getDatabase();

        // Базовые правила посадочной страницы всегда применяются к выборке
        $landingRules = $this->getState('filter.landing_rules', []);
        if (\is_array($landingRules) && $landingRules) {
            if (!empty($landingRules['culture'])) {
                $query->whereIn($db->quoteName('a.culture_id'), array_map('intval', (array) $landingRules['culture']), ParameterType::INTEGER);
            }
            if (!empty($landingRules['catid'])) {
                $query->whereIn($db->quoteName('a.catid'), array_map('intval', (array) $landingRules['catid']), ParameterType::INTEGER);
            }
            if (!empty($landingRules['site'])) {
                $query->whereIn($db->quoteName('a.site_id'), array_map('intval', (array) $landingRules['site']), ParameterType::INTEGER);
            }
            if (!empty($landingRules['museum'])) {
                $query->whereIn($db->quoteName('a.museum_id'), array_map('intval', (array) $landingRules['museum']), ParameterType::INTEGER);
            }
            if (!empty($landingRules['basin'])) {
                $query->whereIn($db->quoteName('s.river_basin'), array_map('strval', (array) $landingRules['basin']), ParameterType::STRING);
            }
            if (!empty($landingRules['storage'])) {
                $query->whereIn($db->quoteName('a.storage_type'), array_map('strval', (array) $landingRules['storage']), ParameterType::STRING);
            }
            if (!empty($landingRules['lizard'])) {
                $query->whereIn($db->quoteName('a.lizard_direction'), array_map('strval', (array) $landingRules['lizard']), ParameterType::STRING);
            }
            if (!empty($landingRules['profile'])) {
                $query->whereIn($db->quoteName('a.profile_direction'), array_map('strval', (array) $landingRules['profile']), ParameterType::STRING);
            }
            if (!empty($landingRules['border'])) {
                $query->whereIn($db->quoteName('a.border_type'), array_map('strval', (array) $landingRules['border']), ParameterType::STRING);
            }
            if (!empty($landingRules['chest_face'])) {
                $query->where('a.has_chest_face = 1');
            }
            if (!empty($landingRules['wings'])) {
                $query->where('a.has_wings = 1');
            }
            if (isset($landingRules['from']) && $landingRules['from'] !== '' && is_numeric($landingRules['from'])) {
                $ldf = (int) $landingRules['from'];
                $query->where('(a.date_to IS NULL OR a.date_to >= :ldf)')->bind(':ldf', $ldf, ParameterType::INTEGER);
            }
            if (isset($landingRules['to']) && $landingRules['to'] !== '' && is_numeric($landingRules['to'])) {
                $ldt = (int) $landingRules['to'];
                $query->where('(a.date_from IS NULL OR a.date_from <= :ldt)')->bind(':ldt', $ldt, ParameterType::INTEGER);
            }
            if (!empty($landingRules['motif'])) {
                $lParts = [];
                foreach (array_values((array) $landingRules['motif']) as $lIdx => $lm) {
                    $lp       = ':lmotif_' . $lIdx;
                    $lmJson   = '"' . (string) $lm . '"';
                    $lParts[] = 'JSON_CONTAINS(a.motifs, ' . $lp . ')';
                    $query->bind($lp, $lmJson);
                }
                $query->where('(' . implode(' OR ', $lParts) . ')');
            }
        }

        if ($exclude !== 'culture' && ($cultureIds = (array) $this->getState('filter.culture_ids', []))) {
            $query->whereIn($db->quoteName('a.culture_id'), $cultureIds, ParameterType::INTEGER);
        }

        if ($exclude !== 'catid' && ($catids = (array) $this->getState('filter.catids', []))) {
            $query->whereIn($db->quoteName('a.catid'), $catids, ParameterType::INTEGER);
        }

        if ($exclude !== 'site' && ($siteIds = (array) $this->getState('filter.site_ids', []))) {
            $query->whereIn($db->quoteName('a.site_id'), $siteIds, ParameterType::INTEGER);
        }

        if ($exclude !== 'site_type' && ($siteTypes = (array) $this->getState('filter.site_types', []))) {
            $query->whereIn($db->quoteName('s.site_type'), $siteTypes, ParameterType::STRING);
        }

        if ($exclude !== 'basin' && ($basins = (array) $this->getState('filter.river_basins', []))) {
            $query->whereIn($db->quoteName('s.river_basin'), $basins, ParameterType::STRING);
        }

        if ($exclude !== 'museum' && ($museumIds = (array) $this->getState('filter.museum_ids', []))) {
            $query->whereIn($db->quoteName('a.museum_id'), $museumIds, ParameterType::INTEGER);
        }

        if ($exclude !== 'storage' && ($storages = (array) $this->getState('filter.storage_types', []))) {
            $query->whereIn($db->quoteName('a.storage_type'), $storages, ParameterType::STRING);
        }

        if ($exclude !== 'lizard' && ($lizards = (array) $this->getState('filter.lizard_directions', []))) {
            $query->whereIn($db->quoteName('a.lizard_direction'), $lizards, ParameterType::STRING);
        }

        if ($exclude !== 'profile' && ($profiles = (array) $this->getState('filter.profile_directions', []))) {
            $query->whereIn($db->quoteName('a.profile_direction'), $profiles, ParameterType::STRING);
        }

        if ($exclude !== 'border' && ($borders = (array) $this->getState('filter.border_types', []))) {
            $query->whereIn($db->quoteName('a.border_type'), $borders, ParameterType::STRING);
        }

        if ($exclude !== 'tier' && ($tiers = (array) $this->getState('filter.world_tiers', []))) {
            $query->whereIn($db->quoteName('a.world_tier'), $tiers, ParameterType::STRING);
        }

        if ($exclude !== 'chest_face' && (int) $this->getState('filter.has_chest_face') === 1) {
            $query->where('a.has_chest_face = 1');
        }

        if ($exclude !== 'wings' && (int) $this->getState('filter.has_wings') === 1) {
            $query->where('a.has_wings = 1');
        }

        if ($exclude !== 'motif' && ($motifs = (array) $this->getState('filter.motifs', []))) {
            $parts = [];
            foreach (array_values($motifs) as $idx => $m) {
                $param   = ':motif_' . $idx;
                $mJson   = '"' . $m . '"';
                $parts[] = 'JSON_CONTAINS(a.motifs, ' . $param . ')';
                $query->bind($param, $mJson);
            }
            $query->where('(' . implode(' OR ', $parts) . ')');
        }

        $dateFrom = (string) $this->getState('filter.date_from');
        if ($dateFrom !== '' && is_numeric($dateFrom)) {
            $df = (int) $dateFrom;
            $query->where('(a.date_to IS NULL OR a.date_to >= :df)')->bind(':df', $df, ParameterType::INTEGER);
        }

        $dateTo = (string) $this->getState('filter.date_to');
        if ($dateTo !== '' && is_numeric($dateTo)) {
            $dt = (int) $dateTo;
            $query->where('(a.date_from IS NULL OR a.date_from <= :dt)')->bind(':dt', $dt, ParameterType::INTEGER);
        }

        $search = (string) $this->getState('filter.search');
        if ($search !== '') {
            $like = '%' . $search . '%';
            $query->where('(a.title LIKE :q1 OR a.alt_names LIKE :q2 OR a.catalog_code LIKE :q3 OR a.introtext LIKE :q4 OR s.title LIKE :q5 OR s.locality LIKE :q6 OR a.inventory_number LIKE :q7 OR a.collection_name LIKE :q8)')
                ->bind(':q1', $like)->bind(':q2', $like)->bind(':q3', $like)
                ->bind(':q4', $like)->bind(':q5', $like)->bind(':q6', $like)
                ->bind(':q7', $like)->bind(':q8', $like);
        }
    }

    public function getItems()
    {
        $items = parent::getItems() ?: [];
        TranslationHelper::applyToExhibits($items);

        return $items;
    }

    public function getFilterOptions(): array
    {
        $db = $this->getDatabase();

        $cultures = $db->setQuery(
            $db->createQuery()
                ->select('id, title, dating_label, color_hex')
                ->from('#__pzs_cultures')
                ->where('state = 1')
                ->order('ordering ASC, date_from ASC')
        )->loadObjectList() ?: [];

        $categories = $db->setQuery(
            $db->createQuery()
                ->select('id, title, level')
                ->from('#__categories')
                ->where("extension = 'com_pzs' AND published = 1")
                ->order('lft ASC')
        )->loadObjectList() ?: [];

        $museums = $db->setQuery(
            $db->createQuery()
                ->select('id, title, short_name')
                ->from('#__pzs_museums')
                ->where('state = 1')
                ->order('title ASC')
        )->loadObjectList() ?: [];

        $basins = $db->setQuery(
            $db->createQuery()
                ->select('DISTINCT river_basin')
                ->from('#__pzs_sites')
                ->where("state = 1 AND river_basin <> ''")
                ->order('river_basin ASC')
        )->loadColumn() ?: [];

        TranslationHelper::applyToList('culture', $cultures);
        TranslationHelper::applyToList('museum', $museums);

        return compact('cultures', 'categories', 'museums', 'basins');
    }

    /**
     * Посадочные страницы для полосы быстрых ссылок в каталоге.
     */
    public function getCatalogLandings(): array
    {
        $db   = $this->getDatabase();
        $rows = $db->setQuery(
            $db->createQuery()
                ->select('id, title, alias, eyebrow, filter_rules')
                ->from($db->quoteName('#__pzs_landings'))
                ->where('state = 1 AND show_in_catalog = 1')
                ->order('ordering ASC, id ASC')
        )->loadObjectList() ?: [];

        TranslationHelper::applyToList('landing', $rows);

        return $rows;
    }

    /**
     * Загрузить одну посадочную страницу по ID с наложением переводов.
     */
    public function getLandingById(int $id): ?object
    {
        if ($id <= 0) {
            return null;
        }

        $db  = $this->getDatabase();
        $q   = $db->createQuery()
            ->select('*')
            ->from($db->quoteName('#__pzs_landings'))
            ->where($db->quoteName('id') . ' = :id')
            ->where($db->quoteName('state') . ' = 1')
            ->bind(':id', $id, ParameterType::INTEGER);
        $row = $db->setQuery($q)->loadObject();

        if (!$row) {
            return null;
        }

        TranslationHelper::applyToList('landing', [$row]);
        $rules      = json_decode((string) ($row->filter_rules ?? '{}'), true);
        $row->rules = \is_array($rules) ? $rules : [];

        return $row;
    }

    /**
     * Сводные данные для научного раздела «Иконография»:
     * опубликованные посадочные подборки со счётчиками и превью + статистика по мотивам и признакам.
     */
    public function getIconographyData(): array
    {
        $db      = $this->getDatabase();
        $langTag = Factory::getApplication()->getLanguage()->getTag();

        // 1. Все опубликованные экспонаты (минимум полей для подсчёта статистики)
        $exRows = $db->setQuery(
            $db->createQuery()
                ->select($db->quoteName([
                    'id', 'catid', 'culture_id', 'site_id', 'museum_id', 'storage_type',
                    'lizard_direction', 'profile_direction', 'border_type', 'motifs',
                    'has_chest_face', 'has_wings', 'main_image', 'date_from', 'date_to',
                ]))
                ->from($db->quoteName('#__pzs_exhibits'))
                ->where('state = 1')
                ->where("(language = '*' OR language = :lang)")
                ->bind(':lang', $langTag)
                ->order('featured DESC, id ASC')
        )->loadObjectList() ?: [];

        $counts = [
            'motif'      => [],
            'catid'      => [],
            'lizard'     => [],
            'profile'    => [],
            'border'     => [],
            'chest_face' => 0,
            'wings'      => 0,
        ];
        $catThumbs = [];

        foreach ($exRows as $r) {
            $cid = (int) ($r->catid ?? 0);
            if ($cid > 0) {
                $counts['catid'][$cid] = ($counts['catid'][$cid] ?? 0) + 1;
                if (!isset($catThumbs[$cid]) && !empty($r->main_image)) {
                    $catThumbs[$cid] = (string) $r->main_image;
                }
            }
            $r->motif_list = json_decode((string) ($r->motifs ?? '[]'), true) ?: [];
            foreach (array_unique($r->motif_list) as $m) {
                $m = (string) $m;
                if ($m !== '') {
                    $counts['motif'][$m] = ($counts['motif'][$m] ?? 0) + 1;
                }
            }
            if ((string) $r->lizard_direction !== '') {
                $k = (string) $r->lizard_direction;
                $counts['lizard'][$k] = ($counts['lizard'][$k] ?? 0) + 1;
            }
            if ((string) $r->profile_direction !== '') {
                $k = (string) $r->profile_direction;
                $counts['profile'][$k] = ($counts['profile'][$k] ?? 0) + 1;
            }
            if ((string) $r->border_type !== '') {
                $k = (string) $r->border_type;
                $counts['border'][$k] = ($counts['border'][$k] ?? 0) + 1;
            }
            if ((int) $r->has_chest_face === 1) {
                $counts['chest_face']++;
            }
            if ((int) $r->has_wings === 1) {
                $counts['wings']++;
            }
        }

        // 2. Посадочные страницы с подсчётом подходящих экспонатов и авто-превью
        $landings = $db->setQuery(
            $db->createQuery()
                ->select('*')
                ->from($db->quoteName('#__pzs_landings'))
                ->where('state = 1')
                ->order('ordering ASC, id ASC')
        )->loadObjectList() ?: [];

        TranslationHelper::applyToList('landing', $landings);

        foreach ($landings as $lp) {
            $rules = json_decode((string) ($lp->filter_rules ?? '{}'), true);
            $rules = \is_array($rules) ? $rules : [];
            $lp->rules = $rules;

            $matchCount = 0;
            $autoThumb  = '';
            foreach ($exRows as $r) {
                if (!empty($rules['culture']) && !\in_array((int) $r->culture_id, array_map('intval', (array) $rules['culture']), true)) continue;
                if (!empty($rules['catid']) && !\in_array((int) $r->catid, array_map('intval', (array) $rules['catid']), true)) continue;
                if (!empty($rules['site']) && !\in_array((int) $r->site_id, array_map('intval', (array) $rules['site']), true)) continue;
                if (!empty($rules['museum']) && !\in_array((int) $r->museum_id, array_map('intval', (array) $rules['museum']), true)) continue;
                if (!empty($rules['storage']) && !\in_array((string) $r->storage_type, (array) $rules['storage'], true)) continue;
                if (!empty($rules['lizard']) && !\in_array((string) $r->lizard_direction, (array) $rules['lizard'], true)) continue;
                if (!empty($rules['profile']) && !\in_array((string) $r->profile_direction, (array) $rules['profile'], true)) continue;
                if (!empty($rules['border']) && !\in_array((string) $r->border_type, (array) $rules['border'], true)) continue;
                if (!empty($rules['chest_face']) && (int) $r->has_chest_face !== 1) continue;
                if (!empty($rules['wings']) && (int) $r->has_wings !== 1) continue;
                if (!empty($rules['motif']) && !array_intersect((array) $rules['motif'], $r->motif_list)) continue;

                $matchCount++;
                if ($autoThumb === '' && !empty($r->main_image)) {
                    $autoThumb = (string) $r->main_image;
                }
            }

            $lp->exhibit_count = $matchCount;
            $lp->preview_image = trim((string) $lp->image) !== '' ? (string) $lp->image : $autoThumb;
            $lp->target_url    = 'index.php?option=com_pzs&view=landing&id=' . (int) $lp->id . ':' . $lp->alias;
        }

        // 3. Автоматические плашки для остальных наполненных категорий каталога без отдельного лендинга
        $coveredCatIds = [];
        foreach ($landings as $lp) {
            if (!empty($lp->rules['catid']) && \count($lp->rules) === 1 && \count((array) $lp->rules['catid']) === 1) {
                $coveredCatIds[(int) $lp->rules['catid'][0]] = true;
            }
        }

        $allCats = $db->setQuery(
            $db->createQuery()
                ->select('id, title, alias, description')
                ->from($db->quoteName('#__categories'))
                ->where("extension = 'com_pzs' AND published = 1")
                ->order('lft ASC')
        )->loadObjectList() ?: [];

        $isEn       = str_starts_with(strtolower($langTag), 'en');
        $catEnNames = [
            'slozhnye-kultovye-blyakhi'    => 'Complex Cult Plaques',
            'antropomorfnye-izobrazheniya' => 'Anthropomorphic Figures',
            'zoomorfnaya-plastika'         => 'Zoomorphic Casts',
            'ptitsevidnye-idoly'           => 'Bird-Shaped Idols',
            'shumyashchie-podveski'        => 'Jingle & Horse Pendants',
            'pryazhki-poyasnye-nabory'     => 'Buckles & Belt Sets',
            'kresala-i-orudiya'            => 'Fire Steels & Tools',
            'kultovye-lozhki'              => 'Cult Spoons',
            'ukrasheniya'                  => 'Rings, Bracelets & Ornaments',
            'maski-i-navershiya'           => 'Masks & Finials',
        ];

        foreach ($allCats as $cat) {
            $cid = (int) $cat->id;
            $cnt = (int) ($counts['catid'][$cid] ?? 0);
            if ($cnt <= 0 || isset($coveredCatIds[$cid])) {
                continue;
            }
            $tile                = new \stdClass();
            $tile->id            = 0;
            $tile->alias         = (string) $cat->alias;
            $tile->title         = ($isEn && isset($catEnNames[$tile->alias])) ? $catEnNames[$tile->alias] : (string) $cat->title;
            $tile->eyebrow       = $isEn ? 'TYPOLOGY • CATEGORY' : 'ТИПОЛОГИЯ • КАТЕГОРИЯ';
            $tile->introtext     = (string) ($cat->description ?? '');
            $tile->exhibit_count = $cnt;
            $tile->preview_image = $catThumbs[$cid] ?? '';
            $tile->target_url    = 'index.php?option=com_pzs&view=exhibits&catid[]=' . $cid;
            $landings[]          = $tile;
        }

        return [
            'total'    => \count($exRows),
            'counts'   => $counts,
            'landings' => $landings,
        ];
    }

    /**
     * Подсчёт фасетных (каскадных) счётчиков для фильтров.
     * Использует disjunctive faceting: для каждого активного фильтра счётчики
     * считаются с применением всех остальных фильтров, кроме него самого,
     * чтобы в мультиселекте всегда можно было добавить соседние значения.
     */
    public function getFacetCounts(bool $cascade = true): array
    {
        $db      = $this->getDatabase();
        $langTag = Factory::getApplication()->getLanguage()->getTag();

        $loadRows = function (?string $exclude, bool $applyFilters) use ($db, $langTag): array {
            $q = $db->createQuery()
                ->select([
                    $db->quoteName('a.culture_id'),
                    $db->quoteName('a.catid'),
                    $db->quoteName('a.museum_id'),
                    $db->quoteName('a.storage_type'),
                    $db->quoteName('a.lizard_direction'),
                    $db->quoteName('a.profile_direction'),
                    $db->quoteName('a.border_type'),
                    $db->quoteName('a.motifs'),
                    $db->quoteName('a.has_chest_face'),
                    $db->quoteName('a.has_wings'),
                    $db->quoteName('s.river_basin', 'site_basin'),
                ])
                ->from($db->quoteName('#__pzs_exhibits', 'a'))
                ->leftJoin($db->quoteName('#__pzs_sites', 's') . ' ON s.id = a.site_id')
                ->where('a.state = 1')
                ->where("(a.language = '*' OR a.language = :lang)")
                ->bind(':lang', $langTag);

            if ($applyFilters) {
                $this->applySharedFilters($q, $exclude);
            }

            return $db->setQuery($q)->loadObjectList() ?: [];
        };

        $aggregate = static function (array $rows, array $keys): array {
            $out = [];
            foreach ($keys as $k) {
                $out[$k] = [];
            }

            foreach ($rows as $r) {
                foreach ($keys as $k) {
                    switch ($k) {
                        case 'culture':
                            if ((int) $r->culture_id > 0) {
                                $v = (string) (int) $r->culture_id;
                                $out['culture'][$v] = ($out['culture'][$v] ?? 0) + 1;
                            }
                            break;
                        case 'catid':
                            if ((int) $r->catid > 0) {
                                $v = (string) (int) $r->catid;
                                $out['catid'][$v] = ($out['catid'][$v] ?? 0) + 1;
                            }
                            break;
                        case 'museum':
                            if ((int) $r->museum_id > 0) {
                                $v = (string) (int) $r->museum_id;
                                $out['museum'][$v] = ($out['museum'][$v] ?? 0) + 1;
                            }
                            break;
                        case 'storage':
                            if ((string) $r->storage_type !== '') {
                                $v = (string) $r->storage_type;
                                $out['storage'][$v] = ($out['storage'][$v] ?? 0) + 1;
                            }
                            break;
                        case 'lizard':
                            if ((string) $r->lizard_direction !== '') {
                                $v = (string) $r->lizard_direction;
                                $out['lizard'][$v] = ($out['lizard'][$v] ?? 0) + 1;
                            }
                            break;
                        case 'profile':
                            if ((string) $r->profile_direction !== '') {
                                $v = (string) $r->profile_direction;
                                $out['profile'][$v] = ($out['profile'][$v] ?? 0) + 1;
                            }
                            break;
                        case 'border':
                            if ((string) $r->border_type !== '') {
                                $v = (string) $r->border_type;
                                $out['border'][$v] = ($out['border'][$v] ?? 0) + 1;
                            }
                            break;
                        case 'basin':
                            if ((string) ($r->site_basin ?? '') !== '') {
                                $v = (string) $r->site_basin;
                                $out['basin'][$v] = ($out['basin'][$v] ?? 0) + 1;
                            }
                            break;
                        case 'motif':
                            $ms = json_decode((string) ($r->motifs ?? '[]'), true);
                            if (\is_array($ms)) {
                                foreach (array_unique($ms) as $m) {
                                    $m = (string) $m;
                                    if ($m !== '') {
                                        $out['motif'][$m] = ($out['motif'][$m] ?? 0) + 1;
                                    }
                                }
                            }
                            break;
                        case 'chest_face':
                            if ((int) $r->has_chest_face === 1) {
                                $out['chest_face']['1'] = ($out['chest_face']['1'] ?? 0) + 1;
                            }
                            break;
                        case 'wings':
                            if ((int) $r->has_wings === 1) {
                                $out['wings']['1'] = ($out['wings']['1'] ?? 0) + 1;
                            }
                            break;
                    }
                }
            }

            return $out;
        };

        $allFacets = ['culture', 'catid', 'motif', 'lizard', 'profile', 'border', 'basin', 'museum', 'storage', 'chest_face', 'wings'];

        if (!$cascade) {
            return $aggregate($loadRows(null, false), $allFacets);
        }

        // Определяем, какие фасеты сейчас имеют выбранные значения
        $activeStateMap = [
            'culture'    => !empty($this->getState('filter.culture_ids', [])),
            'catid'      => !empty($this->getState('filter.catids', [])),
            'motif'      => !empty($this->getState('filter.motifs', [])),
            'lizard'     => !empty($this->getState('filter.lizard_directions', [])),
            'profile'    => !empty($this->getState('filter.profile_directions', [])),
            'border'     => !empty($this->getState('filter.border_types', [])),
            'basin'      => !empty($this->getState('filter.river_basins', [])),
            'museum'     => !empty($this->getState('filter.museum_ids', [])),
            'storage'    => !empty($this->getState('filter.storage_types', [])),
            'chest_face' => (int) $this->getState('filter.has_chest_face', 0) === 1,
            'wings'      => (int) $this->getState('filter.has_wings', 0) === 1,
        ];

        $inactiveKeys = array_keys(array_filter($activeStateMap, static fn (bool $v): bool => !$v));
        $activeKeys   = array_keys(array_filter($activeStateMap, static fn (bool $v): bool => $v));

        $result = [];

        // 1 общий запрос для всех невыбранных фасетов (текущая полная выборка)
        if ($inactiveKeys) {
            $result = $aggregate($loadRows(null, true), $inactiveKeys);
        }

        // По 1 лёгкому запросу на каждый реально выбранный фасет (с исключением его самого)
        foreach ($activeKeys as $facetKey) {
            $part              = $aggregate($loadRows($facetKey, true), [$facetKey]);
            $result[$facetKey] = $part[$facetKey] ?? [];
        }

        return $result;
    }
}
