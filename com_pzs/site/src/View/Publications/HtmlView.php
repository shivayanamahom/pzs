<?php

namespace Pzs\Component\Pzs\Site\View\Publications;

\defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Router\Route;

class HtmlView extends BaseHtmlView
{
    protected $items = [];
    protected $state;
    protected $params;
    protected $pagination;
    protected $total = 0;
    protected $nextPageUrl = '';
    protected $filterOptions = [];
    protected $facets = [];

    public function display($tpl = null): void
    {
        $this->params        = ComponentHelper::getParams('com_pzs');
        $model               = $this->getModel();
        $this->state         = $model->getState();
        $this->items         = $model->getItems();
        $this->total         = $model->getTotal();
        $this->pagination    = $model->getPagination();
        $this->filterOptions = $model->getFilterOptions();
        $this->facets        = $model->getFacetCounts((int) $this->params->get('filter_cascade', 1) === 1);

        $limit = max(1, (int) $this->state->get('list.limit', 20));
        $start = max(0, (int) $this->state->get('list.start', 0));
        if (($start + \count($this->items)) < $this->total) {
            $query = [];
            if ((string) $this->state->get('filter.search', '') !== '') {
                $query['q'] = (string) $this->state->get('filter.search');
            }
            if ((string) $this->state->get('filter.year_from', '') !== '') {
                $query['from'] = (string) $this->state->get('filter.year_from');
            }
            if ((string) $this->state->get('filter.year_to', '') !== '') {
                $query['to'] = (string) $this->state->get('filter.year_to');
            }
            if ((int) $this->state->get('filter.has_pdf', 0) === 1) {
                $query['pdf'] = 1;
            }
            if ($authors = (array) $this->state->get('filter.authors', [])) {
                $query['author'] = $authors;
            }
            if ($types = (array) $this->state->get('filter.pub_types', [])) {
                $query['type'] = $types;
            }
            if ($cultures = (array) $this->state->get('filter.cultures', [])) {
                $query['culture'] = $cultures;
            }
            $query['start'] = $start + $limit;
            $base           = Route::_('index.php?option=com_pzs&view=publications', false);
            $sep            = str_contains($base, '?') ? '&' : '?';
            $this->nextPageUrl = $base . $sep . http_build_query($query);
        }

        $wa = $this->getDocument()->getWebAssetManager();
        $wa->getRegistry()->addExtensionRegistryFile('com_pzs');
        $wa->useStyle('com_pzs.site')
            ->useScript('bootstrap.dropdown')
            ->useScript('com_pzs.catalog.js');

        parent::display($tpl);
    }
}
