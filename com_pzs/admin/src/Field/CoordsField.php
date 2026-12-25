<?php

namespace Pzs\Component\Pzs\Administrator\Field;

\defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Form\FormField;
use Joomla\CMS\Language\Text;

class CoordsField extends FormField
{
    protected $type = 'Coords';

    protected function getInput(): string
    {
        $app    = Factory::getApplication();
        $wa     = $app->getDocument()->getWebAssetManager();
        $params = ComponentHelper::getParams('com_pzs');

        $apiKey = trim((string) $params->get('yandex_api_key', ''));
        $ymUrl  = 'https://api-maps.yandex.ru/2.1/?lang=ru_RU' . ($apiKey !== '' ? '&apikey=' . rawurlencode($apiKey) : '');

        $wa->getRegistry()->addExtensionRegistryFile('com_pzs');
        $wa->registerAndUseScript('com_pzs.ymaps', $ymUrl, [], ['defer' => true]);
        $wa->useStyle('com_pzs.admin')->useScript('com_pzs.admin.js');

        $latField    = (string) ($this->element['lat_field'] ?? 'jform_lat');
        $lngField    = (string) ($this->element['lng_field'] ?? 'jform_lng');
        $radiusField = (string) ($this->element['radius_field'] ?? 'jform_geo_radius_m');
        $precField   = (string) ($this->element['precision_field'] ?? 'jform_geo_precision');

        $defLat  = (float) $params->get('map_center_lat', 59.65);
        $defLng  = (float) $params->get('map_center_lng', 56.50);
        $defZoom = (int) $params->get('map_zoom', 6);

        return '<div class="pzs-coords-picker"'
            . ' data-pzs-coords'
            . ' data-lat-field="' . htmlspecialchars($latField, ENT_QUOTES, 'UTF-8') . '"'
            . ' data-lng-field="' . htmlspecialchars($lngField, ENT_QUOTES, 'UTF-8') . '"'
            . ' data-radius-field="' . htmlspecialchars($radiusField, ENT_QUOTES, 'UTF-8') . '"'
            . ' data-precision-field="' . htmlspecialchars($precField, ENT_QUOTES, 'UTF-8') . '"'
            . ' data-default-lat="' . $defLat . '"'
            . ' data-default-lng="' . $defLng . '"'
            . ' data-default-zoom="' . $defZoom . '"'
            . '>'
            . '<div class="pzs-coords-map" style="height: 340px; border-radius: 6px; overflow: hidden;"></div>'
            . '<div class="form-text mt-1">' . htmlspecialchars(Text::_('COM_PZS_MAP_CLICK_HINT'), ENT_QUOTES, 'UTF-8') . '</div>'
            . '</div>';
    }
}
