<?php

/**
 * Matomo - free/libre analytics platform
 *
 * @link    https://matomo.org
 * @license https://www.gnu.org/licenses/gpl-3.0.html GPL v3 or later
 */

namespace Piwik\Plugins\AnyEventTrigger\Template\Trigger;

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
        return 'Any Event';
    }

    public function getDescription()
    {
        return 'Fires on any custom event pushed to the dataLayer, regardless of the event name. Perfect for catching all events with a single trigger.';
    }

    public function getHelp()
    {
        return 'This trigger will fire whenever any event is pushed to the dataLayer. You can use the built-in variable "Event Name" in your tags to access the name of the event that triggered it.';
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
        // No parameters needed - this trigger matches ALL events
        return [];
    }

    public function getOrder()
    {
        return 50;
    }
}
