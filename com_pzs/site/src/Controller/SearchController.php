<?php

namespace Pzs\Component\Pzs\Site\Controller;

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Joomla\Component\Content\Site\Helper\RouteHelper as ContentRouteHelper;
use Joomla\Database\DatabaseInterface;
use Pzs\Component\Pzs\Administrator\Helper\TranslationHelper;
use Pzs\Component\Pzs\Site\Helper\DictionaryHelper;

class SearchController extends BaseController
{
    public function suggest(): void
    {
        $app     = Factory::getApplication();
        $input   = $app->getInput();
        $q       = trim((string) $input->getString('q', ''));
        $langTag = $app->getLanguage()->getTag();
        $root    = rtrim(Uri::root(), '/') . '/';

        $db = Factory::getContainer()->get(DatabaseInterface::class);

        $exhibits     = [];
        $articles     = [];
        $publications = [];
        $taxonomies   = [];

        // 1. Exhibits
        $eq = $db->createQuery()
            ->select([
                'a.id', 'a.title', 'a.alias', 'a.catalog_code', 'a.dating_label', 'a.main_image',
                'a.culture_id', 'a.museum_id',
                'c.title AS culture_title', 'm.short_name AS museum_short',
            ])
            ->from($db->quoteName('#__pzs_exhibits', 'a'))
            ->leftJoin($db->quoteName('#__pzs_cultures', 'c') . ' ON c.id = a.culture_id')
            ->leftJoin($db->quoteName('#__pzs_museums', 'm') . ' ON m.id = a.museum_id')
            ->where('a.state = 1')
            ->where("(a.language = '*' OR a.language = :lang)")
            ->bind(':lang', $langTag);

        if (mb_strlen($q) >= 2) {
            $like = '%' . $q . '%';
            if ($langTag === 'en-GB') {
                $eq->leftJoin(
                    $db->quoteName('#__pzs_translations', 'tr')
                    . " ON tr.entity_type = 'exhibit' AND tr.entity_id = a.id AND tr.lang_code = 'en-GB'"
                );
                $eq->where('(a.title LIKE :q1 OR a.catalog_code LIKE :q2 OR a.inventory_number LIKE :q3 OR a.introtext LIKE :q4 OR JSON_EXTRACT(tr.fields, "$.title") LIKE :q5)');
                $eq->bind(':q1', $like)->bind(':q2', $like)->bind(':q3', $like)->bind(':q4', $like)->bind(':q5', $like);
            } else {
                $eq->where('(a.title LIKE :q1 OR a.catalog_code LIKE :q2 OR a.inventory_number LIKE :q3 OR a.introtext LIKE :q4)');
                $eq->bind(':q1', $like)->bind(':q2', $like)->bind(':q3', $like)->bind(':q4', $like);
            }
            $eq->order('(a.catalog_code LIKE :exact_q) DESC, (a.title LIKE :exact_q2) DESC, a.id DESC')
                ->bind(':exact_q', $like)->bind(':exact_q2', $like)
                ->setLimit(6);
        } else {
            $eq->where("a.main_image <> ''")
                ->order('a.featured DESC, a.id DESC')
                ->setLimit(4);
        }

        $exRows = $db->setQuery($eq)->loadObjectList() ?: [];
        if ($exRows) {
            TranslationHelper::applyToExhibits($exRows);
            foreach ($exRows as $row) {
                $teaser = DictionaryHelper::getTeaserImage($row);
                $img    = $teaser['path'] !== '' ? $root . $teaser['path'] : '';
                $exhibits[] = [
                    'id'       => (int) $row->id,
                    'code'     => (string) ($row->catalog_code ?? ''),
                    'title'    => (string) $row->title,
                    'meta'     => trim(implode(' · ', array_filter([$row->culture_title ?? '', $row->dating_label ?? '', $row->museum_short ?? '']))),
                    'image'    => $img,
                    'is_orig'  => (bool) $teaser['isOriginal'],
                    'url'      => Route::_('index.php?option=com_pzs&view=exhibit&id=' . (int) $row->id . ':' . $row->alias),
                ];
            }
        }

        if (mb_strlen($q) >= 2) {
            $like = '%' . $q . '%';

            // 2. Articles (Blog & Info)
            $aq = $db->createQuery()
                ->select(['a.id', 'a.title', 'a.alias', 'a.catid', 'a.language', 'a.images', 'cat.title AS category_title'])
                ->from($db->quoteName('#__content', 'a'))
                ->leftJoin($db->quoteName('#__categories', 'cat') . ' ON cat.id = a.catid')
                ->where('a.state = 1')
                ->where("(a.language = '*' OR a.language = :alang)")
                ->bind(':alang', $langTag)
                ->where('(a.title LIKE :aq1 OR a.introtext LIKE :aq2 OR a.fulltext LIKE :aq3)')
                ->bind(':aq1', $like)->bind(':aq2', $like)->bind(':aq3', $like)
                ->order('a.publish_up DESC, a.id DESC')
                ->setLimit(4);

            foreach ($db->setQuery($aq)->loadObjectList() ?: [] as $row) {
                $imgs   = json_decode((string) ($row->images ?? '{}'), true) ?: [];
                $imgRaw = (string) (($imgs['image_intro'] ?? '') ?: ($imgs['image_fulltext'] ?? ''));
                $img    = $imgRaw !== '' ? $root . ltrim((string) strtok($imgRaw, '#'), '/') : '';
                $articles[] = [
                    'title' => (string) $row->title,
                    'meta'  => (string) ($row->category_title ?? ''),
                    'image' => $img,
                    'url'   => Route::_(ContentRouteHelper::getArticleRoute((int) $row->id . ':' . $row->alias, (int) $row->catid, $row->language)),
                ];
            }

            // 3. Publications
            $pq = $db->createQuery()
                ->select(['a.id', 'a.title', 'a.authors', 'a.year', 'a.cover_image'])
                ->from($db->quoteName('#__pzs_publications', 'a'))
                ->where('a.state = 1');
            if ($langTag === 'en-GB') {
                $pq->leftJoin(
                    $db->quoteName('#__pzs_translations', 'ptr')
                    . " ON ptr.entity_type = 'publication' AND ptr.entity_id = a.id AND ptr.lang_code = 'en-GB'"
                );
                $pq->where('(a.title LIKE :pq1 OR a.authors LIKE :pq2 OR a.publisher LIKE :pq3 OR JSON_EXTRACT(ptr.fields, "$.title") LIKE :pq4)')
                    ->bind(':pq1', $like)->bind(':pq2', $like)->bind(':pq3', $like)->bind(':pq4', $like);
            } else {
                $pq->where('(a.title LIKE :pq1 OR a.authors LIKE :pq2 OR a.publisher LIKE :pq3)')
                    ->bind(':pq1', $like)->bind(':pq2', $like)->bind(':pq3', $like);
            }
            $pq->order('a.year DESC, a.id DESC')->setLimit(4);

            $pubRows = $db->setQuery($pq)->loadObjectList() ?: [];
            TranslationHelper::applyToList('publication', $pubRows);
            foreach ($pubRows as $row) {
                $covRaw = ltrim((string) strtok((string) ($row->cover_image ?? ''), '#'), '/');
                $publications[] = [
                    'title' => (string) $row->title,
                    'meta'  => trim(implode(' · ', array_filter([$row->authors ?? '', $row->year ? (string) $row->year : '']))),
                    'image' => $covRaw !== '' ? $root . $covRaw : '',
                    'url'   => Route::_('index.php?option=com_pzs&view=publication&id=' . (int) $row->id),
                ];
            }

            // 4. Cultures & Landings
            $cq = $db->createQuery()
                ->select(['id', 'title', 'alias', 'dating_label'])
                ->from($db->quoteName('#__pzs_cultures'))
                ->where('state = 1')
                ->where('(title LIKE :cq1 OR summary LIKE :cq2)')
                ->bind(':cq1', $like)->bind(':cq2', $like)
                ->setLimit(3);
            $cRows = $db->setQuery($cq)->loadObjectList() ?: [];
            TranslationHelper::applyToList('culture', $cRows);
            foreach ($cRows as $row) {
                $taxonomies[] = [
                    'title' => (string) $row->title,
                    'meta'  => (string) ($row->dating_label ?? ''),
                    'url'   => Route::_('index.php?option=com_pzs&view=culture&id=' . (int) $row->id . ':' . $row->alias),
                ];
            }

            $lq = $db->createQuery()
                ->select(['id', 'title', 'alias', 'eyebrow'])
                ->from($db->quoteName('#__pzs_landings'))
                ->where('state = 1')
                ->where('(title LIKE :lq1 OR introtext LIKE :lq2)')
                ->bind(':lq1', $like)->bind(':lq2', $like)
                ->setLimit(3);
            $lRows = $db->setQuery($lq)->loadObjectList() ?: [];
            TranslationHelper::applyToList('landing', $lRows);
            foreach ($lRows as $row) {
                $taxonomies[] = [
                    'title' => (string) $row->title,
                    'meta'  => (string) ($row->eyebrow ?? ''),
                    'url'   => Route::_('index.php?option=com_pzs&view=landing&id=' . (int) $row->id . ':' . $row->alias),
                ];
            }
        }

        $total = count($exhibits) + count($articles) + count($publications) + count($taxonomies);

        $app->setHeader('Content-Type', 'application/json; charset=utf-8', true);
        echo json_encode([
            'ok'         => true,
            'q'          => $q,
            'total'      => $total,
            'catalogUrl' => Route::_('index.php?option=com_pzs&view=exhibits') . ($q !== '' ? '?q=' . rawurlencode($q) : ''),
            'groups'     => [
                'exhibits'     => $exhibits,
                'articles'     => $articles,
                'publications' => $publications,
                'taxonomies'   => $taxonomies,
            ],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        $app->close();
    }
}
