<?php

namespace Pzs\Component\Pzs\Site\View\Exhibit;

\defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;

class HtmlView extends BaseHtmlView
{
    protected $item;
    protected $params;

    public function display($tpl = null): void
    {
        $this->item   = $this->get('Item');
        $this->params = ComponentHelper::getParams('com_pzs');

        if (!$this->item) {
            throw new \RuntimeException('Экспонат не найден', 404);
        }

        $doc   = $this->getDocument();
        $codes = array_filter([
            trim((string) ($this->item->catalog_code ?? '')),
            trim((string) ($this->item->inventory_number ?? '')),
        ]);
        $doc->setTitle($this->item->title . ($codes ? ' (' . implode(', ', $codes) . ')' : ''));

        $rawDesc = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) ($this->item->introtext ?: $this->item->fulltext)), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        if ($rawDesc !== '') {
            if (mb_strlen($rawDesc) > 160) {
                $rawDesc = rtrim(mb_substr($rawDesc, 0, 157), " \t\n\r\0\x0B.,;:-") . '…';
            }
            $doc->setDescription($rawDesc);
        }

        $canonUrl = rtrim(Uri::root(), '/') . '/' . ltrim(Route::_('index.php?option=com_pzs&view=exhibit&id=' . (int) $this->item->id . ':' . $this->item->alias, false), '/');
        $doc->addHeadLink($canonUrl, 'canonical');
        $doc->setMetaData('og:type', 'article', 'property');
        if (!empty($this->item->main_image)) {
            $imgClean = ltrim((string) strtok((string) HTMLHelper::cleanImageURL((string) $this->item->main_image)->url, '#'), '/');
            if ($imgClean !== '') {
                $doc->setMetaData('og:image', rtrim(Uri::root(), '/') . '/' . $imgClean, 'property');
            }
        }

        $wa = $doc->getWebAssetManager();
        $wa->getRegistry()->addExtensionRegistryFile('com_pzs');
        if ($wa->assetExists('preset', 'wtfancybox')) {
            $wa->usePreset('wtfancybox');
        }
        if ($wa->assetExists('preset', 'swiper-bundle')) {
            $wa->usePreset('swiper-bundle');
        }
        $wa->useStyle('com_pzs.site')->useScript('com_pzs.compare.js');

        if ($this->item->effective_lat !== null && $this->item->effective_lng !== null) {
            $langTag = Factory::getApplication()->getLanguage()->getTag();
            $ymLang  = str_starts_with(strtolower($langTag), 'en') ? 'en_US' : 'ru_RU';
            $apiKey  = trim((string) $this->params->get('yandex_api_key', ''));
            $ymUrl   = 'https://api-maps.yandex.ru/2.1/?lang=' . $ymLang . ($apiKey !== '' ? '&apikey=' . rawurlencode($apiKey) : '');
            $wa->registerAndUseScript('com_pzs.ymaps', $ymUrl, [], ['defer' => true]);
        }

        parent::display($tpl);
    }
}
