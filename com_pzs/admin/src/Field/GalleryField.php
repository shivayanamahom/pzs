<?php

namespace Pzs\Component\Pzs\Administrator\Field;

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Form\FormField;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Session\Session;
use Joomla\CMS\Uri\Uri;

class GalleryField extends FormField
{
    protected $type = 'Gallery';

    protected function getInput(): string
    {
        $app = Factory::getApplication();
        $wa  = $app->getDocument()->getWebAssetManager();
        $wa->getRegistry()->addExtensionRegistryFile('com_pzs');
        $wa->useStyle('com_pzs.admin')->useScript('com_pzs.admin.js');

        $raw   = $this->value;
        $items = \is_array($raw) ? $raw : (json_decode((string) $raw, true) ?: []);
        $json  = htmlspecialchars(json_encode(array_values($items), JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');

        $uploadUrl = Uri::base() . 'index.php?option=com_pzs&task=exhibit.uploadPhoto&format=json&' . Session::getFormToken() . '=1';
        $rootUrl   = rtrim(Uri::root(), '/') . '/';

        $types = json_encode([
            'front'    => Text::_('COM_PZS_VIEW_TYPE_FRONT'),
            'back'     => Text::_('COM_PZS_VIEW_TYPE_BACK'),
            'cutout'   => Text::_('COM_PZS_VIEW_TYPE_CUTOUT'),
            'original' => Text::_('COM_PZS_VIEW_TYPE_ORIGINAL'),
            'drawing'  => Text::_('COM_PZS_VIEW_TYPE_DRAWING'),
            'macro'    => Text::_('COM_PZS_VIEW_TYPE_MACRO'),
            'xray'     => Text::_('COM_PZS_VIEW_TYPE_XRAY'),
        ], JSON_UNESCAPED_UNICODE);

        return '<div class="pzs-gallery-uploader"'
            . ' data-pzs-gallery'
            . ' data-upload-url="' . htmlspecialchars($uploadUrl, ENT_QUOTES, 'UTF-8') . '"'
            . ' data-root-url="' . htmlspecialchars($rootUrl, ENT_QUOTES, 'UTF-8') . '"'
            . ' data-view-types="' . htmlspecialchars((string) $types, ENT_QUOTES, 'UTF-8') . '"'
            . ' data-label-main="' . htmlspecialchars(Text::_('COM_PZS_GALLERY_SET_MAIN'), ENT_QUOTES, 'UTF-8') . '"'
            . ' data-label-delete="' . htmlspecialchars(Text::_('COM_PZS_GALLERY_DELETE'), ENT_QUOTES, 'UTF-8') . '"'
            . '>'
            . '<input type="hidden" name="' . htmlspecialchars($this->name, ENT_QUOTES, 'UTF-8') . '" id="' . htmlspecialchars($this->id, ENT_QUOTES, 'UTF-8') . '" value="' . $json . '">'
            . '<div class="pzs-dropzone" data-pzs-dropzone>'
            . '<input type="file" accept="image/jpeg,image/png,image/webp" multiple class="d-none" data-pzs-file-input>'
            . '<p class="mb-2">' . htmlspecialchars(Text::_('COM_PZS_GALLERY_DROP'), ENT_QUOTES, 'UTF-8') . '</p>'
            . '<button type="button" class="btn btn-sm btn-primary" data-pzs-browse>' . htmlspecialchars(Text::_('COM_PZS_GALLERY_ADD_FILES'), ENT_QUOTES, 'UTF-8') . '</button>'
            . '<div class="small text-muted mt-2" data-pzs-upload-status></div>'
            . '</div>'
            . '<div class="row g-3 mt-2" data-pzs-gallery-list></div>'
            . '</div>';
    }
}
