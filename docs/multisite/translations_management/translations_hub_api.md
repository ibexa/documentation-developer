---
description: Use the PHP API to find content that needs translation, run bulk translation jobs, and read translation analytics.
page_type: reference
month_change: true
---

# Translations Hub API

<***>Intro: which PHP API services Translations Hub provides. Only classes from `Ibexa\Contracts\TranslationsManagement` that aren't marked `@internal`.</***>

## Bulk translation jobs

<***>`JobServiceInterface`: create, start, retry, cancel, and remove jobs, list job items. Code sample in `code_samples/translations_hub/`.</***>

## Content discovery

<***>`ContentDiscoveryServiceInterface` and `ContentDiscoveryQuery`: find content with missing or outdated translations.</***>

## Analytics

<***>`TranslationCoverageProviderInterface`, `TranslationBacklogProviderInterface`, `TranslationStaleOwnersProviderInterface`: what each returns. Check whether they're meant to be used or extended by projects.</***>

## REST API

<***>Endpoints under `/api/ibexa/v3/translations-hub/`. Wait until the IBX-12999 PRs (REST v3 profile) are merged, then link to the REST API reference.</***>
