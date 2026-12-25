<?php

namespace Pzs\Component\Pzs\Administrator\Model;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\ListModel;
use Joomla\Database\QueryInterface;

class CulturesModel extends ListModel
{
    protected function getListQuery(): QueryInterface
    {
        $db = $this->getDatabase();

        return $db->createQuery()
            ->select('a.*')
            ->from($db->quoteName('#__pzs_cultures', 'a'))
            ->where('a.state IN (0, 1)')
            ->order('a.ordering ASC, a.date_from ASC');
    }
}
