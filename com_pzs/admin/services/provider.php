<?php

/**
 * @package     Pzs.Component.Pzs
 * @subpackage  Administrator
 * @license     GNU General Public License version 2 or later
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Association\AssociationExtensionInterface;
use Joomla\CMS\Categories\CategoryFactoryInterface;
use Joomla\CMS\Component\Router\RouterFactoryInterface;
use Joomla\CMS\Dispatcher\ComponentDispatcherFactoryInterface;
use Joomla\CMS\Extension\ComponentInterface;
use Joomla\CMS\Extension\Service\Provider\CategoryFactory;
use Joomla\CMS\Extension\Service\Provider\ComponentDispatcherFactory;
use Joomla\CMS\Extension\Service\Provider\MVCFactory;
use Joomla\CMS\Extension\Service\Provider\RouterFactory;
use Joomla\CMS\HTML\Registry;
use Joomla\CMS\MVC\Factory\MVCFactoryInterface;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use Pzs\Component\Pzs\Administrator\Extension\PzsComponent;
use Pzs\Component\Pzs\Administrator\Helper\AssociationsHelper;

return new class () implements ServiceProviderInterface {
    public function register(Container $container): void
    {
        $container->set(AssociationExtensionInterface::class, new AssociationsHelper());

        $container->registerServiceProvider(new CategoryFactory('\\Pzs\\Component\\Pzs'));
        $container->registerServiceProvider(new MVCFactory('\\Pzs\\Component\\Pzs'));
        $container->registerServiceProvider(new ComponentDispatcherFactory('\\Pzs\\Component\\Pzs'));
        $container->registerServiceProvider(new RouterFactory('\\Pzs\\Component\\Pzs'));

        $container->set(
            ComponentInterface::class,
            static function (Container $container): PzsComponent {
                $component = new PzsComponent($container->get(ComponentDispatcherFactoryInterface::class));
                $component->setRegistry($container->get(Registry::class));
                $component->setMVCFactory($container->get(MVCFactoryInterface::class));
                $component->setCategoryFactory($container->get(CategoryFactoryInterface::class));
                $component->setAssociationExtension($container->get(AssociationExtensionInterface::class));
                $component->setRouterFactory($container->get(RouterFactoryInterface::class));

                return $component;
            }
        );
    }
};
