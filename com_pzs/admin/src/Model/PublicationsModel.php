<?php

namespace Pzs\Component\Pzs\Administrator\Model;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\ListModel;
use Joomla\Database\ParameterType;
use Joomla\Database\QueryInterface;

class PublicationsModel extends ListModel
{
    public function __construct($config = [])
    {
        if (empty($config['filter_fields'])) {
            $config['filter_fields'] = [
                'id', 'a.id',
                'title', 'a.title',
                'authors', 'a.authors',
                'year', 'a.year',
                'state', 'a.state',
                'has_pdf',
            ];
        }
        parent::__construct($config);
    }

    protected function getListQuery(): QueryInterface
    {
        $db    = $this->getDatabase();
        $query = $db->createQuery()
            ->select('a.*')
            ->from($db->quoteName('#__pzs_publications', 'a'));

        $state = $this->getState('filter.state');
        if (is_numeric($state)) {
            $st = (int) $state;
            $query->where('a.state = :st')->bind(':st', $st, ParameterType::INTEGER);
        } elseif ($state === '' || $state === null) {
            $query->where('a.state IN (0, 1)');
        }

        $hasPdf = (string) $this->getState('filter.has_pdf');
        if ($hasPdf === 'pdf') {
            $query->where("a.pdf_file <> ''");
        } elseif ($hasPdf === 'url') {
            $query->where("(a.pdf_file = '' OR a.pdf_file IS NULL) AND a.doi_url <> ''");
        } elseif ($hasPdf === 'none') {
            $query->where("(a.pdf_file = '' OR a.pdf_file IS NULL) AND (a.doi_url = '' OR a.doi_url IS NULL)");
        }

        $search = trim((string) $this->getState('filter.search'));
        if ($search !== '') {
            if (stripos($search, 'id:') === 0) {
                $id = (int) substr($search, 3);
                $query->where('a.id = :sid')->bind(':sid', $id, ParameterType::INTEGER);
            } else {
                $like = '%' . $search . '%';
                $query->where('(a.title LIKE :s1 OR a.authors LIKE :s2 OR a.journal LIKE :s3)')
                    ->bind(':s1', $like)->bind(':s2', $like)->bind(':s3', $like);
            }
        }

        $orderCol  = $db->escape($this->getState('list.ordering', 'a.year'));
        $orderDirn = $db->escape($this->getState('list.direction', 'DESC'));
        $query->order($orderCol . ' ' . $orderDirn . ', a.id DESC');

        return $query;
    }

    protected function populateState($ordering = 'a.year', $direction = 'DESC'): void
    {
        parent::populateState($ordering, $direction);
    }
}
