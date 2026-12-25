<?php

/**
 * @package     Pzs.Administrator
 * @subpackage  com_pzs
 *
 * @copyright   (C) 2026 Perm Animal Style Scientific Archive
 * @license     GNU General Public License version 2 or later
 */

namespace Pzs\Component\Pzs\Administrator\Helper;

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

/**
 * Evaluates catalog record completeness for admin listing and filtering.
 *
 * @since  1.0.1
 */
final class CompletenessHelper
{
    /**
     * Evaluate exhibit completeness from row fields and manual params.
     *
     * @param   object  $item  Exhibit row from ExhibitsModel.
     *
     * @return  array{mode:string,status:string,score:int,total:int,missing:array<int,string>,missing_labels:array<int,string>,note:string,source_url:string,badge_class:string,label:string}
     *
     * @since   1.0.1
     */
    public static function evaluate(object $item): array
    {
        $params = [];
        if (\is_array($item->params ?? null)) {
            $params = $item->params;
        } elseif (\is_string($item->params ?? null) && $item->params !== '') {
            $decoded = json_decode($item->params, true);
            if (\is_array($decoded)) {
                $params = $decoded;
            }
        }

        $mode      = trim((string) ($params['completeness_mode'] ?? ''));
        $note      = trim((string) ($params['completeness_note'] ?? ''));
        $sourceUrl = trim((string) ($params['source_url'] ?? ''));

        $checks = [
            'site' => [
                'ok'    => (int) ($item->site_id ?? 0) > 0,
                'label' => Text::_('COM_PZS_COMPLETENESS_MISS_SITE'),
            ],
            'culture' => [
                'ok'    => (int) ($item->culture_id ?? 0) > 0,
                'label' => Text::_('COM_PZS_COMPLETENESS_MISS_CULTURE'),
            ],
            'museum' => [
                'ok'    => ((int) ($item->museum_id ?? 0) > 0 && trim((string) ($item->inventory_number ?? '')) !== '')
                    || \in_array((string) ($item->storage_type ?? ''), ['lost', 'private'], true),
                'label' => Text::_('COM_PZS_COMPLETENESS_MISS_MUSEUM'),
            ],
            'dating' => [
                'ok'    => ($item->date_from ?? null) !== null || trim((string) ($item->dating_label ?? '')) !== '',
                'label' => Text::_('COM_PZS_COMPLETENESS_MISS_DATING'),
            ],
            'dims' => [
                'ok'    => ($item->dim_h_mm ?? null) !== null || ($item->dim_w_mm ?? null) !== null,
                'label' => Text::_('COM_PZS_COMPLETENESS_MISS_DIMS'),
            ],
            'weight' => [
                'ok'    => ($item->weight_g ?? null) !== null,
                'label' => Text::_('COM_PZS_COMPLETENESS_MISS_WEIGHT'),
            ],
            'goskatalog' => [
                'ok'    => trim((string) ($item->goskatalog_id ?? '')) !== '',
                'label' => Text::_('COM_PZS_COMPLETENESS_MISS_GOSKATALOG'),
            ],
            'pubs' => [
                'ok'    => (int) ($item->pub_count ?? 0) > 0,
                'label' => Text::_('COM_PZS_COMPLETENESS_MISS_PUBS'),
            ],
            'media' => [
                'ok'    => trim((string) ($item->main_image ?? '')) !== '',
                'label' => Text::_('COM_PZS_COMPLETENESS_MISS_MEDIA'),
            ],
            'text' => [
                'ok'    => mb_strlen(trim(strip_tags((string) ($item->fulltext ?? '')))) >= 40,
                'label' => Text::_('COM_PZS_COMPLETENESS_MISS_TEXT'),
            ],
            'en' => [
                'ok'    => (int) ($item->en_count ?? 0) > 0,
                'label' => Text::_('COM_PZS_COMPLETENESS_MISS_EN'),
            ],
        ];

        $total         = \count($checks);
        $score         = 0;
        $missing       = [];
        $missingLabels = [];

        foreach ($checks as $key => $check) {
            if ($check['ok']) {
                $score++;
            } else {
                $missing[]       = $key;
                $missingLabels[] = $check['label'];
            }
        }

        if ($mode === 'verified') {
            $status     = 'verified';
            $badgeClass = 'bg-success';
            $label      = Text::sprintf('COM_PZS_COMPLETENESS_VERIFIED_SCORE', $score, $total);
        } elseif ($mode === 'needs_data') {
            $status     = 'incomplete';
            $badgeClass = 'bg-danger';
            $label      = Text::sprintf('COM_PZS_COMPLETENESS_NEEDS_DATA_SCORE', $score, $total);
        } elseif ($missing === []) {
            $status     = 'complete';
            $badgeClass = 'bg-success';
            $label      = Text::sprintf('COM_PZS_COMPLETENESS_COMPLETE_SCORE', $score, $total);
        } elseif ($score >= 7) {
            $status     = 'incomplete';
            $badgeClass = 'bg-warning text-dark';
            $label      = Text::sprintf('COM_PZS_COMPLETENESS_PARTIAL_SCORE', $score, $total);
        } else {
            $status     = 'incomplete';
            $badgeClass = 'bg-danger';
            $label      = Text::sprintf('COM_PZS_COMPLETENESS_LOW_SCORE', $score, $total);
        }

        return [
            'mode'           => $mode,
            'status'         => $status,
            'score'          => $score,
            'total'          => $total,
            'missing'        => $missing,
            'missing_labels' => $missingLabels,
            'note'           => $note,
            'source_url'     => $sourceUrl,
            'badge_class'    => $badgeClass,
            'label'          => $label,
        ];
    }
}
