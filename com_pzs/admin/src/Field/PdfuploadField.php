<?php

namespace Pzs\Component\Pzs\Administrator\Field;

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Form\FormField;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Session\Session;
use Joomla\CMS\Uri\Uri;

class PdfuploadField extends FormField
{
    protected $type = 'Pdfupload';

    protected function getInput(): string
    {
        $app = Factory::getApplication();
        $wa  = $app->getDocument()->getWebAssetManager();
        $wa->getRegistry()->addExtensionRegistryFile('com_pzs');
        $wa->useStyle('com_pzs.admin')->useScript('com_pzs.admin.js');

        $path      = trim((string) $this->value);
        $uploadUrl = Uri::base() . 'index.php?option=com_pzs&task=publication.uploadPdf&format=json&' . Session::getFormToken() . '=1';
        $rootUrl   = rtrim(Uri::root(), '/') . '/';

        $sizeHuman = '';
        if ($path !== '') {
            $abs = JPATH_ROOT . '/' . ltrim($path, '/');
            if (is_file($abs)) {
                $bytes = (int) filesize($abs);
                $sizeHuman = $bytes >= 1048576
                    ? round($bytes / 1048576, 2) . ' MB'
                    : max(1, (int) round($bytes / 1024)) . ' KB';
            }
        }

        $e = static fn ($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

        return '<div class="pzs-pdf-uploader"'
            . ' data-pzs-pdf-uploader'
            . ' data-upload-url="' . $e($uploadUrl) . '"'
            . ' data-root-url="' . $e($rootUrl) . '"'
            . ' data-initial-size="' . $e($sizeHuman) . '"'
            . ' data-label-open="' . $e(Text::_('COM_PZS_PDF_OPEN')) . '"'
            . ' data-label-replace="' . $e(Text::_('COM_PZS_PDF_REPLACE')) . '"'
            . ' data-label-remove="' . $e(Text::_('COM_PZS_PDF_REMOVE')) . '"'
            . '>'
            . '<input type="hidden" name="' . $e($this->name) . '" id="' . $e($this->id) . '" value="' . $e($path) . '">'
            . '<input type="file" accept="application/pdf,.pdf" class="d-none" data-pzs-pdf-input>'
            . '<div class="pzs-pdf-card card mb-2' . ($path === '' ? ' d-none' : '') . '" data-pzs-pdf-card></div>'
            . '<div class="pzs-dropzone pzs-pdf-dropzone' . ($path !== '' ? ' d-none' : '') . '" data-pzs-pdf-dropzone>'
            . '<p class="mb-2 small">' . $e(Text::_('COM_PZS_PDF_DROP')) . '</p>'
            . '<button type="button" class="btn btn-sm btn-primary" data-pzs-pdf-browse>' . $e(Text::_('COM_PZS_PDF_SELECT')) . '</button>'
            . '<div class="small text-muted mt-2">' . $e(Text::_('COM_PZS_PDF_MAX_HINT')) . '</div>'
            . '</div>'
            . '<div class="progress mt-2 d-none" style="height: 8px;" data-pzs-pdf-progress>'
            . '<div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%" data-pzs-pdf-bar></div>'
            . '</div>'
            . '<div class="small mt-2 text-muted" data-pzs-pdf-status></div>'
            . '</div>';
    }
}
