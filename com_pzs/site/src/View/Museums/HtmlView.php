<?php

namespace Pzs\Component\Pzs\Site\View\Museums;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;

class HtmlView extends BaseHtmlView
{
    protected $items = [];
    protected $storageSummary = [];

    public function display($tpl = null): void
    {
        $model                = $this->getModel();
        $this->items          = $model->getItems();
        $this->storageSummary = $model->getStorageSummary();

        $wa = $this->getDocument()->getWebAssetManager();
        $wa->getRegistry()->addExtensionRegistryFile('com_pzs');
        $wa->useStyle('com_pzs.site');

        parent::display($tpl);
    }
}
