---
description: TODO.
month_change: true
---

# Data Intelligence Layer configuration

## Install

TODO: How is it packaged? Is it installed within regular edition?

```bash
composer require ibexa/data-intelligence-layer
php bin/console doctrine:query:sql "$(php bin/console ibexa:doctrine:schema:dump-sql vendor/ibexa/data-intelligence-layer/src/bundle/Resources/config/schema.yaml)"
php bin/console doctrine:query:sql "$(php bin/console ibexa:doctrine:schema:dump-sql vendor/ibexa/data-intelligence-layer/src/bundle/Resources/config/schema.translation.yaml)"
php bin/console ibexa:dil:translation:backfill-baseline
```

## Background tasks

Metrics are computed when content changes.
Heavier recomputations, such as after adding a language or copying a subtree, run as [background tasks using Ibexa Messenger](background_tasks.md), so, make sure it's running.

## Content freshness

the freshness score is `1 - (days since last update / interval)`, with a minimum of 0, and, so, goes from 1 (just updated) to 0 (stale)
The score is calculated when it's read, so no recomputation is needed for it to decrease over time.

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

| Content type   | Days since last update | Interval | Freshness score                    |
|----------------|------------------------|----------|------------------------------------|
| `landing_page` | 15                     | 30       | 1 - 15 / 30 = 0.5                  |
| `landing_page` | 30                     | 30       | 1 - 30 / 30 = 0                    |
| `article`      | 15                     | 15       | 1 - 15 / 15 = 0                    |
| `article`      | 30                     | 15       | 1 - 30 / 15 = -1, so 0 (minimum)   |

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
            - app_my_custom_fieldtype # Also ignore a custom field type
        draftable_field_types: # Missing fields of these types are flagged as draftable
            - ibexa_string # Default
            - ibexa_text # Default
            - ibexa_richtext # Default
```

## MCP server configuration

The MCP server `data_intelligence_layer` is already configured for the path `/mcp/data-intelligence` and is enabled by default.
It needs

- to be associated to some SiteAccesses
- to be allowed to be accessed from other hosts than `localhost`, `127.0.0.1`, and `[::1]`
- to have discovery cache enabled in production (by default, it's disabled for development)
- to have another session storage than the default `public/var/` directory

For example, assign it to the `admin_group`, allow your production admin domain and development domains, use the default cache pool for discovery cache and sessions:

```yaml
[[= include_code('code_samples/mcp/config/packages/mcp.dil.yaml') =]]
```
