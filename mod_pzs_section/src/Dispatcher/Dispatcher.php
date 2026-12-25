<?php

namespace Pzs\Module\PzsSection\Site\Dispatcher;

\defined('_JEXEC') or die;

use Joomla\CMS\Dispatcher\AbstractModuleDispatcher;
use Joomla\CMS\Helper\HelperFactoryAwareInterface;
use Joomla\CMS\Helper\HelperFactoryAwareTrait;

class Dispatcher extends AbstractModuleDispatcher implements HelperFactoryAwareInterface
{
    use HelperFactoryAwareTrait;

    protected function getLayoutData(): array
    {
        $data   = parent::getLayoutData();
        $helper = $this->getHelperFactory()->getHelper('SectionHelper');
        $params = $data['params'];

        $sectionType = (string) $params->get('section_type', 'archive');
        $data['sectionType'] = $sectionType;
        $data['sectionData'] = $helper->getData($sectionType, $params);

        // Выбираем шаблон по типу секции, если пользователь не задал кастомный макет
        $layout = (string) $params->get('layout', '_:default');
        if ($layout === '_:default' && $sectionType !== '') {
            $data['params']->set('layout', '_:' . $sectionType);
        }

        return $data;
    }
}
