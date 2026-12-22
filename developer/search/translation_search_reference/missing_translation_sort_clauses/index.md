# Missing translation Sort Clauses reference

Sort Clauses available to sort content that misses a translation in Translations management

To sort the content items that [`ContentDiscoveryServiceInterface::findMissingTranslations()`](../../../../../../ibexa/translations-management/src/contracts/BulkTranslations/ContentDiscoveryServiceInterface.php) returns, set the following arguments of the [`Ibexa\Contracts\TranslationsManagement\BulkTranslations\ContentDiscoveryQuery`](../../../../../../ibexa/translations-management/src/contracts/BulkTranslations/ContentDiscoveryQuery.php):

- [`sortBy`](../../../../../../ibexa/translations-management/src/contracts/BulkTranslations/ContentDiscoveryQuery.php) - a [`Ibexa\Contracts\TranslationsManagement\BulkTranslations\Values\ContentDiscoverySortField`](../../../../../../ibexa/translations-management/src/contracts/BulkTranslations/Values/ContentDiscoverySortField.php) value, listed below
- [`sortDirection`](../../../../../../ibexa/translations-management/src/contracts/BulkTranslations/ContentDiscoveryQuery.php) - [`SortDirection::ASC`](../../../../../../ibexa/core-search/src/contracts/Values/Query/SortDirection.php) (default) or `SortDirection::DESC`

You can sort by one field only. Without `sortBy`, content items are sorted by [content ID](../../sort_clause_reference/contentid_sort_clause/index.md), in the sort direction.

To filter the content items, see [Missing translation Search Criteria reference](../missing_translation_criteria/index.md).

## Sort fields

The sorting depends on the search engine:

| Sort field     | Legacy search engine                                                                                                                                                         | Solr and Elasticsearch                                                                                                                                                                             |
| -------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `NAME`         | Name in the main language of the content item, like the [ContentName](../../sort_clause_reference/contentname_sort_clause/index.md) Sort Clause | Name in the languages of the current SiteAccess, like the [ContentTranslatedName](../../sort_clause_reference/contenttranslatedname_sort_clause/index.md) Sort Clause |
| `CONTENT_TYPE` | Content type identifier, then name in ascending order                                                                                                                        | Content type ID, then name in ascending order                                                                                                                                                      |

Content items that are equal for the sort field are ordered by content ID, ascending.

## Example

The following example sorts the content items by name:

```php
use Ibexa\Contracts\CoreSearch\Values\Query\SortDirection;
use Ibexa\Contracts\TranslationsManagement\BulkTranslations\ContentDiscoveryQuery;
use Ibexa\Contracts\TranslationsManagement\BulkTranslations\ContentDiscoveryServiceInterface;
use Ibexa\Contracts\TranslationsManagement\BulkTranslations\Values\ContentDiscoveryScope;
use Ibexa\Contracts\TranslationsManagement\BulkTranslations\Values\ContentDiscoverySortField;

// ...

$missingTranslations = $this->contentDiscoveryService->findMissingTranslations(new ContentDiscoveryQuery(
    targetLanguageCode: $languageCode,
    scope: new ContentDiscoveryScope(
        sourceLocationId: $locationId,
        sourceLanguageCode: 'eng-GB',
        includeSubtree: true
    ),
    limit: 10,
    contentTypeIdentifier: 'article',
    searchQuery: 'launch',
    sortBy: ContentDiscoverySortField::NAME,
    sortDirection: SortDirection::ASC
));
```
