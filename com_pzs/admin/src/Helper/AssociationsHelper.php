<?php

namespace Pzs\Component\Pzs\Administrator\Helper;

\defined('_JEXEC') or die;

use Joomla\CMS\Association\AssociationExtensionHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\LanguageHelper;
use Joomla\CMS\Uri\Uri;
use Joomla\Component\Menus\Administrator\Helper\MenusHelper;

class AssociationsHelper extends AssociationExtensionHelper
{
    protected $extension = 'com_pzs';

    protected $itemTypes = ['exhibit', 'landing', 'culture', 'publication'];

    protected $associationsSupport = true;

    /**
     * Формирует ссылки для переключателя языков (mod_languages), сохраняя текущий объект
     * (экспонат, подборку, культуру, публикацию) и активные GET-фильтры на всех языках сайта.
     */
    public function getAssociationsForItem($id = 0, $view = null): array
    {
        $app   = Factory::getApplication();
        $input = $app->getInput();

        if ($input->getCmd('option', '') !== 'com_pzs' && $view === null) {
            return [];
        }

        $view = (string) ($view ?: $input->getCmd('view', ''));
        if ($view === '') {
            return [];
        }

        $id          = (int) ($id ?: $input->getInt('id', 0));
        $layout      = $input->getCmd('layout', '');
        $languages   = LanguageHelper::getLanguages();
        $active      = $app->getMenu()->getActive();
        $menuAssoc   = [];

        // Используем ассоциации активного пункта меню только если он относится к текущему разделу com_pzs
        if ($active && ($active->query['option'] ?? '') === 'com_pzs') {
            $activeView    = (string) ($active->query['view'] ?? '');
            $expectedViews = match ($view) {
                'exhibit', 'landing' => ['exhibits', $view],
                'culture'            => ['cultures', 'culture'],
                'publication'        => ['publications', 'publication'],
                default              => [$view],
            };
            if (\in_array($activeView, $expectedViews, true)) {
                $menuAssoc = MenusHelper::getAssociations((int) $active->id);
            }
        }

        // Разрешённые GET-параметры фильтрации / сравнения, которые полезно сохранить при смене языка
        $uriQuery    = Uri::getInstance()->getQuery(true);
        $allowedKeys = [
            'q', 'culture', 'catid', 'site', 'basin', 'museum', 'storage',
            'lizard', 'profile', 'border', 'motif', 'chest_face', 'wings',
            'from', 'to', 'author', 'type', 'pdf', 'ids',
        ];
        $extraQuery = array_intersect_key($uriQuery, array_flip($allowedKeys));
        $extraStr   = $extraQuery ? '&' . http_build_query($extraQuery) : '';

        $isItemView = \in_array($view, $this->itemTypes, true);

        // Для обычных страниц списка без GET-параметров достаточно стандартных ассоциаций меню
        if (!$isItemView && $extraStr === '' && $view !== 'compare') {
            return [];
        }

        if ($isItemView && $id <= 0) {
            return [];
        }

        $links = [];
        foreach ($languages as $language) {
            $tag = (string) $language->lang_code;
            $url = 'index.php?option=com_pzs&view=' . $view;

            if ($isItemView) {
                $url .= '&id=' . $id;
            }
            if ($layout !== '' && $layout !== 'default') {
                $url .= '&layout=' . $layout;
            }
            if (isset($menuAssoc[$tag]) && (int) $menuAssoc[$tag] > 0) {
                $url .= '&Itemid=' . (int) $menuAssoc[$tag];
            }
            $url .= '&lang=' . $tag . $extraStr;

            $links[$tag] = $url;
        }

        return $links;
    }
}
