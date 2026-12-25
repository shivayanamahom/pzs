<?php

namespace Pzs\Component\Pzs\Administrator\Controller;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\Controller\AdminController;

class PublicationsController extends AdminController
{
    public function getModel($name = 'Publication', $prefix = 'Administrator', $config = ['ignore_request' => true])
    {
        return parent::getModel($name, $prefix, $config);
    }
}
