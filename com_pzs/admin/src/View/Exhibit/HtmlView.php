<?php

namespace Pzs\Component\Pzs\Administrator\View\Exhibit;

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;

class HtmlView extends BaseHtmlView
{
    protected $form;
    protected $item;

    public function display($tpl = null): void
    {
        $this->form = $this->get('Form');
        $this->item = $this->get('Item');

        Factory::getApplication()->getInput()->set('hidemainmenu', true);

        $wa = $this->getDocument()->getWebAssetManager();
        $wa->useScript('keepalive')->useScript('form.validate');

        $isNew = empty($this->item->id);
        ToolbarHelper::title(Text::_($isNew ? 'COM_PZS_EXHIBIT_NEW' : 'COM_PZS_EXHIBIT_EDIT'), 'archive');
        ToolbarHelper::apply('exhibit.apply');
        ToolbarHelper::save('exhibit.save');
        ToolbarHelper::save2new('exhibit.save2new');
        ToolbarHelper::cancel('exhibit.cancel', $isNew ? 'JTOOLBAR_CANCEL' : 'JTOOLBAR_CLOSE');

        parent::display($tpl);
    }
}
