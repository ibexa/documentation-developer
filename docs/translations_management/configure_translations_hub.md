---
description: Set up background processing of bulk translation jobs, configure Translations Hub, and maintain it with console commands.
month_change: true
---

# Configure Translations Hub

<***>Intro: what Translations Hub needs beyond the translations management setup. Link to [Configure translations management](configure_translations_management.md) and to the user documentation of Translations Hub.</***>

## Process bulk translation jobs in the background

<***>Bulk translation jobs and some follow-up tasks (job removal, draft removal, modification measurement) run as messages on `ibexa.messenger.bus`. Explain that a worker must run, link to the background tasks documentation, and state what happens if it doesn't run. Verify in code: `src/bundle/Resources/config/services/bulk_translations/messenger.php`.</***>

## Configure pagination

<***>SiteAccess-aware settings under `translations_management.bulk_translations.pagination`: `<tab>_limit` and `<tab>_allowed_limits` for the Missing, Outdated, For review, Translated, History, and job items lists. Example YAML with default values from `default_settings.yaml`.</***>

## Permissions

<***>Which policies bulk translation checks (for example `content/edit` with the Language limitation, `content/versionremove`), who can retry or delete a job, who can change review statuses. Verify every claim in code.</***>

## Maintenance commands

<***>`ibexa:translations:purge-translation-attempts`, `ibexa:translations:reset-pending-job-removals`, `ibexa:translations:reset-pending-draft-removals`: what each does, when to run it, options.</***>
