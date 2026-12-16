# Data Intelligence Layer configuration

Configure your Data Intelligence Layer to customize metric computation or enable the MCP server.

## Background tasks

Metrics are computed when content changes. Heavier recomputations, such as after adding a language or copying a subtree, run as [background tasks using Ibexa Messenger](../../../infrastructure_and_maintenance/background_tasks/index.md), so, make sure it's running.

## Content freshness

the freshness score is `1 - (days since last update / interval)`, with a minimum of 0, and, so, goes from 1 (just updated) to 0 (stale) The score is calculated when it's read, so no recomputation is needed for it to decrease over time.

You can set the expected update interval with the following settings:

- `ibexa_data_intelligence_layer.freshness.default_interval_days`: Number of days after which content is considered stale - default is 90 days
- `ibexa_data_intelligence_layer.freshness.content_type_intervals`: Custom number of days per content type identifier - default is empty

```yaml
ibexa_data_intelligence_layer:
    freshness:
        default_interval_days: 30 # Content is stale after 30 days without update
        content_type_intervals: # Map content type identifier to custom interval in days
            article: 15 # Articles are stale after 15 days without update
```

With this configuration, for example, those content items have the following freshness scores, sorted from fresher to staler:

| Content type   | Days since last update | Interval | Freshness score                  |
| -------------- | ---------------------- | -------- | -------------------------------- |
| `landing_page` | 15                     | 30       | 1 - 15 / 30 = 0.5                |
| `landing_page` | 30                     | 30       | 1 - 30 / 30 = 0                  |
| `article`      | 15                     | 15       | 1 - 15 / 15 = 0                  |
| `article`      | 30                     | 15       | 1 - 30 / 15 = -1, so 0 (minimum) |

## Field completeness

- `ibexa_data_intelligence_layer.field_completeness.excluded_field_types`: Field types ignored by field completeness, their fields count neither as filled nor as missing - default is `ibexa_boolean`
- `ibexa_data_intelligence_layer.field_completeness.draftable_field_types`: Field types whose missing fields are flagged as draftable (`can_draft`) in metrics and reports - default is `ibexa_string`, `ibexa_text`, and `ibexa_richtext`

A draftable field is a field, when empty, an AI agent can draft a suggestion to fill it.

Setting a list replaces the default one, so repeat the default field types you want to keep:

```yaml
ibexa_data_intelligence_layer:
    field_completeness:
        excluded_field_types: # Field types not counted in field completeness
            - ibexa_boolean # Default
            - app_my_irrelevant_custom_fieldtype # Also ignore a custom field type
        draftable_field_types: # Missing fields of these types are flagged as draftable
            - ibexa_string # Default
            - ibexa_text # Default
            - ibexa_richtext # Default
            - app_my_draftable_custom_fieldtype # Also consider a custom field type as draftable
```

After changing the `field_completeness` configuration, you can recompute all metrics with the following command:

```bash
php bin/console ibexa:dil:recompute-metrics
```

## MCP server configuration

The MCP server `data_intelligence_layer` is already configured in `config/packages/ibexa_data_intelligence_layer.yaml` for the path `/mcp/data-intelligence` and is enabled by default.

To use the server, you need to:

- associate it with some SiteAccesses
- allow access from hosts other than `localhost`, `127.0.0.1`, and `[::1]`

For example, assign it to the `admin_group`, allow your production admin domain and development domains, use the default cache pool for discovery cache and sessions:

You can adapt other settings to your need. For example, in development, you may use other cache pools, or disable the discovery cache like when extending with custom metrics: `discovery_cache: ~`

```yaml
when@dev:
    ibexa:
        repositories:
            default:
                mcp:
                    data_intelligence_layer:
                        discovery_cache: ~
                        allowed_hosts:
                            - 'my-ddev-project.ddev.site'
                            - '127.0.0.1'
when@prod:
    ibexa:
        repositories:
            default:
                mcp:
                    data_intelligence_layer:
                        allowed_hosts:
                            - 'admin.example.com'
ibexa:
    system:
        admin_group:
            mcp:
                servers:
                    - data_intelligence_layer
```
