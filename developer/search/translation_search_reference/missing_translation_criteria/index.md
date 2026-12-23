# Missing translation Search Criteria reference

Search Criteria available to find content that misses a translation in Translations management

To [find content that misses translation](../../../translations_management/translations_management_api/index.md#find-content-that-misses-translation), [`ContentDiscoveryServiceInterface::findMissingTranslations()`](../../../../../../ibexa/translations-management/src/contracts/BulkTranslations/ContentDiscoveryServiceInterface.php) takes a [`Ibexa\Contracts\TranslationsManagement\BulkTranslations\ContentDiscoveryQuery`](../../../../../../ibexa/translations-management/src/contracts/BulkTranslations/ContentDiscoveryQuery.php). Unlike other searches, this query doesn't take Search Criterion objects: you set the Search Criteria as arguments of the query. All the arguments you set must match.

The method runs a [content search](../../search_api/index.md), so its results depend on the search engine.

## Missing translation Search Criteria

| Argument                                                                                                                                                                                                       | Description                                                                                                                                                                                                        |
| -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| [`targetLanguageCode`](../../../../../../ibexa/translations-management/src/contracts/BulkTranslations/ContentDiscoveryQuery.php)       | Required. Find content items that don't have a translation into the language with the given code                                                                                                                   |
| [`scope`](../../../../../../ibexa/translations-management/src/contracts/BulkTranslations/ContentDiscoveryQuery.php)                                 | Find content items within a [`ContentDiscoveryScope`](#scope)                                                                                                                                                      |
| [`contentTypeIdentifier`](../../../../../../ibexa/translations-management/src/contracts/BulkTranslations/ContentDiscoveryQuery.php) | Find content items of the content type with the given identifier                                                                                                                                                   |
| [`searchQuery`](../../../../../../ibexa/translations-management/src/contracts/BulkTranslations/ContentDiscoveryQuery.php)                     | Find content items whose name contains the given phrase, as the [ContentName](../../criteria_reference/contentname_criterion/index.md) Criterion does with a phrase between wildcards |

Whatever the arguments, the method returns only content items that:

- are located in the content structure, not, for example, in media or users
- aren't products
- the current user can edit in the target language

### Scope

A [`Ibexa\Contracts\TranslationsManagement\BulkTranslations\Values\ContentDiscoveryScope`](../../../../../../ibexa/translations-management/src/contracts/BulkTranslations/Values/ContentDiscoveryScope.php) takes the following optional arguments:

| Argument             | Description                                                                                                                                   |
| -------------------- | --------------------------------------------------------------------------------------------------------------------------------------------- |
| `sourceContentId`    | Find the content item with the given ID                                                                                                       |
| `sourceLocationId`   | Find the content item at the location with the given ID                                                                                       |
| `sourceLanguageCode` | Find content items that have a translation in the language with the given code, to translate from it                                          |
| `contentIds`         | Find the content items with any of the given IDs                                                                                              |
| `locationIds`        | Find the content items at any of the locations with the given IDs                                                                             |
| `includeSubtree`     | With `true`, `sourceLocationId` finds the content items in the subtree of the location, including the location itself. The default is `false` |

A content item must match at least one of `sourceContentId`, `sourceLocationId`, `contentIds`, and `locationIds`, if you set any. If you set `sourceLanguageCode`, it must match too.

## Example

The following example finds the articles about a launch in a subtree that have an English translation but no translation into a target language, ordered by name:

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

$output->writeln(sprintf('Articles about launch without a %s translation: %d', $languageCode, $missingTranslations->totalCount));
foreach ($missingTranslations->searchHits as $searchHit) {
    $content = $searchHit->valueObject;
    if ($content instanceof Content) {
        $output->writeln(sprintf('- %s (ID %d)', $content->getName(), $content->getId()));
    }
}
```

To sort the results, see [Missing translation Sort Clauses reference](../missing_translation_sort_clauses/index.md).
