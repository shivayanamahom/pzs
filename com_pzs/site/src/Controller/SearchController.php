<?php

namespace Pzs\Component\Pzs\Site\Controller;

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Controller\BaseController;
use Pzs\Component\Pzs\Site\Helper\SearchHelper;

class SearchController extends BaseController
{
    public function suggest(): void
    {
        $app = Factory::getApplication();
        $q   = trim((string) $app->getInput()->getString('q', ''));
        $res = SearchHelper::search($q, 6, 4);

        $app->setHeader('Content-Type', 'application/json; charset=utf-8', true);
        echo json_encode(array_merge(['ok' => true], $res), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        $app->close();
    }
}
