<?php

namespace Pzs\Component\Pzs\Administrator\View\Exhibits;

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;

class HtmlView extends BaseHtmlView
{
    protected $items;
    protected $pagination;
    protected $state;
    public $filterForm;
    public $activeFilters;

    public function display($tpl = null): void
    {
        $this->items         = $this->get('Items');
        $this->pagination    = $this->get('Pagination');
        $this->state         = $this->get('State');
        $this->filterForm    = $this->get('FilterForm');
        $this->activeFilters = $this->get('ActiveFilters');

        $this->addToolbar();
        parent::display($tpl);
    }

    protected function addToolbar(): void
    {
        ToolbarHelper::title(Text::_('COM_PZS') . ': ' . Text::_('COM_PZS_EXHIBITS'), 'archive');
        ToolbarHelper::addNew('exhibit.add');
        ToolbarHelper::publish('exhibits.publish', 'JTOOLBAR_PUBLISH', true);
        ToolbarHelper::unpublish('exhibits.unpublish', 'JTOOLBAR_UNPUBLISH', true);
        ToolbarHelper::deleteList('JGLOBAL_CONFIRM_DELETE', 'exhibits.delete');
        ToolbarHelper::preferences('com_pzs');
    }
}
