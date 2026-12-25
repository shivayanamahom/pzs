<?php

namespace Pzs\Component\Pzs\Administrator\Model;

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Form\Form;
use Joomla\CMS\MVC\Model\AdminModel;
use Joomla\CMS\Table\Table;
use Joomla\Database\ParameterType;
use Pzs\Component\Pzs\Administrator\Helper\TranslationHelper;

class ExhibitModel extends AdminModel
{
    public $typeAlias = 'com_pzs.exhibit';

    public function getTable($name = 'Exhibit', $prefix = 'Administrator', $options = []): Table
    {
        return parent::getTable($name, $prefix, $options);
    }

    public function getForm($data = [], $loadData = true): Form|false
    {
        return $this->loadForm('com_pzs.exhibit', 'exhibit', ['control' => 'jform', 'load_data' => $loadData]) ?: false;
    }

    protected function loadFormData(): mixed
    {
        $data = Factory::getApplication()->getUserState('com_pzs.edit.exhibit.data', []);
        if (empty($data)) {
            $data = $this->getItem();
        }

        return $data;
    }

    public function getItem($pk = null)
    {
        $item = parent::getItem($pk);
        if (!$item) {
            return $item;
        }

        if (\is_string($item->motifs ?? null)) {
            $item->motifs = json_decode($item->motifs, true) ?: [];
        }
        if (\is_string($item->casting_features ?? null)) {
            $item->casting_features = json_decode($item->casting_features, true) ?: [];
        }
        if (\is_string($item->extra_traits ?? null)) {
            $item->extra_traits = json_decode($item->extra_traits, true) ?: [];
        }
        if (\is_string($item->params ?? null)) {
            $item->params = json_decode($item->params, true) ?: [];
        }

        if (!empty($item->id)) {
            $db    = $this->getDatabase();
            $id    = (int) $item->id;
            $query = $db->createQuery()
                ->select($db->quoteName(['publication_id', 'pages_ref']))
                ->from($db->quoteName('#__pzs_exhibit_publications'))
                ->where($db->quoteName('exhibit_id') . ' = :id')
                ->bind(':id', $id, ParameterType::INTEGER);
            $item->publications = $db->setQuery($query)->loadAssocList() ?: [];
            $item->translations = TranslationHelper::loadForAdmin('exhibit', $id);
        } else {
            $item->publications = [];
            $item->translations = [];
        }

        return $item;
    }

    public function save($data): bool
    {
        $publications = $data['publications'] ?? [];
        unset($data['publications']);

        if (!isset($data['motifs'])) {
            $data['motifs'] = [];
        }
        if (!isset($data['casting_features'])) {
            $data['casting_features'] = [];
        }
        if (!isset($data['extra_traits'])) {
            $data['extra_traits'] = [];
        }

        if (!parent::save($data)) {
            return false;
        }

        $id = (int) $this->getState($this->getName() . '.id');
        if ($id > 0) {
            $db = $this->getDatabase();
            $del = $db->createQuery()
                ->delete($db->quoteName('#__pzs_exhibit_publications'))
                ->where($db->quoteName('exhibit_id') . ' = :id')
                ->bind(':id', $id, ParameterType::INTEGER);
            $db->setQuery($del)->execute();

            $seen = [];
            foreach ((array) $publications as $row) {
                $pubId = (int) ($row['publication_id'] ?? 0);
                if ($pubId <= 0 || isset($seen[$pubId])) {
                    continue;
                }
                $seen[$pubId] = true;
                $obj = (object) [
                    'exhibit_id'     => $id,
                    'publication_id' => $pubId,
                    'pages_ref'      => trim((string) ($row['pages_ref'] ?? '')),
                ];
                $db->insertObject('#__pzs_exhibit_publications', $obj);
            }

            $translations = Factory::getApplication()->getInput()->post->get('pzs_translations', [], 'raw');
            if (\is_array($translations) && $translations) {
                TranslationHelper::saveFromAdmin('exhibit', $id, $translations);
            }
        }

        return true;
    }
}
