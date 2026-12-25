<?php

namespace Pzs\Component\Pzs\Administrator\Controller;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\Controller\AdminController;

class ExhibitsController extends AdminController
{
    public function getModel($name = 'Exhibit', $prefix = 'Administrator', $config = ['ignore_request' => true])
    {
        return parent::getModel($name, $prefix, $config);
    }
}
