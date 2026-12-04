---
description: Step-by-step configuration procedure of Raptor CDP.
edition: experience
---

# Configure [[= product_name_cdp =]]

To configure [[= product_name_cdp =]], use the `ibexa.system.<scope>.cdp` [configuration key](configuration.md#configuration-files):

```yaml
ibexa:
    system:
        default:
            cdp:
                account_number: 123456
                api_base_url: 'https://cdp-api.raptorsmartadvisor.com'
                control_panel_url: 'https://controlpanel.raptorsmartadvisor.com'
                data_export:
                    user_data:
                        transport: stream_file
                        stream_file:
                            stream_id: 00000000-00000000-00000000-00000000
                    content_data:
                        transport: stream_file
                        stream_file:
                            stream_id: 00000000-00000000-00000000-00000000
                    product_data:
                        transport: stream_file
                        stream_file:
                            stream_id: 00000000-00000000-00000000-00000000
                activations:
                    -
                        client_id: '%env(CDP_ACTIVATION_CLIENT_ID)%'
                        client_secret: '%env(CDP_ACTIVATION_CLIENT_SECRET)%'
                        segment_group_identifier: example_segment_group_identifier
                membership: # For anonymous user segmentation
                    activation_id: '%env(CDP_MEMBERSHIP_ACTIVATION_ID)%'
                    api_key: '%env(CDP_MEMBERSHIP_API_KEY)%'
                    timeout: 5
                management_api:
                    api_key: '%env(CDP_MANAGEMENT_API_KEY)%'
                    timeout: 10
ibexa_cdp:
    segment_metadata_sync:
        schedule:
            -
                interval: '0 * * * *'
                options: '--siteaccess=site'
```

- `account_number` - a [number](#account-number) obtained from Accounts settings in [[= product_name_cdp =]] dashboard
- `api_base_url` - optional common address, default: `https://cdp-api.raptorsmartadvisor.com`. It's a single base URL for the [[= product_name_cdp =]] API, used by both the Management API (metadata synchronization) and the Membership API (anonymous user segmentation). Check [API base URL key](#api_base_url-key) for more details.
- `control_panel_url` - link to an audience in the [[= product_name_cdp =]] Control Panel. [[= product_name =]] uses this base URL to generate direct edit links for specific audiences in the `{control_panel_url}/cdp/tnt/audience/edit/{audience_ID}` format. Key: `ibexa.system.<scope>.cdp.control_panel_url`, default: `https://controlpanel.raptorsmartadvisor.com` (manual configuration is typically not required)
- `stream_id` - stream ID generated when importing data from the stream file in Data Manage
- `activations` - activation details. You can configure multiple activations. They have to be of type `Ibexa` in [[= product_name =]] dashboard
- `client_id` and `client_secret` - client credentials are used to authenticate against the Webhook endpoint. Make sure they're random and secure
- `segment_group_identifier` - a [location](#segment-group) to which CDP data is imported
- `membership` - configuration that enables support for [anonymous user segmentation](#anonymous-user-segmentation)
- `membership.activation_id` and `membership.api_key` - credentials for the CDP Membership API, required for [anonymous user segmentation](#anonymous-user-segmentation)
- `membership.base_url` - base URL of the CDP Membership API (default: `https://cdp-api.raptorsmartadvisor.com`)
- `membership.timeout` - timeout in seconds for Membership API requests (default: `5`)
- `management_api.api_key` - a key used to authenticate with [[= product_name_cdp =]] when fetching metadata for the audiences list. In [[= product_name_cdp =]], this key is named `cdp-management-api` and must be obtained directly from [[= product_name_cdp =]].
- `management_api.timeout` - timeout in seconds for Management API requests (default: `10`, minimum: `1`)
- `ibexa_cdp.segment_metadata_sync.schedule` - a list of schedules defining when the synchronization command should run automatically. Check [synchronization schedule](#synchronization-schedule) for more details.

## Account number

Now, fill in the account number.
Log in to [[= product_name_cdp =]] and in the top right corner, select available accounts.

![List of available accounts](../img/raptor_cdp_accounts.png)

A pop-up window displays a list of all available accounts and their numbers.

![Account number](../img/raptor_cdp_account_number.png)

## `api_base_url` key

Depending on which base URL options are configured, requests for the Management and Membership APIs are routed in the following ways:

1. You don't configure anything (typical installation):
    - both APIs point to the default `https://cdp-api.raptorsmartadvisor.com` URL. No warning is shown.

2. You only set `api_base_url`, for example, `https://raptor.example`
    - both APIs point to `https://raptor.example`. This is the recommended setup.

3. You only set `membership.base_url`, for example, when working with previous version configuration:
    - The Membership API points to the URL from `membership.base_url`.
    - The Management API falls back to the default `https://cdp-api.raptorsmartadvisor.com`, as the legacy key does not apply to it.
    - Symfony displays a deprecation warning.

4. You set both options with different values:
    - The Membership API points to `membership.base_url` (the legacy key takes precedence).
    - The Management API points to `api_base_url`.
    - A deprecation warning is displayed.

## Synchronization schedule

The `ibexa_cdp.segment_metadata_sync.schedule` parameter lets you define a list of cron expressions specifying when the segment metadata synchronization command should run automatically.
It follows the exact same configuration format and behavior as used for [data export](raptor_cdp_data_export_schedule.md).

By default, tt's empty (no schedule is defined).
Without adding at least one cron expression to this list, metadata synchronization doesn't run automatically and must be triggered manually through the CLI command.
The scheduled tasks are processed by the `ibexa:cron:run` command, which must be configured as a recurring cron job on your server (just like for data export).

Under the `schedule` setting you can find `interval` and `options` elements:

- `interval` - sets the frequency of the command invoke, for example, `'*/30 * * * *'` means "every 30 minutes", `'0 */12 * * *'` means "every 12th hour".
It uses a standard `crontab` format, see [examples](https://crontab.guru/examples.html).
- `options`- allows you to add arguments that have to be passed to the command.

For more information about `ibexa:cron:run` command, check the [Schedule tasks](install_cohesivo.md#schedule-tasks) documentation.

## Segment group

Create a segment group in the back office.
It serves as a container for all segments data generated by [[= product_name_cdp =]].
Go to **Admin** -> **Segments** and select **Create**.
Fill in name and identifier for a segment group.
Choose wisely, as once connected to CDP segment group cannot be changed.

!!! caution "[[= product_name_cdp =]] segment group"

    After you create the segment group in the back office and connect it to [[= product_name_cdp =]], you cannot change it in any way, including edit its name.

![Creating a new segment group](../img/raptor_cdp_create_segment_group.png)

Next, add a segment group identifier to the configuration.

## Anonymous user segmentation

To set up [segmentation for anonymous users](raptor_cdp_guide.md#anonymous-user-segmentation), take the following steps:

### Set up CDP API activation

Create an activation of type "CDP API" in the Raptor dashboard.
For instructions, see [CDP API activations](https://content.raptorservices.com/help-center/cdp/activations/cdp-api) in Raptor documentation.

### Configure website tracking dataflow

Set up a "Website tracking" dataflow with `coid` (cookie ID) as the person identifier so that Raptor can use the tracking data in the CDP.

For more information, see [Website tracking dataflow](https://content.raptorservices.com/help-center/tools/datamanager/introduction-to-the-data-manager) in Raptor documentation.

### Configuration

Add the `membership.activation_id` and `membership.api_key` credentials to your [`ibexa.system.<scope>.cdp` configuration](#configuration), using the credentials for [CDP API activation](#set-up-cdp-api-activation).
To control for how long resolved segment memberships are cached per visitor, use the `ibexa_segmentation.anonymous.cache` configuration key:

```yaml
# config/packages/ibexa_segmentation.yaml
ibexa_segmentation:
    anonymous:
        cache:
            enabled: true            # default; set to false to disable
            ttl: 300                 # cache lifetime in seconds, default 300 (5 minutes)
            pool: 'ibexa.cache_pool' # Symfony cache pool service ID, default ibexa.cache_pool
```

- `enabled` - whether to cache CDP segment results per visitor cookie. Disabling this causes an additional API call to Raptor on every request
- `ttl` - how long resolved segment results are cached per visitor (in seconds)
- `pool` - the Symfony cache pool used to store the results
