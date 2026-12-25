<?php

namespace Pzs\Component\Pzs\Site\Service;

\defined('_JEXEC') or die;

use Joomla\CMS\Application\SiteApplication;
use Joomla\CMS\Categories\CategoryFactoryInterface;
use Joomla\CMS\Component\Router\RouterView;
use Joomla\CMS\Component\Router\RouterViewConfiguration;
use Joomla\CMS\Component\Router\Rules\MenuRules;
use Joomla\CMS\Component\Router\Rules\NomenuRules;
use Joomla\CMS\Component\Router\Rules\StandardRules;
use Joomla\CMS\Menu\AbstractMenu;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;

class Router extends RouterView
{
    private DatabaseInterface $db;

    public function __construct(
        SiteApplication $app,
        AbstractMenu $menu,
        CategoryFactoryInterface $categoryFactory,
        DatabaseInterface $db
    ) {
        $this->db = $db;

        $exhibits = new RouterViewConfiguration('exhibits');
        $exhibits->addLayout('iconography');
        $this->registerView($exhibits);

        $landing = new RouterViewConfiguration('landing');
        $landing->setKey('id')->setParent($exhibits);
        $this->registerView($landing);

        $exhibit = new RouterViewConfiguration('exhibit');
        $exhibit->setKey('id')->setParent($exhibits);
        $this->registerView($exhibit);

        $this->registerView(new RouterViewConfiguration('map'));
        $this->registerView(new RouterViewConfiguration('compare'));
        $this->registerView(new RouterViewConfiguration('museums'));
        $cultures = new RouterViewConfiguration('cultures');
        $this->registerView($cultures);

        $culture = new RouterViewConfiguration('culture');
        $culture->setKey('id')->setParent($cultures);
        $this->registerView($culture);

        $publications = new RouterViewConfiguration('publications');
        $this->registerView($publications);

        $publication = new RouterViewConfiguration('publication');
        $publication->setKey('id')->setParent($publications);
        $this->registerView($publication);

        parent::__construct($app, $menu);

        $this->attachRule(new MenuRules($this));
        $this->attachRule(new StandardRules($this));
        $this->attachRule(new NomenuRules($this));
    }

    public function getPublicationSegment(string $id, array $query): array
    {
        if (str_contains($id, ':')) {
            [$numId, $alias] = explode(':', $id, 2);

            return [(int) $numId => $alias];
        }

        $numId = (int) $id;
        $q     = $this->db->createQuery()
            ->select($this->db->quoteName('alias'))
            ->from($this->db->quoteName('#__pzs_publications'))
            ->where($this->db->quoteName('id') . ' = :id')
            ->bind(':id', $numId, ParameterType::INTEGER);
        $alias = (string) $this->db->setQuery($q)->loadResult();

        return [$numId => $alias ?: $id];
    }

    public function getPublicationId(string $segment, array $query): int|false
    {
        $q = $this->db->createQuery()
            ->select($this->db->quoteName('id'))
            ->from($this->db->quoteName('#__pzs_publications'))
            ->where($this->db->quoteName('alias') . ' = :alias')
            ->where($this->db->quoteName('state') . ' = 1')
            ->bind(':alias', $segment);

        return (int) $this->db->setQuery($q)->loadResult() ?: false;
    }

    public function getCultureSegment(string $id, array $query): array
    {
        if (str_contains($id, ':')) {
            [$numId, $alias] = explode(':', $id, 2);

            return [(int) $numId => $alias];
        }

        $numId = (int) $id;
        $q     = $this->db->createQuery()
            ->select($this->db->quoteName('alias'))
            ->from($this->db->quoteName('#__pzs_cultures'))
            ->where($this->db->quoteName('id') . ' = :id')
            ->bind(':id', $numId, ParameterType::INTEGER);
        $alias = (string) $this->db->setQuery($q)->loadResult();

        return [$numId => $alias ?: $id];
    }

    public function getCultureId(string $segment, array $query): int|false
    {
        $q = $this->db->createQuery()
            ->select($this->db->quoteName('id'))
            ->from($this->db->quoteName('#__pzs_cultures'))
            ->where($this->db->quoteName('alias') . ' = :alias')
            ->where($this->db->quoteName('state') . ' = 1')
            ->bind(':alias', $segment);

        return (int) $this->db->setQuery($q)->loadResult() ?: false;
    }

    public function getLandingSegment(string $id, array $query): array
    {
        if (str_contains($id, ':')) {
            [$numId, $alias] = explode(':', $id, 2);

            return [(int) $numId => $alias];
        }

        $numId = (int) $id;
        $q     = $this->db->createQuery()
            ->select($this->db->quoteName('alias'))
            ->from($this->db->quoteName('#__pzs_landings'))
            ->where($this->db->quoteName('id') . ' = :id')
            ->bind(':id', $numId, ParameterType::INTEGER);
        $alias = (string) $this->db->setQuery($q)->loadResult();

        return [$numId => $alias ?: $id];
    }

    public function getLandingId(string $segment, array $query): int|false
    {
        $q = $this->db->createQuery()
            ->select($this->db->quoteName('id'))
            ->from($this->db->quoteName('#__pzs_landings'))
            ->where($this->db->quoteName('alias') . ' = :alias')
            ->where($this->db->quoteName('state') . ' = 1')
            ->bind(':alias', $segment);

        return (int) $this->db->setQuery($q)->loadResult() ?: false;
    }

    public function getExhibitSegment(string $id, array $query): array
    {
        if (str_contains($id, ':')) {
            [$numId, $alias] = explode(':', $id, 2);

            return [(int) $numId => $alias];
        }

        $numId = (int) $id;
        $q     = $this->db->createQuery()
            ->select($this->db->quoteName('alias'))
            ->from($this->db->quoteName('#__pzs_exhibits'))
            ->where($this->db->quoteName('id') . ' = :id')
            ->bind(':id', $numId, ParameterType::INTEGER);
        $alias = (string) $this->db->setQuery($q)->loadResult();

        return [$numId => $alias ?: $id];
    }

    public function getExhibitId(string $segment, array $query): int|false
    {
        $q = $this->db->createQuery()
            ->select($this->db->quoteName('id'))
            ->from($this->db->quoteName('#__pzs_exhibits'))
            ->where($this->db->quoteName('alias') . ' = :alias')
            ->bind(':alias', $segment);

        return (int) $this->db->setQuery($q)->loadResult() ?: false;
    }
}
