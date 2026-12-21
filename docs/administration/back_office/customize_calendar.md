---
description: Add custom events to the calendar and customize its looks.
---

# Customize calendar

By default, the Calendar displays scheduled events of the following types:

- Content publication (`future_publication`)
- Content hide (`future_hide`)
- Block reveal (`page_block_reveal`)
- Block hide (`page_block_hide`)

You can perform basic actions on these events.

You can also configure the calendar to display custom event types.

## Customize colors and icons

You can change the color of a calendar event or change the icon of an action.
The setting is SiteAccess-aware.

To customize the appearance settings, use the `ibexa.system.<scope>.calendar.event_types` [configuration key](configuration.md#configuration-files):

``` yaml hl_lines="6"
[[= include_code('code_samples/back_office/calendar/config/packages/calendar.yaml') =]]
```

Line 6 contains the identifier of the event type, either a built-in or a custom one.

You can set the following keys for each event type:

- `color`: defines the accent color of the events of this type, used for the bar on the left of each event and for the type's checkbox in the **Types** filter (default: `#6E7173`)
- `background_color`: defines the background color of the events of this type (default: a mix of 15% of `color` and 85% of white)
- `hover_background_color`: defines the background color of the events of this type when you hover over them (default: a mix of 35% of `color` and 65% of white)
- `actions.<action>.icon`: defines the icon used for a button with the relevant event action

Built-in event types have their own default colors.

The following actions are available for the built-in `future_publication` and `future_hide` event types:

- `reschedule`: changes the date of the scheduled publication or hiding
- `unschedule`: cancels the scheduled publication or hiding

![Scheduled publication with custom colors](extending_calendar_view.png)

## Configure custom events

The following example shows how to create custom events which add different holidays to the calendar.

First, create a new event in `src/Calendar/Holidays/Event.php`:

``` php
[[= include_code('code_samples/back_office/calendar/src/Calendar/Holidays/Event.php') =]]
```

Here, you define a new class for your event based on [`Ibexa\Contracts\Calendar\Event`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-Calendar-Event.html).

Next, create `src/Calendar/Holidays/EventType.php`:

``` php hl_lines="20-23 25-28"
[[= include_code('code_samples/back_office/calendar/src/Calendar/Holidays/EventType.php') =]]
```

The event type implements [`EventTypeInterface`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-Calendar-EventType-EventTypeInterface.html).

You can use the identifier returned by [`getTypeIdentifier()`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-Calendar-EventType-EventTypeInterface.html#method_getTypeIdentifier) to configure [event colors](#customize-colors-and-icons).

The [`getTypeLabel()`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-Calendar-EventType-EventTypeInterface.html#method_getTypeLabel) method, in lines 25-28, returns the label of the event type.
The calendar displays it in the **Types** filter, and as a badge on the events in the list view.

Complete the procedure by registering the new event type as a service:

``` yaml
[[= include_code('code_samples/back_office/calendar/config/custom_services.yaml', 1, 6) =]]
```

## Configure event sources

To add specific events to your calendar, you need to create an event source.

An event source must implement [`Ibexa\Contracts\Calendar\EventSource\EventSourceInterface`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-Calendar-EventSource-EventSourceInterface.html).

One such built-in implementation is [`InMemoryEventSource`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-Calendar-EventSource-InMemoryEventSource.html).
To add an in-memory collection as an event source, create `src/Calendar/Holidays/EventSourceFactory.php`:

``` php
[[= include_code('code_samples/back_office/calendar/src/Calendar/Holidays/EventSourceFactory.php', 1, 19) =]]

[[= include_code('code_samples/back_office/calendar/src/Calendar/Holidays/EventSourceFactory.php', 25, 36) =]]
```

!!! note

    When creating the list of events, you must list all the `createEvent()` entities chronologically.

    For example:

    ``` php
    use App\Calendar\Holidays\Event;
    use App\Calendar\Holidays\EventType;
    use Ibexa\Contracts\Calendar\EventCollection;

    /** @var EventType $eventType */
    $collection = new EventCollection([
        new Event('Event 1', new DateTime('2026-12-01'), $eventType),
        new Event('Event 2', new DateTime('2026-12-02'), $eventType),
        // ...
    ]);
    ```

Next, register the event source as a service:

``` yaml
[[= include_code('code_samples/back_office/calendar/config/custom_services.yaml', 1, 1) =]]
[[= include_code('code_samples/back_office/calendar/config/custom_services.yaml', 8, 16) =]]
```

Now you can go to the **Calendar** tab and see the configured holiday.

![Custom events list view](extending_calendar_list_view.png)

### Import events from external sources

You can also import events from external sources, for example, a JSON file.
To do this, place the following `holidays.json` file in `src/Calendar/Holidays`:

``` json
[[= include_file('code_samples/back_office/calendar/src/Calendar/Holidays/holidays.json') =]]
```

Next, import this file in `src/Calendar/Holidays/EventSourceFactory.php`:

``` php hl_lines="6-9"
[[= include_code('code_samples/back_office/calendar/src/Calendar/Holidays/EventSourceFactory.php', 15, 28, remove_indent=True) =]]
```

The calendar now displays the events listed in the JSON file.
