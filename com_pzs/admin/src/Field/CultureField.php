<?php

namespace Pzs\Component\Pzs\Administrator\Field;

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Form\Field\ListField;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\Database\DatabaseInterface;

class CultureField extends ListField
{
    protected $type = 'Culture';

    protected function getOptions(): array
    {
        $db    = Factory::getContainer()->get(DatabaseInterface::class);
        $query = $db->createQuery()
            ->select($db->quoteName(['id', 'title', 'dating_label']))
            ->from($db->quoteName('#__pzs_cultures'))
            ->where($db->quoteName('state') . ' >= 0')
            ->order($db->quoteName('ordering') . ' ASC, ' . $db->quoteName('title') . ' ASC');

        $options = parent::getOptions();
        foreach ($db->setQuery($query)->loadObjectList() ?: [] as $row) {
            $label     = $row->title . ($row->dating_label ? ' (' . $row->dating_label . ')' : '');
            $options[] = HTMLHelper::_('select.option', (int) $row->id, $label);
        }

        return $options;
    }
}
