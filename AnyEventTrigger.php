<?php

/**
 * Matomo - free/libre analytics platform
 *
 * @link    https://matomo.org
 * @license https://www.gnu.org/licenses/gpl-3.0.html GPL v3 or later
 */

namespace Piwik\Plugins\AnyEventTrigger;

class AnyEventTrigger extends \Piwik\Plugin
{
    public function registerEvents()
    {
        return [
            'Translate.getClientSideTranslationKeys' => 'getClientSideTranslationKeys',
        ];
    }

    public function getClientSideTranslationKeys(&$translationKeys)
    {
        $translationKeys[] = 'AnyEventTrigger_Name';
        $translationKeys[] = 'AnyEventTrigger_Description';
        $translationKeys[] = 'AnyEventTrigger_Help';
    }
}
