<?php

namespace Pzs\Plugin\Finder\Pzs\Extension;

\defined('_JEXEC') or die;

use Joomla\CMS\Event\Finder as FinderEvent;
use Joomla\Component\Finder\Administrator\Indexer\Adapter;
use Joomla\Component\Finder\Administrator\Indexer\Indexer;
use Joomla\Component\Finder\Administrator\Indexer\Result;
use Joomla\Database\DatabaseAwareTrait;
use Joomla\Database\QueryInterface;
use Joomla\Event\SubscriberInterface;

final class Pzs extends Adapter implements SubscriberInterface
{
    use DatabaseAwareTrait;

    protected $autoloadLanguage = true;
    protected $context          = 'Pzs';
    protected $extension        = 'com_pzs';
    protected $layout           = 'exhibit';
    protected $type_title       = 'Экспонат';
    protected $table            = '#__pzs_exhibits';
    protected $state_field      = 'state';

    public static function getSubscribedEvents(): array
    {
        return array_merge(parent::getSubscribedEvents(), [
            'onFinderChangeState' => 'onFinderChangeState',
            'onFinderAfterDelete' => 'onFinderAfterDelete',
            'onFinderAfterSave'   => 'onFinderAfterSave',
        ]);
    }

    protected function setup(): bool
    {
        return true;
    }

    public function onFinderAfterDelete(FinderEvent\AfterDeleteEvent $event): void
    {
        $context = $event->getContext();
        $table   = $event->getItem();

        if ($context === 'com_pzs.exhibit') {
            $id = (int) $table->id;
        } elseif ($context === 'com_finder.index') {
            $id = (int) $table->link_id;
        } else {
            return;
        }

        $this->remove($id);
    }

    public function onFinderAfterSave(FinderEvent\AfterSaveEvent $event): void
    {
        if ($event->getContext() !== 'com_pzs.exhibit') {
            return;
        }

        $row = $event->getItem();
        if (!empty($row->id)) {
            $this->reindex((int) $row->id);
        }
    }

    public function onFinderChangeState(FinderEvent\AfterChangeStateEvent $event): void
    {
        if ($event->getContext() === 'com_pzs.exhibit') {
            $this->itemStateChange($event->getPks(), $event->getValue());
        }
    }

    protected function index(Result $item): void
    {
        $item->setLanguage();
        $item->context = 'com_pzs.exhibit';
        $item->url     = $this->getUrl($item->id, $this->extension, $this->layout);
        $item->route   = 'index.php?option=com_pzs&view=exhibit&id=' . (int) $item->id . ':' . $item->alias;
        $item->summary = trim(strip_tags((string) $item->introtext));
        $item->body    = trim(strip_tags(implode(' ', array_filter([
            $item->catalog_code,
            $item->alt_names,
            $item->dating_label,
            $item->culture_title,
            $item->site_title,
            $item->site_district,
            $item->site_basin,
            $item->museum_title,
            $item->inventory_number,
            $item->material,
            $item->technique,
            $item->fulltext,
        ]))));

        $item->addInstruction(Indexer::META_CONTEXT, 'catalog_code');
        $item->addInstruction(Indexer::META_CONTEXT, 'inventory_number');
        $item->addInstruction(Indexer::META_CONTEXT, 'culture_title');
        $item->addInstruction(Indexer::META_CONTEXT, 'site_title');

        $item->addTaxonomy('Type', 'Экспонат');
        if (!empty($item->culture_title)) {
            $item->addTaxonomy('Culture', $item->culture_title);
        }
        if (!empty($item->site_title)) {
            $item->addTaxonomy('Site', $item->site_title);
        }
        $item->addTaxonomy('Language', $item->language);

        $this->indexer->index($item);
    }

    protected function getListQuery($query = null): QueryInterface
    {
        $db    = $this->getDatabase();
        $query = $query instanceof QueryInterface ? $query : $db->createQuery();

        $query->select([
            'a.id', 'a.title', 'a.alias', 'a.catalog_code', 'a.alt_names',
            'a.introtext', 'a.fulltext', 'a.dating_label', 'a.material',
            'a.technique', 'a.inventory_number', 'a.state', 'a.access',
            'a.language', 'a.created AS start_date', 'a.ordering',
            'c.title AS culture_title',
            's.title AS site_title',
            's.district AS site_district',
            's.river_basin AS site_basin',
            'm.title AS museum_title',
        ])
            ->from($db->quoteName('#__pzs_exhibits', 'a'))
            ->leftJoin($db->quoteName('#__pzs_cultures', 'c') . ' ON c.id = a.culture_id')
            ->leftJoin($db->quoteName('#__pzs_sites', 's') . ' ON s.id = a.site_id')
            ->leftJoin($db->quoteName('#__pzs_museums', 'm') . ' ON m.id = a.museum_id');

        return $query;
    }
}
