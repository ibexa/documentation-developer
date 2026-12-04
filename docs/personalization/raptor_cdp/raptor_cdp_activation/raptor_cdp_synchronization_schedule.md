---
description: Synchronization schedule in Raptor CDP.
edition: experience
month_change: true
---

# Synchronizing segment metadata

## Synchronization command

The `ibexa:cdp:sync-segment-metadata` command performs a one-time fetch of the audience list and its metadata from [[= product_name_cdp =]], matching them against audiences that already exist in [[= product_name =]] (previously created by the webhook).
For each matched segment, the command updates:

- Tags
- Description
- Profile count (audience size)
- Last modified author and timestamp (aligned with [[= product_name_cdp =]])
- Scope and limitations

This command only enriches existing records.
It doesn't create new segments, delete obsolete ones, or rename existing ones (those operations remain handled by the webhook).
Any audiences that exist in [[= product_name_cdp =]] but have not been imported into [[= product_name =]] (for example, those not added to an activation) are skipped.

To start synchronization, run the following command from the project root directory, specifying the target SiteAccess:

```bash
php bin/console ibexa:cdp:sync-segment-metadata --siteaccess=site
```

!!! note

    Providing the `--siteaccess` option is important because CDP configuration, such as the API key and account ID, is defined per SiteAccess.
    If omitted, the command falls back to the default SiteAccess.


### Command output

Upon completion, the command displays a summary of the operation, for example:

```bash
Synchronized: 12, unchanged: 30, unmatched audiences: 3, failed: 0
```

Summary consists of:

- **Synchronized** – number of existing segments whose metadata was updated.
- **Unchanged** – number of segments where no metadata changes were detected.
- **Unmatched audiences** – number of audiences returned by [[= product_name_cdp =]] that have no corresponding segment in [[= product_name =]].
- **Failed** – number of segments that encountered errors during synchronization.

## Synchronization schedule

The `ibexa_cdp.segment_metadata_sync.schedule` [configuration parameter](raptor_cdp_configuration.md) lets you define a list of cron expressions specifying when the segment metadata synchronization command should run automatically.
It follows the exact same configuration format and behavior as [data export](../raptor_cdp_data_export_schedule.md).

By default, it's empty (no schedule is defined).
Without adding at least one cron expression to this list, metadata synchronization doesn't run automatically and must be triggered manually through the CLI command.
The scheduled tasks are processed by the `ibexa:cron:run` command, which must be configured as a recurring cron job on your server (just like for data export).

Under the `schedule` setting you can find `interval` and `options` elements:

- `interval` - sets how often the command is invoked, for example, `'*/30 * * * *'` means "every 30 minutes", `'0 */12 * * *'` means "every 12 hours".
It uses a standard `crontab` format, see [examples](https://crontab.guru/examples.html).
- `options` - allows you to add arguments that have to be passed to the command.

For more information about the `ibexa:cron:run` command, see [Schedule tasks](../../../getting_started/install_cohesivo.md#schedule-tasks).
