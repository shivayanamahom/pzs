<?php

namespace Pzs\Component\Pzs\Site\View\Map;

\defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;

class HtmlView extends BaseHtmlView
{
    protected $state;
    protected $filterOptions;
    protected $geoJson;
    protected $params;

    public function display($tpl = null): void
    {
        $this->state         = $this->get('State');
        $this->filterOptions = $this->get('FilterOptions');
        $this->geoJson       = $this->get('GeoJson');
        $this->params        = ComponentHelper::getParams('com_pzs');

        $langTag = Factory::getApplication()->getLanguage()->getTag();
        $ymLang  = str_starts_with(strtolower($langTag), 'en') ? 'en_US' : 'ru_RU';
        $apiKey  = trim((string) $this->params->get('yandex_api_key', ''));
        $ymUrl   = 'https://api-maps.yandex.ru/2.1/?lang=' . $ymLang . ($apiKey !== '' ? '&apikey=' . rawurlencode($apiKey) : '');

        $wa = $this->getDocument()->getWebAssetManager();
        $wa->getRegistry()->addExtensionRegistryFile('com_pzs');
        if ($wa->assetExists('preset', 'wtfancybox')) {
            $wa->usePreset('wtfancybox');
        }
        $wa->registerAndUseScript('com_pzs.ymaps', $ymUrl, [], ['defer' => true]);
        $wa->useScript('bootstrap.dropdown')
            ->useStyle('com_pzs.site')
            ->useScript('com_pzs.map.js');
        if ((int) $this->params->get('catalog_show_compare', 1) === 1) {
            $wa->useScript('com_pzs.compare.js');
        }

        parent::display($tpl);
    }
}
