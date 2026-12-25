<?php

namespace Pzs\Component\Pzs\Site\View\Exhibits;

\defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;

class HtmlView extends BaseHtmlView
{
    protected $items;
    protected $pagination;
    protected $state;
    protected $filterOptions;
    protected $params;
    protected $menuParams;
    protected $facets = [];
    protected $nextPageUrl = '';
    protected $landing = null;
    protected $landings = [];
    protected $baseUrl = '';
    protected $iconography = [];

    public function display($tpl = null): void
    {
        $this->params = ComponentHelper::getParams('com_pzs');

        if ($this->getLayout() === 'iconography' && !$this->landing) {
            $this->iconography = $this->getModel()->getIconographyData();
            $wa                = $this->getDocument()->getWebAssetManager();
            $wa->getRegistry()->addExtensionRegistryFile('com_pzs');
            $wa->useStyle('com_pzs.site');

            parent::display($tpl);

            return;
        }

        $this->items         = $this->get('Items');
        $this->pagination    = $this->get('Pagination');
        $this->state         = $this->get('State');
        $this->filterOptions = $this->get('FilterOptions');

        $app    = Factory::getApplication();
        $active = $app->getMenu()->getActive();
        $this->menuParams = $active ? $active->getParams() : $this->params;

        if ((int) $this->params->get('catalog_show_landings', 1) === 1) {
            $this->landings = $this->getModel()->getCatalogLandings();
        }

        // Базовый чистый URL (каталог или посадочная страница)
        $baseRoute     = $this->landing
            ? 'index.php?option=com_pzs&view=landing&id=' . (int) $this->landing->id . ':' . $this->landing->alias
            : 'index.php?option=com_pzs&view=exhibits';
        $this->baseUrl = Route::_($baseRoute, false);

        // Пробрасываем все активные фильтры в ссылки пагинации (и для обычной, и для AJAX)
        $filterUrlMap = [
            'q'          => (string) $this->state->get('filter.search', ''),
            'culture'    => (array) $this->state->get('filter.culture_ids', []),
            'catid'      => (array) $this->state->get('filter.catids', []),
            'site'       => (array) $this->state->get('filter.site_ids', []),
            'basin'      => (array) $this->state->get('filter.river_basins', []),
            'museum'     => (array) $this->state->get('filter.museum_ids', []),
            'storage'    => (array) $this->state->get('filter.storage_types', []),
            'lizard'     => (array) $this->state->get('filter.lizard_directions', []),
            'profile'    => (array) $this->state->get('filter.profile_directions', []),
            'border'     => (array) $this->state->get('filter.border_types', []),
            'motif'      => (array) $this->state->get('filter.motifs', []),
            'chest_face' => (int) $this->state->get('filter.has_chest_face', 0) === 1 ? 1 : '',
            'wings'      => (int) $this->state->get('filter.has_wings', 0) === 1 ? 1 : '',
            'from'       => (string) $this->state->get('filter.date_from', ''),
            'to'         => (string) $this->state->get('filter.date_to', ''),
        ];

        $activeQuery = [];
        foreach ($filterUrlMap as $key => $val) {
            if ($val !== '' && $val !== []) {
                $this->pagination->setAdditionalUrlParam($key, $val);
                $activeQuery[$key] = $val;
            }
        }

        $nextStart = (int) $this->pagination->limitstart + (int) $this->pagination->limit;
        if ($nextStart < (int) $this->pagination->total) {
            $nextQuery          = $activeQuery;
            $nextQuery['start'] = $nextStart;
            $nextQuery['limit'] = (int) $this->state->get('list.page_size', 24);
            $this->nextPageUrl  = Route::_($baseRoute . '&' . http_build_query($nextQuery), false);
        }

        // SEO: мета-теги посадочной, крошки, canonical и noindex для произвольных GET-фильтров
        $doc          = $this->getDocument();
        $canonicalAbs = rtrim(Uri::root(), '/') . '/' . ltrim($this->baseUrl, '/');
        $doc->addHeadLink($canonicalAbs, 'canonical');

        if ($this->landing) {
            $doc->setTitle($this->landing->metatitle ?: $this->landing->title);
            if (!empty($this->landing->metadesc)) {
                $doc->setDescription((string) $this->landing->metadesc);
            }
            if (!empty($this->landing->metakey)) {
                $doc->setMetaData('keywords', (string) $this->landing->metakey);
            }
            $app->getPathway()->addItem($this->landing->title);
        } elseif (!empty($activeQuery)) {
            $catFilter  = (array) ($filterUrlMap['catid'] ?? []);
            $cultFilter = (array) ($filterUrlMap['culture'] ?? []);
            $siteFilter = (array) ($filterUrlMap['site'] ?? []);
            $subParts   = [];
            $findOptionTitle = static function (array $items, int $targetId): string {
                foreach ($items as $it) {
                    $itId    = is_array($it) ? (int) ($it['id'] ?? 0) : (int) ($it->id ?? 0);
                    $itTitle = is_array($it) ? (string) ($it['title'] ?? '') : (string) ($it->title ?? '');
                    if ($itId === $targetId && $itTitle !== '') {
                        return $itTitle;
                    }
                }

                return '';
            };
            if (\count($catFilter) === 1 && !empty($this->filterOptions['categories'])) {
                $t = $findOptionTitle((array) $this->filterOptions['categories'], (int) $catFilter[0]);
                if ($t !== '') {
                    $subParts[] = $t;
                }
            }
            if (\count($cultFilter) === 1 && !empty($this->filterOptions['cultures'])) {
                $t = $findOptionTitle((array) $this->filterOptions['cultures'], (int) $cultFilter[0]);
                if ($t !== '') {
                    $subParts[] = $t;
                }
            }
            if (\count($siteFilter) === 1 && !empty($this->filterOptions['sites'])) {
                $t = $findOptionTitle((array) $this->filterOptions['sites'], (int) $siteFilter[0]);
                if ($t !== '') {
                    $subParts[] = $t;
                }
            }
            if ($subParts !== []) {
                $baseMenuTitle = $this->menuParams ? (string) $this->menuParams->get('page_title', '') : '';
                $baseTitle     = $baseMenuTitle !== '' ? $baseMenuTitle : ($doc->getTitle() ?: 'Каталог');
                $doc->setTitle(implode(' · ', $subParts) . ' — ' . $baseTitle);
            }
        }

        if (!empty($activeQuery)) {
            $doc->setMetaData('robots', 'noindex, follow');
        }

        $showCounts = (int) $this->params->get('filter_show_counts', 1) === 1;
        $cascade    = (int) $this->params->get('filter_cascade', 1) === 1;
        if ($showCounts || $cascade) {
            $this->facets = $this->getModel()->getFacetCounts($cascade);
        }

        $wa = $doc->getWebAssetManager();
        $wa->getRegistry()->addExtensionRegistryFile('com_pzs');
        if ($wa->assetExists('preset', 'wtfancybox')) {
            $wa->usePreset('wtfancybox');
        }
        $wa->useScript('bootstrap.dropdown')
            ->useStyle('com_pzs.site')
            ->useScript('com_pzs.catalog.js');
        if ((int) $this->params->get('catalog_show_compare', 1) === 1) {
            $wa->useScript('com_pzs.compare.js');
        }

        parent::display($tpl);
    }
}
