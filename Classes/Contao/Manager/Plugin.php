<?php

/**
 * @package     LoadSpinner
 * @since       25.11.2024 - 15:00
 * @author      Patrick Froch <info@netgroup.de>
 * @see         http://www.netgroup.de
 * @copyright   NetGroup GmbH 2024
 * @license     EULA
 */

declare(strict_types=1);

namespace NetGroup\LoadSpinner\Classes\Contao\Manager;

use Contao\CoreBundle\ContaoCoreBundle;
use Contao\ManagerPlugin\Bundle\BundlePluginInterface;
use Contao\ManagerPlugin\Bundle\Config\BundleConfig;
use Contao\ManagerPlugin\Bundle\Config\ConfigInterface;
use Contao\ManagerPlugin\Bundle\Parser\ParserInterface;
use NetGroup\LoadSpinner\NetGroupLoadSpinnerBundle;

class Plugin implements BundlePluginInterface
{


    /**
     * @param ParserInterface $parser
     * @return array|ConfigInterface[]
     */
    public function getBundles(ParserInterface $parser)
    {
        return [BundleConfig::create(NetGroupLoadSpinnerBundle::class)->setLoadAfter([ContaoCoreBundle::class])];
    }
}
