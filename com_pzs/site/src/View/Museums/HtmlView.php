<?php

namespace Pzs\Component\Pzs\Site\View\Museums;

\defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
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

        $params  = ComponentHelper::getParams('com_pzs');
        $langTag = Factory::getApplication()->getLanguage()->getTag();
        $ymLang  = str_starts_with(strtolower($langTag), 'en') ? 'en_US' : 'ru_RU';
        $apiKey  = trim((string) $params->get('yandex_api_key', ''));
        $ymUrl   = 'https://api-maps.yandex.ru/2.1/?lang=' . $ymLang . ($apiKey !== '' ? '&apikey=' . rawurlencode($apiKey) : '');

        $wa = $this->getDocument()->getWebAssetManager();
        $wa->getRegistry()->addExtensionRegistryFile('com_pzs');
        $wa->registerAndUseScript('com_pzs.ymaps', $ymUrl, [], ['defer' => true]);
        $wa->useScript('bootstrap.modal')
            ->useStyle('com_pzs.site');

        parent::display($tpl);
    }
}
