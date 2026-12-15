---
description: Sort clauses available to sort content that misses a translation in Translations management
month_change: true
---

# Missing translation sort clauses reference

To sort the content items that [`ContentDiscoveryServiceInterface::findMissingTranslations()`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-ContentDiscoveryServiceInterface.html#method_findMissingTranslations) returns, set the following arguments of the [`ContentDiscoveryQuery`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-ContentDiscoveryQuery.html):

- [`sortBy`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-ContentDiscoveryQuery.html#property_sortBy) - a [`ContentDiscoverySortField`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-Values-ContentDiscoverySortField.html) value, listed below
- [`sortDirection`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-ContentDiscoveryQuery.html#property_sortDirection) - [`SortDirection::ASC`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-CoreSearch-Values-Query-SortDirection.html) (default) or `SortDirection::DESC`

You can sort by one field only.
Without `sortBy`, content items are sorted by [content ID](contentid_sort_clause.md), in the sort direction.

To filter the content items, see [Missing translation search criteria reference](missing_translation_criteria.md).

## Sort fields

The sorting depends on the search engine:

| Sort field | Legacy search engine | Solr and Elasticsearch |
|---|---|---|
| `NAME` | Name in the main language of the content item, like the [ContentName](contentname_sort_clause.md) Sort Clause | Name in the languages of the current SiteAccess, like the [ContentTranslatedName](contenttranslatedname_sort_clause.md) Sort Clause |
| `CONTENT_TYPE` | Content type identifier, then name in ascending order | Content type ID, then name in ascending order |

Content items that are equal for the sort field are ordered by content ID, ascending.

## Example

The following example sorts the content items by name:

``` php hl_lines="19 20"
[[= include_code('code_samples/translations_management/src/Command/MissingTranslationSearchCommand.php', 10, 14) =]]

// ...

[[= include_code('code_samples/translations_management/src/Command/MissingTranslationSearchCommand.php', 53, 65, remove_indent=True) =]]
```
