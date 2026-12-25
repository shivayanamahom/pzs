<?php

namespace Pzs\Component\Pzs\Site\View\Culture;

\defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;

class HtmlView extends BaseHtmlView
{
    protected $item;
    protected $allCultures = [];
    protected $params;

    public function display($tpl = null): void
    {
        $model             = $this->getModel();
        $this->item        = $model->getItem();
        $this->allCultures = $model->getAllCultures();
        $this->params      = ComponentHelper::getParams('com_pzs');

        if (!$this->item) {
            throw new \RuntimeException('Культура не найдена', 404);
        }

        $app = Factory::getApplication();
        $doc = $this->getDocument();
        $doc->setTitle(!empty($this->item->metatitle)
            ? (string) $this->item->metatitle
            : $this->item->title . ($this->item->dating_label ? ' (' . $this->item->dating_label . ')' : ''));
        if (!empty($this->item->metadesc)) {
            $doc->setDescription((string) $this->item->metadesc);
        } elseif (!empty($this->item->summary)) {
            $doc->setDescription(strip_tags((string) $this->item->summary));
        }
        if (!empty($this->item->metakey)) {
            $doc->setMetaData('keywords', (string) $this->item->metakey);
        }

        $canonUrl = rtrim(Uri::root(), '/') . '/' . ltrim(Route::_('index.php?option=com_pzs&view=culture&id=' . (int) $this->item->id . ':' . $this->item->alias, false), '/');
        $doc->addHeadLink($canonUrl, 'canonical');
        $app->getPathway()->addItem($this->item->title);

        $wa = $doc->getWebAssetManager();
        $wa->getRegistry()->addExtensionRegistryFile('com_pzs');
        if ($wa->assetExists('preset', 'wtfancybox')) {
            $wa->usePreset('wtfancybox');
        }
        $wa->useStyle('com_pzs.site');
        if ((int) $this->params->get('catalog_show_compare', 1) === 1) {
            $wa->useScript('com_pzs.compare.js');
        }

        // Яндекс.Карта ареала культуры
        $hasPoints = false;
        foreach ($this->item->sites as $s) {
            if ($s->lat !== null && $s->lng !== null) {
                $hasPoints = true;
                break;
            }
        }
        if ($hasPoints) {
            $langTag = $app->getLanguage()->getTag();
            $ymLang  = str_starts_with(strtolower($langTag), 'en') ? 'en_US' : 'ru_RU';
            $apiKey  = trim((string) $this->params->get('yandex_api_key', ''));
            $ymUrl   = 'https://api-maps.yandex.ru/2.1/?lang=' . $ymLang . ($apiKey !== '' ? '&apikey=' . rawurlencode($apiKey) : '');
            $wa->registerAndUseScript('com_pzs.ymaps', $ymUrl, [], ['defer' => true]);
        }

        parent::display($tpl);
    }
}
