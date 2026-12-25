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
            'relief_casting'   => Text::_('COM_PZS_CAST_RELIEF'),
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
}
