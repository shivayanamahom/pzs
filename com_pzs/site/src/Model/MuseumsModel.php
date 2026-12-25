<?php

namespace Pzs\Component\Pzs\Site\Model;

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\ListModel;
use Joomla\Database\QueryInterface;
use Pzs\Component\Pzs\Administrator\Helper\TranslationHelper;
use Pzs\Component\Pzs\Site\Helper\DictionaryHelper;

class MuseumsModel extends ListModel
{
    protected function getListQuery(): QueryInterface
    {
        $db      = $this->getDatabase();
        $langTag = Factory::getApplication()->getLanguage()->getTag();

        return $db->createQuery()
            ->select([
                'a.*',
                '(SELECT COUNT(*) FROM ' . $db->quoteName('#__pzs_exhibits', 'e') . ' WHERE e.museum_id = a.id AND e.state = 1) AS exhibits_count',
            ])
            ->from($db->quoteName('#__pzs_museums', 'a'))
            ->where("a.state = 1 AND (a.language = '*' OR a.language = :lang)")
            ->bind(':lang', $langTag)
            ->order('exhibits_count DESC, a.ordering ASC, a.title ASC');
    }

    public function getItems()
    {
        $this->setState('list.limit', 100);
        $items = parent::getItems() ?: [];
        TranslationHelper::applyToList('museum', $items);

        if (!$items) {
            return [];
        }

        $db  = $this->getDatabase();
        $ids = array_map(static fn ($m) => (int) $m->id, $items);

        $rows = $db->setQuery(
            $db->createQuery()
                ->select('id, museum_id, title, alias, catalog_code, main_image, gallery')
                ->from($db->quoteName('#__pzs_exhibits'))
                ->where('state = 1')
                ->whereIn('museum_id', $ids)
                ->order('featured DESC, id DESC')
        )->loadObjectList() ?: [];

        $byMuseum = [];
        foreach ($rows as $r) {
            $mid = (int) $r->museum_id;
            if (!isset($byMuseum[$mid])) {
                $byMuseum[$mid] = [];
            }
            if (\count($byMuseum[$mid]) < 4) {
                $t              = DictionaryHelper::getTeaserImage($r);
                $r->teaser_path = $t['path'];
                $byMuseum[$mid][] = $r;
            }
        }

        foreach ($items as $m) {
            $m->sample_exhibits = $byMuseum[(int) $m->id] ?? [];
        }

        return $items;
    }

    public function getStorageSummary(): array
    {
        $db = $this->getDatabase();
        $rows = $db->setQuery(
            $db->createQuery()
                ->select('storage_type, COUNT(*) AS cnt')
                ->from($db->quoteName('#__pzs_exhibits'))
                ->where('state = 1')
                ->group('storage_type')
        )->loadObjectList() ?: [];

        $out = [];
        foreach ($rows as $r) {
            $out[(string) $r->storage_type] = (int) $r->cnt;
        }

        return $out;
    }
}
