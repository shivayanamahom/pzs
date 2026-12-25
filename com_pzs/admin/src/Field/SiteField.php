<?php

namespace Pzs\Component\Pzs\Administrator\Field;

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Form\Field\ListField;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\Database\DatabaseInterface;

class SiteField extends ListField
{
    protected $type = 'Site';

    protected function getOptions(): array
    {
        $db    = Factory::getContainer()->get(DatabaseInterface::class);
        $query = $db->createQuery()
            ->select($db->quoteName(['id', 'title', 'district', 'river_basin']))
            ->from($db->quoteName('#__pzs_sites'))
            ->where($db->quoteName('state') . ' >= 0')
            ->order($db->quoteName('title') . ' ASC');

        $options = parent::getOptions();
        foreach ($db->setQuery($query)->loadObjectList() ?: [] as $row) {
            $meta      = array_filter([$row->district, $row->river_basin]);
            $label     = $row->title . ($meta ? ' — ' . implode(', ', $meta) : '');
            $options[] = HTMLHelper::_('select.option', (int) $row->id, $label);
        }

        return $options;
    }
}
