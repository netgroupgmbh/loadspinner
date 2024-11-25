<?php

/**
 * @package     LoadSpinner
 * @since       25.11.2024 - 15:00
 * @author      Patrick Froch <info@netgroup.de>
 * @see         http://www.netgroup.de
 * @copyright   NetGroup GmbH 2024
 * @license     EULA
 */

declare(strict_types = 1);

namespace NetGroup\LoadSpinner\DependencyInjection;

use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;
use Symfony\Component\DependencyInjection\Loader\YamlFileLoader;

class NetGroupLoadSpinnerExtension extends Extension
{


    /**
     * Lädt die Konfigurationen
     * @param array            $mergedConfig
     * @param ContainerBuilder $container
     * @throws \Exception
     */
    public function load(array $mergedConfig, ContainerBuilder $container): void
    {
        $files = [
            'callbacks.yml',
            'commands.yml',
            'controller.yml',
            'hooks.yml',
            'listener.yml',
            'services.yml'
        ];

        $loader = new YamlFileLoader(
            $container,
            new FileLocator(__DIR__ . '/../Resources/config')
        );

        foreach ($files as $file) {
            if (\is_file(__DIR__ . "/../Resources/config/$file")) {
                $loader->load($file);
            }
        }
    }
}
