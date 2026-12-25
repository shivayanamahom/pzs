<?php

namespace Pzs\Component\Pzs\Site\Helper;

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

/**
 * Единые словари переводимых иконографических и технологических терминов.
 */
final class DictionaryHelper
{
    /**
     * Временный переключатель вывода оригинальных студийных фотографий в тизерах вместо cutout-вырезок.
     */
    public const USE_ORIGINAL_TEASERS = false;

    /**
     * Возвращает путь и признак оригинального фото для тизера экспоната.
     *
     * @return array{path: string, isOriginal: bool}
     */
    public static function getTeaserImage(object $item): array
    {
        $mainRaw = !empty($item->main_image)
            ? ltrim((string) strtok((string) $item->main_image, '#'), '/')
            : '';

        if (!self::USE_ORIGINAL_TEASERS) {
            return ['path' => self::withVersion($mainRaw), 'isOriginal' => false];
        }

        // 1. Явно указанный слайд original в gallery
        if (!empty($item->gallery)) {
            $gal = \is_string($item->gallery) ? json_decode($item->gallery, true) : (array) $item->gallery;
            if (\is_array($gal)) {
                foreach ($gal as $slide) {
                    $type = is_array($slide) ? (string) ($slide['type'] ?? '') : (string) ($slide->type ?? '');
                    $src  = is_array($slide) ? (string) ($slide['src'] ?? '') : (string) ($slide->src ?? '');
                    if ($type === 'original' && $src !== '') {
                        $clean = ltrim((string) strtok($src, '#'), '/');
                        if ($clean !== '' && is_file(JPATH_ROOT . '/' . $clean)) {
                            return ['path' => $clean, 'isOriginal' => true];
                        }
                    }
                }
            }
        }

        // 2. Автоматический подбор парного *_orig.webp рядом с main_image
        if ($mainRaw !== '') {
            if (str_contains($mainRaw, '_orig.')) {
                return ['path' => $mainRaw, 'isOriginal' => true];
            }
            $origGuess = preg_replace('/\.webp$/i', '_orig.webp', $mainRaw);
            if ($origGuess && $origGuess !== $mainRaw && is_file(JPATH_ROOT . '/' . $origGuess)) {
                return ['path' => $origGuess, 'isOriginal' => true];
            }
        }

        return ['path' => self::withVersion($mainRaw), 'isOriginal' => false];
    }

    /**
     * Добавляет версию по времени изменения файла (?v=mtime), чтобы браузер сразу подхватывал обновлённые WebP.
     */
    private static function withVersion(string $relPath): string
    {
        if ($relPath === '' || str_contains($relPath, '?')) {
            return $relPath;
        }
        $abs = JPATH_ROOT . '/' . ltrim($relPath, '/');
        if (is_file($abs)) {
            return $relPath . '?v=' . (int) filemtime($abs);
        }

        return $relPath;
    }

    /**
     * Подбирает оригинальную версию произвольного пути превью, если она существует на диске.
     *
     * @return array{path: string, isOriginal: bool}
     */
    public static function resolveTeaserPath(string $rawPath): array
    {
        $clean = ltrim((string) strtok($rawPath, '#'), '/');
        if ($clean === '' || !self::USE_ORIGINAL_TEASERS) {
            return ['path' => $clean, 'isOriginal' => false];
        }
        $fake         = new \stdClass();
        $fake->main_image = $clean;

        return self::getTeaserImage($fake);
    }

