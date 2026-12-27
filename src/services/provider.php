<?php

/**
 * @package     Security.txt
 *
 * @copyright   (C) 2026 Justas Arbatauskis
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Extension\PluginInterface;
use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use Joomla\Event\DispatcherInterface;
use KokybiskaSvetaine\Plugin\System\SecurityTxt\Extension\SecurityTxt;

return new class () implements ServiceProviderInterface {
    public function register(Container $container): void
    {
        $container->set(
            PluginInterface::class,
            function (Container $container) {
                $plugin = new SecurityTxt(
                    $container->get(DispatcherInterface::class),
                    (array) PluginHelper::getPlugin('system', 'securitytxt')
                );
                $plugin->setApplication(Factory::getApplication());

                return $plugin;
            }
        );
    }
};
