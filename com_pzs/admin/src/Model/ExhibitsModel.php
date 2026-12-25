<?php

namespace Pzs\Component\Pzs\Administrator\Model;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\ListModel;
use Joomla\Database\ParameterType;
use Joomla\Database\QueryInterface;

class ExhibitsModel extends ListModel
{
    public function __construct($config = [])
    {
        if (empty($config['filter_fields'])) {
            $config['filter_fields'] = [
                'id', 'a.id',
                'title', 'a.title',
                'catalog_code', 'a.catalog_code',
                'state', 'a.state',
                'culture_id', 'a.culture_id',
                'site_id', 'a.site_id',
                'date_from', 'a.date_from',
                'lizard_direction', 'a.lizard_direction',
                'completeness',
                'ordering', 'a.ordering',
            ];
        }

        parent::__construct($config);
    }

    protected function getListQuery(): QueryInterface
    {
        $db    = $this->getDatabase();
        $query = $db->createQuery();

        $query->select([
            'a.id', 'a.title', 'a.alias', 'a.catalog_code', 'a.state', 'a.featured',
            'a.dating_label', 'a.date_from', 'a.lizard_direction', 'a.main_image', 'a.language', 'a.ordering',
            'a.site_id', 'a.culture_id', 'a.museum_id', 'a.storage_type', 'a.inventory_number',
            'a.dim_h_mm', 'a.dim_w_mm', 'a.weight_g', 'a.goskatalog_id', $db->quoteName('a.fulltext'), 'a.params',
            'a.checked_out', 'a.checked_out_time',
            $db->quoteName('c.title', 'culture_title'),
            $db->quoteName('c.color_hex', 'culture_color'),
            $db->quoteName('s.title', 'site_title'),
            $db->quoteName('m.short_name', 'museum_short'),
            $db->quoteName('cat.title', 'category_title'),
            '(SELECT COUNT(*) FROM ' . $db->quoteName('#__pzs_exhibit_publications', 'ep') . ' WHERE ep.exhibit_id = a.id) AS pub_count',
            '(SELECT COUNT(*) FROM ' . $db->quoteName('#__pzs_translations', 'tr') . ' WHERE tr.entity_type = ' . $db->quote('exhibit') . ' AND tr.entity_id = a.id AND tr.lang_code = ' . $db->quote('en-GB') . ') AS en_count',
        ])
            ->from($db->quoteName('#__pzs_exhibits', 'a'))
            ->leftJoin($db->quoteName('#__pzs_cultures', 'c') . ' ON c.id = a.culture_id')
            ->leftJoin($db->quoteName('#__pzs_sites', 's') . ' ON s.id = a.site_id')
            ->leftJoin($db->quoteName('#__pzs_museums', 'm') . ' ON m.id = a.museum_id')
            ->leftJoin($db->quoteName('#__categories', 'cat') . ' ON cat.id = a.catid');

        $state = $this->getState('filter.state');
        if (is_numeric($state)) {
            $stateInt = (int) $state;
            $query->where('a.state = :state')->bind(':state', $stateInt, ParameterType::INTEGER);
        } elseif ($state === '' || $state === null) {
            $query->where('a.state IN (0, 1)');
        }

        $cultureId = (int) $this->getState('filter.culture_id');
        if ($cultureId > 0) {
            $query->where('a.culture_id = :culture')->bind(':culture', $cultureId, ParameterType::INTEGER);
        }

        $siteId = (int) $this->getState('filter.site_id');
        if ($siteId > 0) {
            $query->where('a.site_id = :site')->bind(':site', $siteId, ParameterType::INTEGER);
        }

        $lizard = trim((string) $this->getState('filter.lizard_direction'));
        if ($lizard !== '') {
            $query->where('a.lizard_direction = :lizard')->bind(':lizard', $lizard);
        }

        $completeness = trim((string) $this->getState('filter.completeness'));
        if ($completeness !== '') {
            $verifiedCond  = "(a.params IS NOT NULL AND a.params LIKE '%\"completeness_mode\":\"verified\"%')";
            $needsDataCond = "(a.params IS NOT NULL AND a.params LIKE '%\"completeness_mode\":\"needs_data\"%')";
            $missingAnyCond = '('
                . 'a.site_id = 0 OR a.culture_id = 0 '
                . "OR ((a.museum_id = 0 OR TRIM(a.inventory_number) = '') AND a.storage_type NOT IN ('lost', 'private')) "
                . "OR (a.date_from IS NULL AND TRIM(a.dating_label) = '') "
                . 'OR (a.dim_h_mm IS NULL AND a.dim_w_mm IS NULL) '
                . 'OR a.weight_g IS NULL '
                . "OR TRIM(a.goskatalog_id) = '' "
                . "OR TRIM(a.main_image) = '' "
                . 'OR CHAR_LENGTH(TRIM(' . $db->quoteName('a.fulltext') . ')) < 40 '
                . 'OR NOT EXISTS (SELECT 1 FROM ' . $db->quoteName('#__pzs_exhibit_publications', 'epf') . ' WHERE epf.exhibit_id = a.id) '
                . 'OR NOT EXISTS (SELECT 1 FROM ' . $db->quoteName('#__pzs_translations', 'trf') . ' WHERE trf.entity_type = ' . $db->quote('exhibit') . ' AND trf.entity_id = a.id AND trf.lang_code = ' . $db->quote('en-GB') . ')'
                . ')';

            switch ($completeness) {
                case 'incomplete':
                    $query->where('(' . $needsDataCond . ' OR (NOT ' . $verifiedCond . ' AND ' . $missingAnyCond . '))');
                    break;
                case 'complete':
                    $query->where('(' . $verifiedCond . ' OR (NOT ' . $needsDataCond . ' AND NOT ' . $missingAnyCond . '))');
                    break;
                case 'manual_todo':
                    $query->where($needsDataCond);
                    break;
                case 'missing_site':
                    $query->where('a.site_id = 0');
                    break;
                case 'missing_dims':
                    $query->where('(a.dim_h_mm IS NULL AND a.dim_w_mm IS NULL)');
                    break;
                case 'missing_weight':
                    $query->where('a.weight_g IS NULL');
                    break;
                case 'missing_goskatalog':
                    $query->where("TRIM(a.goskatalog_id) = ''");
                    break;
                case 'missing_pubs':
                    $query->where('NOT EXISTS (SELECT 1 FROM ' . $db->quoteName('#__pzs_exhibit_publications', 'epf') . ' WHERE epf.exhibit_id = a.id)');
                    break;
                case 'missing_museum':
                    $query->where("((a.museum_id = 0 OR TRIM(a.inventory_number) = '') AND a.storage_type NOT IN ('lost', 'private'))");
                    break;
                case 'missing_en':
                    $query->where('NOT EXISTS (SELECT 1 FROM ' . $db->quoteName('#__pzs_translations', 'trf') . ' WHERE trf.entity_type = ' . $db->quote('exhibit') . ' AND trf.entity_id = a.id AND trf.lang_code = ' . $db->quote('en-GB') . ')');
                    break;
            }
        }

        $search = trim((string) $this->getState('filter.search'));
        if ($search !== '') {
            $like = '%' . $search . '%';
            $query->where('(a.title LIKE :s1 OR a.catalog_code LIKE :s2 OR a.inventory_number LIKE :s3 OR s.title LIKE :s4)')
                ->bind(':s1', $like)
                ->bind(':s2', $like)
                ->bind(':s3', $like)
                ->bind(':s4', $like);
        }

        $orderCol  = $this->getState('list.ordering', 'a.id');
        $orderDirn = $this->getState('list.direction', 'DESC');
        $query->order($db->escape($orderCol) . ' ' . $db->escape($orderDirn));

        return $query;
    }

    protected function populateState($ordering = 'a.id', $direction = 'DESC'): void
    {
        parent::populateState($ordering, $direction);
    }
}
