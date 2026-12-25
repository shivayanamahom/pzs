<?php

namespace Pzs\Component\Pzs\Site\Model;

\defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;
use Joomla\CMS\Pagination\Pagination;
use Pzs\Component\Pzs\Administrator\Helper\TranslationHelper;

class PublicationsModel extends BaseDatabaseModel
{
    private ?array $allPublications = null;
    private ?array $filteredItems   = null;
    private ?array $allCultures     = null;

    protected function populateState(): void
    {
        $input  = Factory::getApplication()->getInput();
        $params = ComponentHelper::getParams('com_pzs');

        $this->setState('filter.search', trim($input->getString('q', '')));
        $this->setState('filter.authors', $this->readStringArray($input, 'author'));
        $this->setState('filter.pub_types', $this->readStringArray($input, 'type'));
        $this->setState('filter.cultures', $this->readIntArray($input, 'culture'));
        $this->setState('filter.year_from', trim($input->getString('from', '')));
        $this->setState('filter.year_to', trim($input->getString('to', '')));
        $this->setState('filter.has_pdf', $input->getInt('pdf', 0));

        $baseLimit = max(5, min(100, (int) $params->get('publications_per_page', 20)));
        $start     = max(0, $input->getInt('start', $input->getInt('limitstart', 0)));
        $show      = $input->getInt('show', 0);

        if ($show > $baseLimit && $start === 0) {
            $limit = min(500, $show);
        } else {
            $limit = $baseLimit;
        }

        $this->setState('list.base_limit', $baseLimit);
        $this->setState('list.limit', $limit);
        $this->setState('list.start', $start);
    }

    private function readStringArray($input, string $name): array
    {
        $raw  = $input->get($name, [], 'raw');
        $vals = \is_array($raw) ? $raw : ($raw !== '' && $raw !== null ? [$raw] : []);
        $out  = [];
        foreach ($vals as $v) {
            $s = trim((string) $v);
            if ($s !== '') {
                $out[] = $s;
            }
        }

        return array_values(array_unique($out));
    }

    private function readIntArray($input, string $name): array
    {
        $raw  = $input->get($name, [], 'raw');
        $vals = \is_array($raw) ? $raw : ($raw !== '' && $raw !== null ? [$raw] : []);
        $out  = [];
        foreach ($vals as $v) {
            $i = (int) $v;
            if ($i > 0) {
                $out[] = $i;
            }
        }

        return array_values(array_unique($out));
    }

    private function loadAllPublications(): array
    {
        if ($this->allPublications !== null) {
            return $this->allPublications;
        }

        $db = $this->getDatabase();
        $q  = $db->createQuery()
            ->select('a.*, (SELECT COUNT(*) FROM ' . $db->quoteName('#__pzs_exhibit_publications', 'ep') . ' WHERE ep.publication_id = a.id) AS exhibits_count')
            ->from($db->quoteName('#__pzs_publications', 'a'))
            ->where('a.state = 1')
            ->order('a.year DESC, a.authors ASC');

        $rows = $db->setQuery($q)->loadObjectList() ?: [];
        TranslationHelper::applyToList('publication', $rows);

        // Привязка публикаций к культурам через цитируемые экспонаты
        $cultQ = $db->createQuery()
            ->select('DISTINCT ep.publication_id, e.culture_id')
            ->from($db->quoteName('#__pzs_exhibit_publications', 'ep'))
            ->innerJoin($db->quoteName('#__pzs_exhibits', 'e') . ' ON e.id = ep.exhibit_id AND e.state = 1')
            ->where('e.culture_id > 0');

        $cultMap = [];
        foreach ($db->setQuery($cultQ)->loadObjectList() ?: [] as $cr) {
            $cultMap[(int) $cr->publication_id][] = (int) $cr->culture_id;
        }

        foreach ($rows as $row) {
            $row->pub_type     = trim((string) ($row->pub_type ?: 'monograph'));
            $row->has_pdf      = trim((string) ($row->pdf_file ?? '')) !== '';
            $row->culture_ids  = array_values(array_unique($cultMap[(int) $row->id] ?? []));
            $row->author_list  = $this->splitAuthors((string) ($row->authors ?? ''));
            $row->search_blob  = mb_strtolower(implode(' ', [
                (string) ($row->title ?? ''),
                (string) ($row->authors ?? ''),
                (string) ($row->publisher ?? ''),
                (string) ($row->isbn ?? ''),
                (string) ($row->annotation ?? ''),
                (string) ($row->citation_gost ?? ''),
                (string) ($row->year ?? ''),
            ]));
        }

        return $this->allPublications = $rows;
    }

