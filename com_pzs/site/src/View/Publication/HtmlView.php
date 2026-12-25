<?php

namespace Pzs\Component\Pzs\Site\View\Publication;

\defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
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
            throw new \RuntimeException('Публикация не найдена', 404);
        }

        $app = Factory::getApplication();
        $doc = $this->getDocument();
        $doc->setTitle($this->item->title . ($this->item->year ? ' (' . (int) $this->item->year . ')' : ''));
        if (!empty($this->item->annotation)) {
            $doc->setDescription(mb_substr(trim(strip_tags((string) $this->item->annotation)), 0, 160));
        }

        $canonUrl = rtrim(Uri::root(), '/') . '/' . ltrim(Route::_('index.php?option=com_pzs&view=publication&id=' . (int) $this->item->id . ':' . $this->item->alias, false), '/');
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

        parent::display($tpl);
    }
}
