<?php

namespace Pzs\Component\Pzs\Administrator\Model;

\defined('_JEXEC') or die;

use Joomla\CMS\Application\ApplicationHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Form\Form;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Model\AdminModel;
use Joomla\CMS\Table\Table;
use Pzs\Component\Pzs\Administrator\Helper\TranslationHelper;

class PublicationModel extends AdminModel
{
    public $typeAlias = 'com_pzs.publication';

    public function getTable($name = 'Publication', $prefix = 'Administrator', $options = []): Table
    {
        return parent::getTable($name, $prefix, $options);
    }

    public function getForm($data = [], $loadData = true): Form|false
    {
        return $this->loadForm('com_pzs.publication', 'publication', ['control' => 'jform', 'load_data' => $loadData]) ?: false;
    }

    protected function loadFormData(): mixed
    {
        return Factory::getApplication()->getUserState('com_pzs.edit.publication.data', []) ?: $this->getItem();
    }

    public function getItem($pk = null)
    {
        $item = parent::getItem($pk);
        if ($item) {
            $item->translations = !empty($item->id) ? TranslationHelper::loadForAdmin('publication', (int) $item->id) : [];
        }

        return $item;
    }

    public function save($data): bool
    {
        unset($data['pdf_upload']);

        // Обработка загрузки PDF-файла публикации
        $files = Factory::getApplication()->getInput()->files->get('jform', [], 'raw');
        $pdf   = \is_array($files) ? ($files['pdf_upload'] ?? null) : null;

        if (\is_array($pdf) && !empty($pdf['tmp_name']) && (int) ($pdf['error'] ?? 0) === UPLOAD_ERR_OK) {
            $maxBytes = 50 * 1024 * 1024;
            if ((int) ($pdf['size'] ?? 0) > $maxBytes) {
                $this->setError(Text::_('COM_PZS_ERROR_PDF_TOO_LARGE'));

                return false;
            }

            $ext  = strtolower((string) pathinfo((string) ($pdf['name'] ?? ''), PATHINFO_EXTENSION));
            $mime = (new \finfo(FILEINFO_MIME_TYPE))->file((string) $pdf['tmp_name']) ?: '';
            if ($ext !== 'pdf' || !in_array($mime, ['application/pdf', 'application/x-pdf'], true)) {
                $this->setError(Text::_('COM_PZS_ERROR_PDF_INVALID'));

                return false;
            }

            $dir = JPATH_ROOT . '/images/pzs/pdf';
            if (!is_dir($dir)) {
                @mkdir($dir, 0755, true);
            }

            $baseName = ApplicationHelper::stringURLSafe((string) ($data['alias'] ?: ($data['title'] ?: 'publication')));
            if ($baseName === '') {
                $baseName = 'publication';
            }
            $fileName = substr($baseName, 0, 80) . '-' . date('YmdHis') . '.pdf';
            $dest     = $dir . '/' . $fileName;

            if (move_uploaded_file((string) $pdf['tmp_name'], $dest)) {
                $data['pdf_file'] = 'images/pzs/pdf/' . $fileName;
            }
        }

        if (!parent::save($data)) {
            return false;
        }

        $id           = (int) $this->getState($this->getName() . '.id');
        $translations = Factory::getApplication()->getInput()->post->get('pzs_translations', [], 'raw');
        if ($id > 0 && \is_array($translations) && $translations) {
            TranslationHelper::saveFromAdmin('publication', $id, $translations);
        }

        return true;
    }
}
