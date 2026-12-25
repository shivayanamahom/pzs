<?php

namespace Pzs\Component\Pzs\Administrator\Model;

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Form\Form;
use Joomla\CMS\MVC\Model\AdminModel;
use Joomla\CMS\Table\Table;
use Joomla\Database\ParameterType;
use Pzs\Component\Pzs\Administrator\Helper\TranslationHelper;

class CultureModel extends AdminModel
{
    public $typeAlias = 'com_pzs.culture';

    public function getTable($name = 'Culture', $prefix = 'Administrator', $options = []): Table
    {
        return parent::getTable($name, $prefix, $options);
    }

    public function getForm($data = [], $loadData = true): Form|false
    {
        return $this->loadForm('com_pzs.culture', 'culture', ['control' => 'jform', 'load_data' => $loadData]) ?: false;
    }

    protected function loadFormData(): mixed
    {
        return Factory::getApplication()->getUserState('com_pzs.edit.culture.data', []) ?: $this->getItem();
    }

    public function getItem($pk = null)
    {
        $item = parent::getItem($pk);
        if ($item) {
            $id = (int) ($item->id ?? 0);
            $item->translations = $id > 0 ? TranslationHelper::loadForAdmin('culture', $id) : [];
            if ($id > 0) {
                $db = $this->getDatabase();
                $q  = $db->createQuery()
                    ->select($db->quoteName('article_id'))
                    ->from($db->quoteName('#__pzs_culture_articles'))
                    ->where($db->quoteName('culture_id') . ' = :cid')
                    ->bind(':cid', $id, ParameterType::INTEGER);
                $item->article_ids = array_map('intval', $db->setQuery($q)->loadColumn() ?: []);
            } else {
                $item->article_ids = [];
            }
        }

        return $item;
    }

    public function save($data): bool
    {
        $articleIds = isset($data['article_ids']) && \is_array($data['article_ids'])
            ? array_values(array_unique(array_filter(array_map('intval', $data['article_ids']), static fn (int $v): bool => $v > 0)))
            : [];
        unset($data['article_ids']);

        if (!parent::save($data)) {
            return false;
        }

        $id = (int) $this->getState($this->getName() . '.id');
        if ($id > 0) {
            $db = $this->getDatabase();
            $db->setQuery(
                $db->createQuery()
                    ->delete($db->quoteName('#__pzs_culture_articles'))
                    ->where($db->quoteName('culture_id') . ' = :cid')
                    ->bind(':cid', $id, ParameterType::INTEGER)
            )->execute();

            foreach ($articleIds as $aid) {
                $db->insertObject('#__pzs_culture_articles', (object) [
                    'culture_id' => $id,
                    'article_id' => $aid,
                ]);
            }

            $translations = Factory::getApplication()->getInput()->post->get('pzs_translations', [], 'raw');
            if (\is_array($translations) && $translations) {
                TranslationHelper::saveFromAdmin('culture', $id, $translations);
            }
        }

        return true;
    }
}
