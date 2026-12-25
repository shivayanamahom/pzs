<?php

namespace Pzs\Component\Pzs\Administrator\View\Museums;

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

        ToolbarHelper::title(Text::_('COM_PZS') . ': ' . Text::_('COM_PZS_MUSEUMS'), 'home');
        ToolbarHelper::addNew('museum.add');
        ToolbarHelper::publish('museums.publish', 'JTOOLBAR_PUBLISH', true);
        ToolbarHelper::unpublish('museums.unpublish', 'JTOOLBAR_UNPUBLISH', true);
        ToolbarHelper::deleteList('JGLOBAL_CONFIRM_DELETE', 'museums.delete');

        parent::display($tpl);
    }
}
