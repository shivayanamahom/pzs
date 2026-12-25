<?php

namespace Pzs\Component\Pzs\Administrator\Controller;

\defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\MVC\Controller\FormController;
use Joomla\CMS\Response\JsonResponse;
use Joomla\CMS\Session\Session;

class ExhibitController extends FormController
{
    protected $view_list = 'exhibits';

    /**
     * AJAX-загрузка фото для галереи экспоната с автоконвертацией в WebP и превью.
     */
    public function uploadPhoto(): void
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
                throw new \RuntimeException('Файл не передан или повреждён');
            }

            $params  = ComponentHelper::getParams('com_pzs');
            $maxMb   = max(1, (int) $params->get('upload_max_mb', 15));
            $quality = min(100, max(50, (int) $params->get('upload_webp_quality', 86)));

            if ((int) $file['size'] > $maxMb * 1024 * 1024) {
                throw new \RuntimeException("Превышен максимальный размер файла ({$maxMb} МБ)");
            }

            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $mime  = (string) $finfo->file($file['tmp_name']);
            $allowed = ['image/jpeg', 'image/png', 'image/webp'];
            if (!\in_array($mime, $allowed, true)) {
                throw new \RuntimeException('Допустимы только JPG, PNG или WebP');
            }

            $exhibitId = max(0, $this->input->getInt('exhibit_id', 0));
            $subDir    = 'images/pzs/exhibits/' . ($exhibitId > 0 ? $exhibitId : 'draft');
            $absDir    = JPATH_ROOT . '/' . $subDir;

            if (!is_dir($absDir) && !mkdir($absDir, 0755, true) && !is_dir($absDir)) {
                throw new \RuntimeException('Не удалось создать каталог загрузки');
            }

            $baseName = 'pzs_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4));
            $srcRel   = $subDir . '/' . $baseName . '.webp';
            $thumbRel = $subDir . '/' . $baseName . '_thumb.webp';

            $img = match ($mime) {
                'image/jpeg' => @imagecreatefromjpeg($file['tmp_name']),
                'image/png'  => @imagecreatefrompng($file['tmp_name']),
                'image/webp' => @imagecreatefromwebp($file['tmp_name']),
                default      => false,
            };

            if (!$img) {
                throw new \RuntimeException('Не удалось декодировать изображение');
            }

            imagepalettetotruecolor($img);
            imagealphablending($img, true);
            imagesavealpha($img, true);

            $w = imagesx($img);
            $h = imagesy($img);

            // Ограничиваем полноразмер до 2000px по длинной стороне
            $mainImg = $this->resizeFit($img, $w, $h, 2000);
            imagewebp($mainImg, JPATH_ROOT . '/' . $srcRel, $quality);
            if ($mainImg !== $img) {
                imagedestroy($mainImg);
            }

            // Превью 600px для каталога и галереи
            $thumbImg = $this->resizeFit($img, $w, $h, 600);
            imagewebp($thumbImg, JPATH_ROOT . '/' . $thumbRel, $quality);
            if ($thumbImg !== $img) {
                imagedestroy($thumbImg);
            }

            imagedestroy($img);

            echo new JsonResponse(['src' => $srcRel, 'thumb' => $thumbRel]);
        } catch (\Throwable $e) {
            echo new JsonResponse(null, $e->getMessage(), true);
        }

        $app->close();
    }

    private function resizeFit(\GdImage $src, int $w, int $h, int $maxSide): \GdImage
    {
        if ($w <= $maxSide && $h <= $maxSide) {
            return $src;
        }

        $ratio = min($maxSide / $w, $maxSide / $h);
        $nw    = max(1, (int) round($w * $ratio));
        $nh    = max(1, (int) round($h * $ratio));

        $dst = imagecreatetruecolor($nw, $nh);
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
        $transparent = imagecolorallocatealpha($dst, 0, 0, 0, 127);
        imagefilledrectangle($dst, 0, 0, $nw, $nh, $transparent);
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);

        return $dst;
    }
}
