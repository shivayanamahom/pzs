<?php

namespace Pzs\Component\Pzs\Site\Model;

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;
use Joomla\Database\ParameterType;
use Pzs\Component\Pzs\Administrator\Helper\TranslationHelper;

class PublicationModel extends BaseDatabaseModel
{
    public function getItem(?int $pk = null): ?object
    {
        $id = $pk ?: Factory::getApplication()->getInput()->getInt('id', 0);
        if ($id <= 0) {
            return null;
        }

        $db  = $this->getDatabase();
        $row = $db->setQuery(
            $db->createQuery()
                ->select('*')
                ->from($db->quoteName('#__pzs_publications'))
                ->where($db->quoteName('id') . ' = :id')
                ->where('state = 1')
                ->bind(':id', $id, ParameterType::INTEGER)
        )->loadObject();

        if (!$row) {
            return null;
        }

        TranslationHelper::applyToList('publication', [$row]);

        $langTag = Factory::getApplication()->getLanguage()->getTag();
        $exQ     = $db->createQuery()
            ->select([
                'a.*',
                $db->quoteName('ep.pages_ref'),
                $db->quoteName('c.title', 'culture_title'),
                $db->quoteName('c.color_hex', 'culture_color'),
                $db->quoteName('s.title', 'site_title'),
                $db->quoteName('m.short_name', 'museum_short'),
            ])
            ->from($db->quoteName('#__pzs_exhibit_publications', 'ep'))
            ->innerJoin($db->quoteName('#__pzs_exhibits', 'a') . ' ON a.id = ep.exhibit_id')
            ->leftJoin($db->quoteName('#__pzs_cultures', 'c') . ' ON c.id = a.culture_id')
            ->leftJoin($db->quoteName('#__pzs_sites', 's') . ' ON s.id = a.site_id')
            ->leftJoin($db->quoteName('#__pzs_museums', 'm') . ' ON m.id = a.museum_id')
            ->where($db->quoteName('ep.publication_id') . ' = :pid')
            ->where('a.state = 1')
            ->where("(a.language = '*' OR a.language = :lang)")
            ->bind(':pid', $id, ParameterType::INTEGER)
            ->bind(':lang', $langTag)
            ->order('a.featured DESC, a.catalog_code ASC');

        $exhibits = $db->setQuery($exQ)->loadObjectList() ?: [];
        TranslationHelper::applyToExhibits($exhibits);

        $row->exhibits = $exhibits;

        return $row;
    }
}
