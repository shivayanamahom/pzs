<?php

namespace Pzs\Component\Pzs\Site\View\Landing;

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Pzs\Component\Pzs\Site\View\Exhibits\HtmlView as ExhibitsHtmlView;

class HtmlView extends ExhibitsHtmlView
{
    public function display($tpl = null): void
    {
        $app   = Factory::getApplication();
        $id    = $app->getInput()->getInt('id', 0);
        $model = $this->getModel();

        $this->landing = $model->getLandingById($id);
        if (!$this->landing) {
            throw new \RuntimeException('Посадочная страница не найдена', 404);
        }

        // Применяем базовые правила посадочной до загрузки выборки и фасетных счётчиков
        $model->getState();
        $model->setState('filter.landing_rules', $this->landing->rules);

        // Переиспользуем единый шаблон каталога без дублирования верстки
        $this->addTemplatePath(JPATH_COMPONENT . '/tmpl/exhibits');
        $this->setLayout('default');

        parent::display($tpl);
    }
}
