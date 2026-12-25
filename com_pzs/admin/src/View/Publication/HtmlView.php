<?php

namespace Pzs\Component\Pzs\Administrator\View\Publication;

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
        $this->getDocument()->getWebAssetManager()->useScript('keepalive')->useScript('form.validate');

        $isNew = empty($this->item->id);
        ToolbarHelper::title(Text::_($isNew ? 'COM_PZS_PUBLICATION_NEW' : 'COM_PZS_PUBLICATION_EDIT'), 'book');
        ToolbarHelper::apply('publication.apply');
        ToolbarHelper::save('publication.save');
        ToolbarHelper::cancel('publication.cancel', $isNew ? 'JTOOLBAR_CANCEL' : 'JTOOLBAR_CLOSE');

        parent::display($tpl);
    }
}
