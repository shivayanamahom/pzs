<?php

namespace Pzs\Component\Pzs\Administrator\Field;

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Form\Field\ListField;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\Database\DatabaseInterface;

class PublicationField extends ListField
{
    protected $type = 'Publication';

    protected function getOptions(): array
    {
        $db    = Factory::getContainer()->get(DatabaseInterface::class);
        $query = $db->createQuery()
            ->select($db->quoteName(['id', 'authors', 'year', 'title']))
            ->from($db->quoteName('#__pzs_publications'))
            ->where($db->quoteName('state') . ' >= 0')
            ->order($db->quoteName('year') . ' DESC, ' . $db->quoteName('authors') . ' ASC');

        $options = parent::getOptions();
        foreach ($db->setQuery($query)->loadObjectList() ?: [] as $row) {
            $prefix    = trim($row->authors . ($row->year ? ' (' . $row->year . ')' : ''));
            $label     = ($prefix ? $prefix . ' — ' : '') . mb_strimwidth((string) $row->title, 0, 90, '…');
            $options[] = HTMLHelper::_('select.option', (int) $row->id, $label);
        }

        return $options;
    }
}
