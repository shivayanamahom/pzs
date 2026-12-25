<?php

namespace Pzs\Component\Pzs\Site\View\Publications;

\defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;

class HtmlView extends BaseHtmlView
{
    protected $items = [];
    protected $state;
    protected $params;
    protected $filterOptions = [];
    protected $facets = [];

    public function display($tpl = null): void
    {
        $this->params        = ComponentHelper::getParams('com_pzs');
        $model               = $this->getModel();
        $this->state         = $model->getState();
        $this->items         = $model->getItems();
        $this->filterOptions = $model->getFilterOptions();
        $this->facets        = $model->getFacetCounts((int) $this->params->get('filter_cascade', 1) === 1);

        $wa = $this->getDocument()->getWebAssetManager();
        $wa->getRegistry()->addExtensionRegistryFile('com_pzs');
        $wa->useStyle('com_pzs.site')
            ->useScript('bootstrap.dropdown')
            ->useScript('com_pzs.catalog.js');

        parent::display($tpl);
    }
}
