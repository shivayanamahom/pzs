<?php

namespace Pzs\Component\Pzs\Site\View\Search;

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Pzs\Component\Pzs\Site\Helper\SearchHelper;

class HtmlView extends BaseHtmlView
{
    public string $query = '';
    public array $results = [];
    public bool $isEn = false;

    public function display($tpl = null): void
    {
        $app         = Factory::getApplication();
        $this->query = trim((string) $app->getInput()->getString('q', ''));
        $this->isEn  = str_starts_with((string) $app->getLanguage()->getTag(), 'en');
        $this->results = SearchHelper::search($this->query, 24, 12);

        $title = $this->isEn ? 'Search the Archive' : 'Поиск по архиву';
        if ($this->query !== '') {
            $title .= ': ' . $this->query;
        }
        $this->getDocument()->setTitle($title);

        parent::display($tpl);
    }
}
