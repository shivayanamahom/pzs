<?php

namespace Pzs\Component\Pzs\Administrator\Model;

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Form\Form;
use Joomla\CMS\MVC\Model\AdminModel;
use Joomla\CMS\Table\Table;
use Pzs\Component\Pzs\Administrator\Helper\TranslationHelper;

class MuseumModel extends AdminModel
{
    public $typeAlias = 'com_pzs.museum';

    public function getTable($name = 'Museum', $prefix = 'Administrator', $options = []): Table
    {
        return parent::getTable($name, $prefix, $options);
    }

    public function getForm($data = [], $loadData = true): Form|false
    {
        return $this->loadForm('com_pzs.museum', 'museum', ['control' => 'jform', 'load_data' => $loadData]) ?: false;
    }

    protected function loadFormData(): mixed
    {
        return Factory::getApplication()->getUserState('com_pzs.edit.museum.data', []) ?: $this->getItem();
    }

    public function getItem($pk = null)
    {
        $item = parent::getItem($pk);
        if ($item) {
            $item->translations = !empty($item->id) ? TranslationHelper::loadForAdmin('museum', (int) $item->id) : [];
        }

        return $item;
    }

    public function save($data): bool
    {
        if (!parent::save($data)) {
            return false;
        }

        $id           = (int) $this->getState($this->getName() . '.id');
        $translations = Factory::getApplication()->getInput()->post->get('pzs_translations', [], 'raw');
        if ($id > 0 && \is_array($translations) && $translations) {
            TranslationHelper::saveFromAdmin('museum', $id, $translations);
        }

        return true;
    }
}
