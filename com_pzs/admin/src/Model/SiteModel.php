<?php

namespace Pzs\Component\Pzs\Administrator\Model;

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Form\Form;
use Joomla\CMS\MVC\Model\AdminModel;
use Joomla\CMS\Table\Table;
use Pzs\Component\Pzs\Administrator\Helper\TranslationHelper;

class SiteModel extends AdminModel
{
    public $typeAlias = 'com_pzs.site';

    public function getTable($name = 'Site', $prefix = 'Administrator', $options = []): Table
    {
        return parent::getTable($name, $prefix, $options);
    }

    public function getForm($data = [], $loadData = true): Form|false
    {
        return $this->loadForm('com_pzs.site', 'site', ['control' => 'jform', 'load_data' => $loadData]) ?: false;
    }

    protected function loadFormData(): mixed
    {
        return Factory::getApplication()->getUserState('com_pzs.edit.site.data', []) ?: $this->getItem();
    }

    public function getItem($pk = null)
    {
        $item = parent::getItem($pk);
        if ($item) {
            $item->translations = !empty($item->id) ? TranslationHelper::loadForAdmin('site', (int) $item->id) : [];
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
            TranslationHelper::saveFromAdmin('site', $id, $translations);
        }

        return true;
    }
}
