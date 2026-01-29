(function () {
    return function (parameters, TagManager) {

        /**
         * Check if the dataLayer push is a custom event.
         * We match any object with an 'event' property that is not a Matomo internal event.
         */
        function isCustomEvent(value) {
            if (!TagManager.utils.isObject(value)) {
                return false;
            }

            if (!('event' in value)) {
                return false;
            }

            var eventName = value.event;

            // Skip Matomo Tag Manager internal events (they start with 'mtm.')
            if (typeof eventName === 'string' && eventName.indexOf('mtm.') === 0) {
                return false;
            }

            return true;
        }

        // Catch all events that were triggered before the container was fully set up
        var missedEvents = [];
        var index = parameters.container.dataLayer.on(function (value) {
            if (isCustomEvent(value)) {
                missedEvents.push(value.event);
            }
        });

        this.setUp = function (triggerEvent) {
            // Stop listening to the initial listener
            parameters.container.dataLayer.off(index);

            // Replay any missed events
            for (var i = 0; i < missedEvents.length; i++) {
                triggerEvent({
                    event: 'mtm.AnyEvent',
                    'mtm.customEventMatch': missedEvents[i]
                });
            }

            // Listen for all future dataLayer pushes
            parameters.container.dataLayer.on(function (value) {
                if (isCustomEvent(value)) {
                    triggerEvent({
                        event: 'mtm.AnyEvent',
                        'mtm.customEventMatch': value.event
                    });
                }
            });
        };
    };
})();
