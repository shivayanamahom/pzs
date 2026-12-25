<?php

namespace Pzs\Component\Pzs\Administrator\Model;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\ListModel;
use Joomla\Database\ParameterType;
use Joomla\Database\QueryInterface;

class SitesModel extends ListModel
{
    public function __construct($config = [])
    {
        if (empty($config['filter_fields'])) {
            $config['filter_fields'] = ['id', 'a.id', 'title', 'a.title', 'site_type', 'a.site_type', 'state', 'a.state'];
        }
        parent::__construct($config);
    }

    protected function getListQuery(): QueryInterface
    {
        $db    = $this->getDatabase();
        $query = $db->createQuery()
            ->select('a.*, (SELECT COUNT(*) FROM ' . $db->quoteName('#__pzs_exhibits', 'e') . ' WHERE e.site_id = a.id) AS exhibits_count')
            ->from($db->quoteName('#__pzs_sites', 'a'));

        $state = $this->getState('filter.state');
        if (is_numeric($state)) {
            $st = (int) $state;
            $query->where('a.state = :st')->bind(':st', $st, ParameterType::INTEGER);
        } elseif ($state === '' || $state === null) {
            $query->where('a.state IN (0, 1)');
        }

        $search = trim((string) $this->getState('filter.search'));
        if ($search !== '') {
            $like = '%' . $search . '%';
            $query->where('(a.title LIKE :s1 OR a.district LIKE :s2 OR a.river_basin LIKE :s3)')
                ->bind(':s1', $like)->bind(':s2', $like)->bind(':s3', $like);
        }

        $query->order($db->escape($this->getState('list.ordering', 'a.id')) . ' ' . $db->escape($this->getState('list.direction', 'DESC')));

        return $query;
    }

    protected function populateState($ordering = 'a.id', $direction = 'DESC'): void
    {
        parent::populateState($ordering, $direction);
    }
}
