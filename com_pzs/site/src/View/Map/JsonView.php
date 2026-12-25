<?php

namespace Pzs\Component\Pzs\Site\View\Map;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\View\JsonView as BaseJsonView;

class JsonView extends BaseJsonView
{
    public function display($tpl = null): void
    {
        echo json_encode($this->get('GeoJson'), JSON_UNESCAPED_UNICODE);
    }
}
