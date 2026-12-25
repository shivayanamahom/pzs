<?php

namespace Pzs\Component\Pzs\Administrator\View\Landings;

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;

class HtmlView extends BaseHtmlView
{
    protected $items;
    protected $pagination;

    public function display($tpl = null): void
    {
        $this->items      = $this->get('Items');
        $this->pagination = $this->get('Pagination');

        ToolbarHelper::title(Text::_('COM_PZS') . ': ' . Text::_('COM_PZS_LANDINGS'), 'tags');
        ToolbarHelper::addNew('landing.add');
        ToolbarHelper::publish('landings.publish', 'JTOOLBAR_PUBLISH', true);
        ToolbarHelper::unpublish('landings.unpublish', 'JTOOLBAR_UNPUBLISH', true);
        ToolbarHelper::deleteList('JGLOBAL_CONFIRM_DELETE', 'landings.delete');
        ToolbarHelper::preferences('com_pzs');

        parent::display($tpl);
    }
}