    /**
     * Словарь иконографических мотивов и сюжетов.
     *
     * @param  bool  $includeAliases  Включать ли устаревшие ключи-синонимы для совместимости при выводе.
     *
     * @return array<string, string>
     */
    public static function getMotifLabels(bool $includeAliases = true): array
    {
        $canonical = [
            'elkman'        => Text::_('COM_PZS_MOTIF_ELKMAN'),
            'goddess'       => Text::_('COM_PZS_MOTIF_GODDESS'),
            'birdman'       => Text::_('COM_PZS_MOTIF_BIRDMAN'),
            'human'         => Text::_('COM_PZS_MOTIF_HUMAN'),
            'face'          => Text::_('COM_PZS_MOTIF_FACE'),
            'family'        => Text::_('COM_PZS_MOTIF_FAMILY'),
            'elk'           => Text::_('COM_PZS_MOTIF_ELK'),
            'bear'          => Text::_('COM_PZS_MOTIF_BEAR'),
            'lizard'        => Text::_('COM_PZS_MOTIF_LIZARD'),
            'snake'         => Text::_('COM_PZS_MOTIF_SNAKE'),
            'insect'        => Text::_('COM_PZS_MOTIF_INSECT'),
            'bird'          => Text::_('COM_PZS_MOTIF_BIRD'),
            'duck'          => Text::_('COM_PZS_MOTIF_DUCK'),
            'horse'         => Text::_('COM_PZS_MOTIF_HORSE'),
            'rider'         => Text::_('COM_PZS_MOTIF_RIDER'),
            'wolf'          => Text::_('COM_PZS_MOTIF_WOLF'),
            'ram'           => Text::_('COM_PZS_MOTIF_RAM'),
            'beaver'        => Text::_('COM_PZS_MOTIF_BEAVER'),
            'boat'          => Text::_('COM_PZS_MOTIF_BOAT'),
            'animal_circle' => Text::_('COM_PZS_MOTIF_ANIMAL_CIRCLE'),
            'solar'         => Text::_('COM_PZS_MOTIF_SOLAR'),
            'noise_pendant' => Text::_('COM_PZS_MOTIF_NOISE_PENDANT'),
            'bracelet'      => Text::_('COM_PZS_MOTIF_BRACELET'),
            'comb'          => Text::_('COM_PZS_MOTIF_COMB'),
            'dagger'        => Text::_('COM_PZS_MOTIF_DAGGER'),
        ];

        if (!$includeAliases) {
            return $canonical;
        }

        return $canonical + [
            'elk_man'         => $canonical['elkman'],
            'anthropomorphic' => $canonical['human'],
            'raptor'          => $canonical['bird'],
            'waterbird'       => $canonical['duck'],
            'predator'        => $canonical['wolf'],
        ];
    }

    /**
     * Словарь технологических признаков литья и обработки металла.
     *
     * @return array<string, string>
     */
    public static function getCastingLabels(): array
    {
        return [
            'sprue_remnant'    => Text::_('COM_PZS_CAST_SPRUE'),
            'fabric_imprint'   => Text::_('COM_PZS_CAST_FABRIC'),
            'engraving'        => Text::_('COM_PZS_CAST_ENGRAVING'),
            'soldered_loops'   => Text::_('COM_PZS_CAST_LOOPS'),
            'ancient_repair'   => Text::_('COM_PZS_CAST_REPAIR'),
            'tinning'          => Text::_('COM_PZS_CAST_TINNING'),
            'openwork_casting' => Text::_('COM_PZS_CAST_OPENWORK'),
            'hollow_casting'   => Text::_('COM_PZS_CAST_HOLLOW'),
            'wax_model'        => Text::_('COM_PZS_CAST_WAX'),
            'lost_wax'         => Text::_('COM_PZS_CAST_WAX'),
            'relief_casting'   => Text::_('COM_PZS_CAST_RELIEF'),
            'flat_casting'     => Text::_('COM_PZS_CAST_RELIEF'),
            'bimetallic'       => Text::_('COM_PZS_CAST_BIMETALLIC'),
        ];
    }

    /**
     * Локализованные подписи уровней точности геопривязки.
     *
     * @return array<string, string>
     */
    public static function getPrecisionLabels(): array
    {
        return [
            'exact'    => Text::_('COM_PZS_GEO_EXACT'),
            'site'     => Text::_('COM_PZS_GEO_SITE'),
            'locality' => Text::_('COM_PZS_GEO_LOCALITY'),
            'district' => Text::_('COM_PZS_GEO_DISTRICT'),
            'region'   => Text::_('COM_PZS_GEO_REGION'),
        ];
    }

    /**
     * Распределение иконографических мотивов по трём ярусам мироздания и группе ритуальных форм.
     *
     * @return array<string, string[]>
     */
    public static function getMotifTierMap(): array
    {
        return [
            'upper'  => ['bird', 'birdman', 'elk', 'horse', 'solar'],
            'middle' => [
                'goddess', 'elkman', 'human', 'face', 'family',
                'bear', 'rider', 'wolf', 'ram', 'animal_circle',
            ],
            'lower'  => ['lizard', 'snake', 'insect', 'duck', 'beaver', 'boat'],
            'ritual' => ['noise_pendant', 'bracelet', 'comb', 'dagger'],
        ];
    }
}
