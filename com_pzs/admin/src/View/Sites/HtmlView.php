<?php

namespace Pzs\Component\Pzs\Administrator\View\Sites;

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

        ToolbarHelper::title(Text::_('COM_PZS') . ': ' . Text::_('COM_PZS_SITES'), 'location');
        ToolbarHelper::addNew('site.add');
        ToolbarHelper::publish('sites.publish', 'JTOOLBAR_PUBLISH', true);
        ToolbarHelper::unpublish('sites.unpublish', 'JTOOLBAR_UNPUBLISH', true);
        ToolbarHelper::deleteList('JGLOBAL_CONFIRM_DELETE', 'sites.delete');

        parent::display($tpl);
    }
}
