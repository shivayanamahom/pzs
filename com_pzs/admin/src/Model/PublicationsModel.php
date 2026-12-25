<?php

namespace Pzs\Component\Pzs\Administrator\Model;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\ListModel;
use Joomla\Database\QueryInterface;

class PublicationsModel extends ListModel
{
    protected function getListQuery(): QueryInterface
    {
        $db = $this->getDatabase();

        return $db->createQuery()
            ->select('a.*')
            ->from($db->quoteName('#__pzs_publications', 'a'))
            ->where('a.state IN (0, 1)')
            ->order('a.year DESC, a.authors ASC');
    }
}
