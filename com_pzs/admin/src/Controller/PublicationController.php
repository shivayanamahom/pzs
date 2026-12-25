<?php

namespace Pzs\Component\Pzs\Administrator\Controller;

\defined('_JEXEC') or die;

use Joomla\CMS\Application\ApplicationHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\FormController;
use Joomla\CMS\Response\JsonResponse;
use Joomla\CMS\Session\Session;

class PublicationController extends FormController
{
    protected $view_list = 'publications';

    /**
     * AJAX-загрузка PDF-файла публикации в images/pzs/pdf/.
     */
    public function uploadPdf(): void
    {
        $app = $this->app;
        $app->setHeader('Content-Type', 'application/json; charset=utf-8', true);

        try {
            if (!Session::checkToken('request')) {
                throw new \RuntimeException('Invalid CSRF token', 403);
            }

            if (!$app->getIdentity()->authorise('core.edit', 'com_pzs') && !$app->getIdentity()->authorise('core.create', 'com_pzs')) {
                throw new \RuntimeException('Access denied', 403);
            }

            $file = $this->input->files->get('file', null, 'raw');
            if (!$file || empty($file['tmp_name']) || (int) ($file['error'] ?? 1) !== UPLOAD_ERR_OK) {
                throw new \RuntimeException(Text::_('COM_PZS_ERROR_PDF_INVALID'));
            }

            $maxBytes = 50 * 1024 * 1024;
            $size     = (int) ($file['size'] ?? 0);
            if ($size <= 0 || $size > $maxBytes) {
                throw new \RuntimeException(Text::_('COM_PZS_ERROR_PDF_TOO_LARGE'));
            }

            $origName = (string) ($file['name'] ?? 'publication.pdf');
            $ext      = strtolower((string) pathinfo($origName, PATHINFO_EXTENSION));
            $mime     = (new \finfo(FILEINFO_MIME_TYPE))->file((string) $file['tmp_name']) ?: '';
            if ($ext !== 'pdf' || !\in_array($mime, ['application/pdf', 'application/x-pdf'], true)) {
                throw new \RuntimeException(Text::_('COM_PZS_ERROR_PDF_INVALID'));
            }

            $subDir = 'images/pzs/pdf';
            $absDir = JPATH_ROOT . '/' . $subDir;
            if (!is_dir($absDir) && !mkdir($absDir, 0755, true) && !is_dir($absDir)) {
                throw new \RuntimeException('Unable to create PDF upload directory');
            }

            $rawSlug = trim((string) $this->input->getString('slug', ''));
            $base    = ApplicationHelper::stringURLSafe($rawSlug !== '' ? $rawSlug : (string) pathinfo($origName, PATHINFO_FILENAME));
            if ($base === '') {
                $base = 'publication';
            }

            $fileName = substr($base, 0, 72) . '-' . date('YmdHis') . '-' . bin2hex(random_bytes(2)) . '.pdf';
            $relPath  = $subDir . '/' . $fileName;
            $dest     = JPATH_ROOT . '/' . $relPath;

            if (!move_uploaded_file((string) $file['tmp_name'], $dest)) {
                throw new \RuntimeException('Failed to save PDF file');
            }

            $sizeHuman = $size >= 1048576
                ? round($size / 1048576, 2) . ' MB'
                : max(1, (int) round($size / 1024)) . ' KB';

            echo new JsonResponse([
                'path'       => $relPath,
                'name'       => $fileName,
                'size'       => $size,
                'size_human' => $sizeHuman,
            ]);
        } catch (\Throwable $e) {
            echo new JsonResponse(null, $e->getMessage(), true);
        }

        $app->close();
    }
}
