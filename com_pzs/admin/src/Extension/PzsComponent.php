<?php

/**
 * @package     Pzs.Component.Pzs
 * @subpackage  Administrator
 * @license     GNU General Public License version 2 or later
 */

namespace Pzs\Component\Pzs\Administrator\Extension;

\defined('_JEXEC') or die;

use Joomla\CMS\Association\AssociationServiceInterface;
use Joomla\CMS\Association\AssociationServiceTrait;
use Joomla\CMS\Categories\CategoryServiceInterface;
use Joomla\CMS\Categories\CategoryServiceTrait;
use Joomla\CMS\Component\Router\RouterServiceInterface;
use Joomla\CMS\Component\Router\RouterServiceTrait;
use Joomla\CMS\Extension\BootableExtensionInterface;
use Joomla\CMS\Extension\MVCComponent;
use Joomla\CMS\HTML\HTMLRegistryAwareTrait;
use Psr\Container\ContainerInterface;

class PzsComponent extends MVCComponent implements
    BootableExtensionInterface,
    CategoryServiceInterface,
    AssociationServiceInterface,
    RouterServiceInterface
{
    use AssociationServiceTrait;
    use CategoryServiceTrait;
    use HTMLRegistryAwareTrait;
    use RouterServiceTrait;

    public function boot(ContainerInterface $container): void
    {
    }

    protected function getTableNameForSection(?string $section = null): string
    {
        return 'pzs_exhibits';
    }

    protected function getStateColumnForSection(?string $section = null): string
    {
        return 'state';
    }
}
