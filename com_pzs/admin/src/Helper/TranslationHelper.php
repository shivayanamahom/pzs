<?php

namespace Pzs\Component\Pzs\Administrator\Helper;

\defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;

final class TranslationHelper
{
    /**
     * Язык сайта по умолчанию (например, ru-RU). Для него переводы лежат в основных таблицах.
     */
    public static function getDefaultSiteLanguage(): string
    {
        $params = ComponentHelper::getParams('com_languages');

        return (string) $params->get('site', 'ru-RU');
    }

    /**
     * Все опубликованные языки контента Joomla (#__languages), кроме базового языка сайта.
     * При добавлении нового языка (например, zh-CN) вкладка в админке появляется автоматически.
     *
     * @return array<int, object>
     */
    public static function getSecondaryLanguages(): array
    {
        $db      = Factory::getContainer()->get(DatabaseInterface::class);
        $default = self::getDefaultSiteLanguage();

        $q = $db->createQuery()
            ->select($db->quoteName(['lang_code', 'title', 'title_native', 'sef']))
            ->from($db->quoteName('#__languages'))
            ->where($db->quoteName('published') . ' = 1')
            ->where($db->quoteName('lang_code') . ' <> :def')
            ->bind(':def', $default)
            ->order($db->quoteName('ordering') . ' ASC');

        return $db->setQuery($q)->loadObjectList() ?: [];
    }

    /**
     * Схема переводимых текстовых и научных полей для каждой сущности.
     *
     * @return array<string, array{label: string, type: string}>
     */
    public static function getFieldSchema(string $entityType): array
    {
        return match ($entityType) {
            'exhibit' => [
                'title'        => ['label' => 'Название (Title)', 'type' => 'text'],
                'alt_names'    => ['label' => 'Альтернативные / историографические названия', 'type' => 'text'],
                'dating_label' => ['label' => 'Текстовая датировка (напр. 6th–8th c. CE)', 'type' => 'text'],
                'introtext'    => ['label' => 'Краткое описание (HTML)', 'type' => 'textarea'],
                'fulltext'     => ['label' => 'Научное описание и анализ (HTML)', 'type' => 'textarea_lg'],
                'material'     => ['label' => 'Материал / сплав', 'type' => 'text'],
                'technique'    => ['label' => 'Техника изготовления', 'type' => 'text'],
                'discoverer'      => ['label' => 'Автор находки / раскопок', 'type' => 'text'],
                'collection_name' => ['label' => 'Историческая коллекция', 'type' => 'text'],
                'preservation'    => ['label' => 'Сохранность', 'type' => 'text'],
                'mount_type'      => ['label' => 'Тип крепления', 'type' => 'text'],
                'metadesc'        => ['label' => 'Meta Description', 'type' => 'textarea'],
            ],
            'site' => [
                'title'       => ['label' => 'Название памятника', 'type' => 'text'],
                'region'      => ['label' => 'Регион', 'type' => 'text'],
                'district'    => ['label' => 'Район', 'type' => 'text'],
                'locality'    => ['label' => 'Населённый пункт (село / деревня)', 'type' => 'text'],
                'river_basin' => ['label' => 'Речной бассейн', 'type' => 'text'],
                'description' => ['label' => 'Описание памятника (HTML)', 'type' => 'textarea_lg'],
            ],
            'culture' => [
                'title'            => ['label' => 'Название культуры', 'type' => 'text'],
                'dating_label'     => ['label' => 'Текстовая датировка', 'type' => 'text'],
                'areal'            => ['label' => 'Географический ареал', 'type' => 'text'],
                'summary'          => ['label' => 'Краткая характеристика', 'type' => 'textarea'],
                'metalwork_traits' => ['label' => 'Особенности металлопластики', 'type' => 'textarea'],
                'description'      => ['label' => 'Полное описание (HTML)', 'type' => 'textarea_lg'],
                'metatitle'        => ['label' => 'Meta Title', 'type' => 'text'],
                'metadesc'         => ['label' => 'Meta Description', 'type' => 'textarea'],
            ],
            'museum' => [
                'title'      => ['label' => 'Полное название музея', 'type' => 'text'],
                'short_name' => ['label' => 'Аббревиатура', 'type' => 'text'],
                'city'       => ['label' => 'Город', 'type' => 'text'],
            ],
            'landing' => [
                'title'     => ['label' => 'Заголовок H1', 'type' => 'text'],
                'eyebrow'   => ['label' => 'Надзаголовок (eyebrow)', 'type' => 'text'],
                'introtext' => ['label' => 'Вводный текст под H1 (HTML)', 'type' => 'textarea'],
                'fulltext'  => ['label' => 'Нижний научный текст (HTML)', 'type' => 'textarea_lg'],
                'metatitle' => ['label' => 'Meta Title', 'type' => 'text'],
                'metadesc'  => ['label' => 'Meta Description', 'type' => 'textarea'],
            ],
            'publication' => [
                'title'      => ['label' => 'Название публикации', 'type' => 'text'],
                'authors'    => ['label' => 'Авторы', 'type' => 'text'],
                'publisher'  => ['label' => 'Издательство / журнал', 'type' => 'text'],
                'annotation' => ['label' => 'Аннотация', 'type' => 'textarea_lg'],
            ],
            default => [],
        };
    }

