<?php

namespace Pzs\Component\Pzs\Site\View\Compare;

\defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;

class HtmlView extends BaseHtmlView
{
    protected $items;
    protected $params;

    public function display($tpl = null): void
    {
        $app   = Factory::getApplication();
        $input = $app->getInput();

        // Перенаправляем со служебного URL /component/pzs/compare на SEF-путь пункта меню
        if ($app->isClient('site') && $input->getCmd('format', 'html') === 'html') {
            $curPath = Uri::getInstance()->getPath();
            if (str_contains($curPath, '/component/pzs')) {
                $ids       = preg_replace('/[^0-9,]/', '', trim($input->getString('ids', '')));
                $canonical = Route::_(
                    'index.php?option=com_pzs&view=compare' . ($ids !== '' ? '&ids=' . $ids : ''),
                    false
                );
                $canonPath = (string) parse_url($canonical, PHP_URL_PATH);

                if ($canonPath !== '' && $canonPath !== $curPath && !str_contains($canonPath, '/component/pzs')) {
                    $app->redirect($canonical, 301);

                    return;
                }
            }
        }

        $this->items  = $this->get('Items');
        $this->params = ComponentHelper::getParams('com_pzs');

        $doc = $this->getDocument();
        $doc->setTitle(Text::_('COM_PZS_SITE_COMPARE_TITLE'));

        $langTag = Factory::getApplication()->getLanguage()->getTag();
        $ymLang  = str_starts_with(strtolower($langTag), 'en') ? 'en_US' : 'ru_RU';
        $apiKey  = trim((string) $this->params->get('yandex_api_key', ''));
        $ymUrl   = 'https://api-maps.yandex.ru/2.1/?lang=' . $ymLang . ($apiKey !== '' ? '&apikey=' . rawurlencode($apiKey) : '');

        $wa = $doc->getWebAssetManager();
        $wa->getRegistry()->addExtensionRegistryFile('com_pzs');
        $wa->useStyle('com_pzs.site')->useScript('com_pzs.compare.js');
        if ($this->items) {
            $wa->registerAndUseScript('com_pzs.ymaps', $ymUrl, [], ['defer' => true]);
        }

        parent::display($tpl);
    }
}
