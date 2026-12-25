<?php

namespace Pzs\Component\Pzs\Site\Model;

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\ListModel;
use Joomla\Database\QueryInterface;
use Pzs\Component\Pzs\Administrator\Helper\TranslationHelper;

class CulturesModel extends ListModel
{
    protected function getListQuery(): QueryInterface
    {
        $db      = $this->getDatabase();
        $langTag = Factory::getApplication()->getLanguage()->getTag();

        return $db->createQuery()
            ->select('a.*, (SELECT COUNT(*) FROM ' . $db->quoteName('#__pzs_exhibits', 'e') . ' WHERE e.culture_id = a.id AND e.state = 1) AS exhibits_count')
            ->from($db->quoteName('#__pzs_cultures', 'a'))
            ->where("a.state = 1 AND (a.language = '*' OR a.language = :lang)")
            ->bind(':lang', $langTag)
            ->order('a.ordering ASC, a.date_from ASC');
    }

    public function getItems()
    {
        $items = parent::getItems() ?: [];
        TranslationHelper::applyToList('culture', $items);

        return $items;
    }
}