    /**
     * Загрузить все переводы сущности для админки: [lang_code => [field => value]].
     */
    public static function loadForAdmin(string $entityType, int $entityId): array
    {
        if ($entityId <= 0) {
            return [];
        }

        $db = Factory::getContainer()->get(DatabaseInterface::class);
        $q  = $db->createQuery()
            ->select($db->quoteName(['lang_code', 'fields']))
            ->from($db->quoteName('#__pzs_translations'))
            ->where($db->quoteName('entity_type') . ' = :type')
            ->where($db->quoteName('entity_id') . ' = :id')
            ->bind(':type', $entityType)
            ->bind(':id', $entityId, ParameterType::INTEGER);

        $out = [];
        foreach ($db->setQuery($q)->loadObjectList() ?: [] as $row) {
            $out[$row->lang_code] = json_decode((string) $row->fields, true) ?: [];
        }

        return $out;
    }

    /**
     * Сохранить переводы сущности из POST массива pzs_translations[lang_code][field].
     */
    public static function saveFromAdmin(string $entityType, int $entityId, array $translations): void
    {
        if ($entityId <= 0) {
            return;
        }

        $schema = self::getFieldSchema($entityType);
        if (!$schema) {
            return;
        }

        $db = Factory::getContainer()->get(DatabaseInterface::class);

        foreach ($translations as $langCode => $fields) {
            $langCode = trim((string) $langCode);
            if ($langCode === '' || !\is_array($fields)) {
                continue;
            }

            $clean = [];
            foreach ($schema as $key => $_meta) {
                $val = trim((string) ($fields[$key] ?? ''));
                if ($val !== '') {
                    $clean[$key] = $val;
                }
            }

            $del = $db->createQuery()
                ->delete($db->quoteName('#__pzs_translations'))
                ->where($db->quoteName('entity_type') . ' = :t')
                ->where($db->quoteName('entity_id') . ' = :id')
                ->where($db->quoteName('lang_code') . ' = :l')
                ->bind(':t', $entityType)
                ->bind(':id', $entityId, ParameterType::INTEGER)
                ->bind(':l', $langCode);
            $db->setQuery($del)->execute();

            if ($clean) {
                $obj = (object) [
                    'entity_type' => $entityType,
                    'entity_id'   => $entityId,
                    'lang_code'   => $langCode,
                    'fields'      => json_encode($clean, JSON_UNESCAPED_UNICODE),
                ];
                $db->insertObject('#__pzs_translations', $obj);
            }
        }
    }

    /**
     * Пакетное наложение переводов на массив объектов (0 запросов на базовом языке).
     *
     * @param array<int, object>    $items
     * @param array<string, string> $fieldMap [translation_key => object_property]
     */
    public static function applyToList(
        string $entityType,
        array $items,
        ?string $langTag = null,
        string $idProp = 'id',
        array $fieldMap = []
    ): void {
        if (!$items) {
            return;
        }

        $lang = $langTag ?: Factory::getApplication()->getLanguage()->getTag();
        if (strcasecmp($lang, self::getDefaultSiteLanguage()) === 0) {
            return;
        }

        $ids = [];
        foreach ($items as $item) {
            $id = (int) ($item->$idProp ?? 0);
            if ($id > 0) {
                $ids[$id] = $id;
            }
        }
        if (!$ids) {
            return;
        }

        $db = Factory::getContainer()->get(DatabaseInterface::class);
        $q  = $db->createQuery()
            ->select($db->quoteName(['entity_id', 'fields']))
            ->from($db->quoteName('#__pzs_translations'))
            ->where($db->quoteName('entity_type') . ' = :type')
            ->where($db->quoteName('lang_code') . ' = :lang')
            ->whereIn($db->quoteName('entity_id'), array_values($ids))
            ->bind(':type', $entityType)
            ->bind(':lang', $lang);

        $map = [];
        foreach ($db->setQuery($q)->loadObjectList() ?: [] as $row) {
            $map[(int) $row->entity_id] = json_decode((string) $row->fields, true) ?: [];
        }
        if (!$map) {
            return;
        }

        foreach ($items as $item) {
            $id = (int) ($item->$idProp ?? 0);
            if (!isset($map[$id])) {
                continue;
            }
            foreach ($map[$id] as $key => $val) {
                if ($val === '' || $val === null) {
                    continue;
                }
                $prop = $fieldMap[$key] ?? ($fieldMap ? null : $key);
                if ($prop !== null && property_exists($item, $prop)) {
                    $item->$prop = $val;
                }
            }
        }
    }

    /**
     * Пакетный перевод экспонатов вместе со связанными культурами, памятниками и музеями.
     *
     * @param array<int, object> $items
     */
    public static function applyToExhibits(array $items, ?string $langTag = null): void
    {
        if (!$items) {
            return;
        }

        self::applyToList('exhibit', $items, $langTag, 'id');
        self::applyToList('culture', $items, $langTag, 'culture_id', [
            'title'        => 'culture_title',
            'dating_label' => 'culture_dating',
        ]);
        self::applyToList('site', $items, $langTag, 'site_id', [
            'title'       => 'site_title',
            'region'      => 'site_region',
            'district'    => 'site_district',
            'locality'    => 'site_locality',
            'river_basin' => 'site_basin',
        ]);
        self::applyToList('museum', $items, $langTag, 'museum_id', [
            'title'      => 'museum_title',
            'short_name' => 'museum_short',
            'city'       => 'museum_city',
        ]);
    }
}
