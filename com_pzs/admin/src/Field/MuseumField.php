<?php

namespace Pzs\Component\Pzs\Administrator\Field;

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Form\Field\ListField;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\Database\DatabaseInterface;

class MuseumField extends ListField
{
    protected $type = 'Museum';

    protected function getOptions(): array
    {
        $db    = Factory::getContainer()->get(DatabaseInterface::class);
        $query = $db->createQuery()
            ->select($db->quoteName(['id', 'title', 'short_name', 'city']))
            ->from($db->quoteName('#__pzs_museums'))
            ->where($db->quoteName('state') . ' >= 0')
            ->order($db->quoteName('title') . ' ASC');

        $options = parent::getOptions();
        foreach ($db->setQuery($query)->loadObjectList() ?: [] as $row) {
            $suffix    = array_filter([$row->short_name, $row->city]);
            $label     = $row->title . ($suffix ? ' (' . implode(', ', $suffix) . ')' : '');
            $options[] = HTMLHelper::_('select.option', (int) $row->id, $label);
        }

        return $options;
    }
}
