---
description: Search criteria available to find content that misses a translation in Translations management
month_change: true
---

# Missing translation search criteria reference

To [find content that misses translation](translations_management_api.md#find-content-that-misses-translation), [`ContentDiscoveryServiceInterface::findMissingTranslations()`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-ContentDiscoveryServiceInterface.html#method_findMissingTranslations) takes a [`ContentDiscoveryQuery`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-ContentDiscoveryQuery.html).
Unlike other searches, this query doesn't take Search Criterion objects: you set the search criteria as arguments of the query.
All the arguments you set must match.

The method runs a [content search](search_api.md), so its results depend on the search engine.

## Missing translation search criteria

| Argument | Description |
|---|---|
| [`targetLanguageCode`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-ContentDiscoveryQuery.html#property_targetLanguageCode) | Required. Find content items that don't have a translation into the language with the given code |
| [`scope`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-ContentDiscoveryQuery.html#property_scope) | Find content items within a [`ContentDiscoveryScope`](#scope) |
| [`contentTypeIdentifier`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-ContentDiscoveryQuery.html#property_contentTypeIdentifier) | Find content items of the content type with the given identifier |
| [`searchQuery`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-ContentDiscoveryQuery.html#property_searchQuery) | Find content items whose name contains the given phrase, as the [ContentName](contentname_criterion.md) Criterion does with a phrase between wildcards |

Whatever the arguments, the method returns only content items that:

- are located in the content structure, not, for example, in media or users
- aren't products
- the current user can edit in the target language

### Scope

A [`ContentDiscoveryScope`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-Values-ContentDiscoveryScope.html#method___construct) takes the following optional arguments:

| Argument | Description |
|---|---|
| `sourceContentId` | Find the content item with the given ID |
| `sourceLocationId` | Find the content item at the location with the given ID |
| `sourceLanguageCode` | Find content items that have a translation in the language with the given code, to translate from it |
| `contentIds` | Find the content items with any of the given IDs |
| `locationIds` | Find the content items at any of the locations with the given IDs |
| `includeSubtree` | With `true`, `sourceLocationId` finds the content items in the subtree of the location, including the location itself. The default is `false` |

A content item must match at least one of `sourceContentId`, `sourceLocationId`, `contentIds`, and `locationIds`, if you set any.
If you set `sourceLanguageCode`, it must match too.

## Example

The following example finds the articles about a launch in a subtree that have an English translation but no translation into a target language, ordered by name:

``` php
[[= include_code('code_samples/translations_management/src/Command/MissingTranslationSearchCommand.php', 10, 14) =]]

// ...

[[= include_code('code_samples/translations_management/src/Command/MissingTranslationSearchCommand.php', 53, 73, remove_indent=True) =]]
```

To sort the results, see [Missing translation sort clauses reference](missing_translation_sort_clauses.md).
