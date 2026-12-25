<?php

namespace Pzs\Component\Pzs\Administrator\Model;

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Form\Form;
use Joomla\CMS\MVC\Model\AdminModel;
use Joomla\CMS\Table\Table;
use Pzs\Component\Pzs\Administrator\Helper\TranslationHelper;

class LandingModel extends AdminModel
{
    public $typeAlias = 'com_pzs.landing';

    private const RULE_FIELDS = [
        'culture', 'catid', 'motif', 'lizard', 'profile', 'border',
        'site', 'museum', 'storage', 'basin', 'from', 'to', 'chest_face', 'wings',
    ];

    public function getTable($name = 'Landing', $prefix = 'Administrator', $options = []): Table
    {
        return parent::getTable($name, $prefix, $options);
    }

    public function getForm($data = [], $loadData = true): Form|false
    {
        return $this->loadForm('com_pzs.landing', 'landing', ['control' => 'jform', 'load_data' => $loadData]) ?: false;
    }

    protected function loadFormData(): mixed
    {
        return Factory::getApplication()->getUserState('com_pzs.edit.landing.data', []) ?: $this->getItem();
    }

    public function getItem($pk = null)
    {
        $item = parent::getItem($pk);
        if ($item) {
            $rules = json_decode((string) ($item->filter_rules ?? '{}'), true);
            $rules = \is_array($rules) ? $rules : [];
            foreach (self::RULE_FIELDS as $key) {
                $prop        = 'rule_' . $key;
                $item->$prop = $rules[$key] ?? (\in_array($key, ['from', 'to'], true) ? '' : (\in_array($key, ['chest_face', 'wings'], true) ? 0 : []));
            }
            $item->translations = !empty($item->id) ? TranslationHelper::loadForAdmin('landing', (int) $item->id) : [];
        }

        return $item;
    }

    public function save($data): bool
    {
        $rules = [];
        foreach (self::RULE_FIELDS as $key) {
            $prop = 'rule_' . $key;
            if (!array_key_exists($prop, $data)) {
                continue;
            }
            $val = $data[$prop];
            unset($data[$prop]);

            if (\in_array($key, ['culture', 'catid', 'site', 'museum'], true)) {
                $arr = array_values(array_unique(array_filter(array_map('intval', (array) $val), static fn (int $v): bool => $v > 0)));
                if ($arr) {
                    $rules[$key] = $arr;
                }
            } elseif (\in_array($key, ['chest_face', 'wings'], true)) {
                if ((int) $val === 1) {
                    $rules[$key] = 1;
                }
            } elseif (\in_array($key, ['from', 'to'], true)) {
                $s = trim((string) $val);
                if ($s !== '' && is_numeric($s)) {
                    $rules[$key] = (int) $s;
                }
            } else {
                $arr = array_values(array_unique(array_filter(array_map('trim', (array) $val), static fn (string $v): bool => $v !== '')));
                if ($arr) {
                    $rules[$key] = $arr;
                }
            }
        }

        $data['filter_rules'] = json_encode($rules, JSON_UNESCAPED_UNICODE);

        if (!parent::save($data)) {
            return false;
        }

        $id           = (int) $this->getState($this->getName() . '.id');
        $translations = Factory::getApplication()->getInput()->post->get('pzs_translations', [], 'raw');
        if ($id > 0 && \is_array($translations) && $translations) {
            TranslationHelper::saveFromAdmin('landing', $id, $translations);
        }

        return true;
    }
}
