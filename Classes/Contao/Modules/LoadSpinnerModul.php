<?php

/**
 * @since       25.11.2024 - 15:28
 * @author      Patrick Froch <info@netgroup.de>
 * @see         http://www.netgroup.de
 * @copyright   NetGroup GmbH 2024
 * @license     EULA
 */

declare(strict_types=1);

namespace NetGroup\LoadSpinner\Classes\Contao\Modules;

use Contao\BackendTemplate;
use Contao\Module;
use Contao\System;
use Esit\Scopehelper\Classes\Services\Helper\ScopeHelper;

class LoadSpinnerModul extends Module
{


    /**
	 * Template
	 * @var string
	 */
	protected $strTemplate = 'mod_ng_spinner';


	/**
	 * Generate module
	 */
	public function generate(): string
	{
        $sh = System::getContainer()->get(ScopeHelper::class);

        if (null !== $sh && $sh->isBackend()){
            // Backend-Ausgabe
            $objTemplate            = new BackendTemplate('be_wildcard');
            $objTemplate->wildcard  = '### FRONTEND MODUL ###';
            $objTemplate->title     = $this->headline;
            $objTemplate->id        = $this->id;
            $objTemplate->link      = $this->name;
            $objTemplate->href      = 'contao/main.php?do=themes&amp;table=tl_module&amp;act=edit&amp;id=' . $this->id;

            return $objTemplate->parse();
        }

        $GLOBALS['TL_BODY'][]   = '<script src="bundles/netgrouploadspinner/js/LoadSpinner.js"></script>';
        $GLOBALS['TL_CSS'][]    = 'bundles/netgrouploadspinner/css/spinner.css';

        return parent::generate();
	}


	/**
	 * Generate the module
	 */
	protected function compile(): void
	{
	}
}
