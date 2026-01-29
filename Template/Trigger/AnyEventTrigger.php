<?php

/**
 * Matomo - free/libre analytics platform
 *
 * @link    https://matomo.org
 * @license https://www.gnu.org/licenses/gpl-3.0.html GPL v3 or later
 */

namespace Piwik\Plugins\AnyEventTrigger\Template\Trigger;

use Piwik\Piwik;
use Piwik\Settings\FieldConfig;
use Piwik\Plugins\TagManager\Template\Trigger\BaseTrigger;

class AnyEventTrigger extends BaseTrigger
{
    public const ID = 'AnyEvent';

    public function getId()
    {
        return self::ID;
    }

    public function getName()
    {
        return Piwik::translate('AnyEventTrigger_Name');
    }

    public function getDescription()
    {
        return Piwik::translate('AnyEventTrigger_Description');
    }

    public function getHelp()
    {
        return Piwik::translate('AnyEventTrigger_Help');
    }

    public function getCategory()
    {
        return self::CATEGORY_OTHERS;
    }

    public function getIcon()
    {
        return 'plugins/AnyEventTrigger/images/icon.svg';
    }

    public function getParameters()
    {
        return [
            $this->makeSetting('eventNamePattern', '.*', FieldConfig::TYPE_STRING, function (FieldConfig $field) {
                $field->title = Piwik::translate('AnyEventTrigger_EventNamePattern');
                $field->description = Piwik::translate('AnyEventTrigger_EventNamePatternDescription');
                $field->uiControl = FieldConfig::UI_CONTROL_TEXT;
                $field->inlineHelp = Piwik::translate('AnyEventTrigger_EventNamePatternHelp');
            }),
        ];
    }

    public function getOrder()
    {
        return 50;
    }
}