    private function splitAuthors(string $raw): array
    {
        $raw = trim($raw);
        if ($raw === '') {
            return [];
        }

        $parts = preg_split('/\s*[,;]\s*/u', $raw) ?: [];
        $out   = [];
        foreach ($parts as $p) {
            $p = trim($p);
            if ($p !== '') {
                $out[] = $p;
            }
        }

        return array_values(array_unique($out));
    }

    private function loadCultures(): array
    {
        if ($this->allCultures !== null) {
            return $this->allCultures;
        }

        $db   = $this->getDatabase();
        $rows = $db->setQuery(
            $db->createQuery()
                ->select('id, title')
                ->from($db->quoteName('#__pzs_cultures'))
                ->where('state = 1')
                ->order('ordering ASC, title ASC')
        )->loadObjectList() ?: [];

        TranslationHelper::applyToList('culture', $rows);

        return $this->allCultures = $rows;
    }

    private function matchesFilters(object $pub, ?string $excludeFacet = null): bool
    {
        $search = mb_strtolower((string) $this->getState('filter.search', ''));
        if ($search !== '' && mb_strpos($pub->search_blob, $search) === false) {
            return false;
        }

        $from = (string) $this->getState('filter.year_from', '');
        if ($from !== '' && is_numeric($from) && (int) $pub->year < (int) $from) {
            return false;
        }

        $to = (string) $this->getState('filter.year_to', '');
        if ($to !== '' && is_numeric($to) && (int) $pub->year > (int) $to) {
            return false;
        }

        if ($excludeFacet !== 'pdf' && (int) $this->getState('filter.has_pdf', 0) === 1 && !$pub->has_pdf) {
            return false;
        }

        if ($excludeFacet !== 'author') {
            $selAuthors = (array) $this->getState('filter.authors', []);
            if ($selAuthors && !\array_intersect($selAuthors, $pub->author_list)) {
                return false;
            }
        }

        if ($excludeFacet !== 'type') {
            $selTypes = (array) $this->getState('filter.pub_types', []);
            if ($selTypes && !\in_array($pub->pub_type, $selTypes, true)) {
                return false;
            }
        }

        if ($excludeFacet !== 'culture') {
            $selCultures = (array) $this->getState('filter.cultures', []);
            if ($selCultures && !\array_intersect($selCultures, $pub->culture_ids)) {
                return false;
            }
        }

        return true;
    }

    public function getFilteredItems(): array
    {
        if ($this->filteredItems !== null) {
            return $this->filteredItems;
        }

        $all = $this->loadAllPublications();
        $out = [];
        foreach ($all as $pub) {
            if ($this->matchesFilters($pub)) {
                $out[] = $pub;
            }
        }

        return $this->filteredItems = $out;
    }

    public function getTotal(): int
    {
        return \count($this->getFilteredItems());
    }

    public function getItems(): array
    {
        $all   = $this->getFilteredItems();
        $start = max(0, (int) $this->getState('list.start', 0));
        $limit = max(1, (int) $this->getState('list.limit', 20));

        return \array_slice($all, $start, $limit);
    }

    public function getPagination(): Pagination
    {
        $total = $this->getTotal();
        $start = max(0, (int) $this->getState('list.start', 0));
        $limit = max(1, (int) $this->getState('list.limit', 20));

        $pagination = new Pagination($total, $start, $limit);

        $search = (string) $this->getState('filter.search', '');
        if ($search !== '') {
            $pagination->setAdditionalUrlParam('q', $search);
        }
        $from = (string) $this->getState('filter.year_from', '');
        if ($from !== '') {
            $pagination->setAdditionalUrlParam('from', $from);
        }
        $to = (string) $this->getState('filter.year_to', '');
        if ($to !== '') {
            $pagination->setAdditionalUrlParam('to', $to);
        }
        if ((int) $this->getState('filter.has_pdf', 0) === 1) {
            $pagination->setAdditionalUrlParam('pdf', '1');
        }
        foreach ((array) $this->getState('filter.authors', []) as $i => $a) {
            $pagination->setAdditionalUrlParam('author[' . $i . ']', $a);
        }
        foreach ((array) $this->getState('filter.pub_types', []) as $i => $t) {
            $pagination->setAdditionalUrlParam('type[' . $i . ']', $t);
        }
        foreach ((array) $this->getState('filter.cultures', []) as $i => $c) {
            $pagination->setAdditionalUrlParam('culture[' . $i . ']', (string) $c);
        }

        return $pagination;
    }

    public function getFilterOptions(): array
    {
        $all = $this->loadAllPublications();

        $authors  = [];
        $usedCult = [];
        $years    = [];
        $pdfTotal = 0;

        foreach ($all as $pub) {
            foreach ($pub->author_list as $a) {
                $authors[$a] = $a;
            }
            foreach ($pub->culture_ids as $cid) {
                $usedCult[$cid] = true;
            }
            if ((int) $pub->year > 0) {
                $years[] = (int) $pub->year;
            }
            if ($pub->has_pdf) {
                $pdfTotal++;
            }
        }

        ksort($authors, SORT_LOCALE_STRING);

        $cultures = [];
        foreach ($this->loadCultures() as $c) {
            if (isset($usedCult[(int) $c->id])) {
                $cultures[(int) $c->id] = (string) $c->title;
            }
        }

        $types = [
            'monograph' => Text::_('COM_PZS_SITE_PUB_MONOGRAPH'),
            'catalog'   => Text::_('COM_PZS_SITE_PUB_CATALOG'),
            'article'   => Text::_('COM_PZS_SITE_PUB_ARTICLE'),
            'report'    => Text::_('COM_PZS_SITE_PUB_REPORT'),
        ];

        return [
            'authors'   => $authors,
            'types'     => $types,
            'cultures'  => $cultures,
            'year_min'  => $years ? min($years) : 1900,
            'year_max'  => $years ? max($years) : (int) date('Y'),
            'pdf_total' => $pdfTotal,
            'total_all' => \count($all),
        ];
    }

    public function getFacetCounts(bool $cascade = true): array
    {
        $all    = $this->loadAllPublications();
        $facets = [
            'author'  => [],
            'type'    => [],
            'culture' => [],
            'pdf'     => ['1' => 0],
        ];

        foreach ($all as $pub) {
            // Author facet (disjunctive: exclude 'author')
            if (!$cascade || $this->matchesFilters($pub, 'author')) {
                foreach ($pub->author_list as $a) {
                    $facets['author'][$a] = ($facets['author'][$a] ?? 0) + 1;
                }
            }

            // Publication type facet (disjunctive: exclude 'type')
            if (!$cascade || $this->matchesFilters($pub, 'type')) {
                $t = $pub->pub_type;
                $facets['type'][$t] = ($facets['type'][$t] ?? 0) + 1;
            }

            // Culture facet (disjunctive: exclude 'culture')
            if (!$cascade || $this->matchesFilters($pub, 'culture')) {
                foreach ($pub->culture_ids as $cid) {
                    $k = (string) $cid;
                    $facets['culture'][$k] = ($facets['culture'][$k] ?? 0) + 1;
                }
            }

            // PDF facet (disjunctive: exclude 'pdf')
            if ($pub->has_pdf && (!$cascade || $this->matchesFilters($pub, 'pdf'))) {
                $facets['pdf']['1']++;
            }
        }

        return $facets;
    }
}
