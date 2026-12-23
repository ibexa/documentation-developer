# Translation analytics Search Criteria reference

Search Criteria available for translation analytics of Translations management

Translation analytics Search Criteria are found in the [`Ibexa\Contracts\TranslationsManagement\Analytics\Query\Criterion`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/namespaces/ibexa-contracts-translationsmanagement-analytics-query-criterion.html) namespace. Use them to narrow the [translation analytics](../../../translations_management/translations_management_api/index.md#read-translation-analytics) that the following providers return:

| Provider method                                                                                                                                                                                                                                                | Query                                                                                                                                                                                      |
| -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| [`TranslationCoverageProviderInterface::getTranslationCoverage()`](../../../../../../ibexa/translations-management/src/contracts/Analytics/TranslationCoverageProviderInterface.php) | [`Ibexa\Contracts\TranslationsManagement\Analytics\Query\TranslationCoverageQuery`](../../../../../../ibexa/translations-management/src/contracts/Analytics/Query/TranslationCoverageQuery.php)       |
| [`TranslationBacklogProviderInterface::getTranslationBacklog()`](../../../../../../ibexa/translations-management/src/contracts/Analytics/TranslationBacklogProviderInterface.php)     | [`Ibexa\Contracts\TranslationsManagement\Analytics\Query\TranslationBacklogQuery`](../../../../../../ibexa/translations-management/src/contracts/Analytics/Query/TranslationBacklogQuery.php)         |
| [`TranslationStaleOwnersProviderInterface::getStaleOwnerIds()`](../../../../../../ibexa/translations-management/src/contracts/Analytics/TranslationStaleOwnersProviderInterface.php)       | [`Ibexa\Contracts\TranslationsManagement\Analytics\Query\TranslationStaleOwnersQuery`](../../../../../../ibexa/translations-management/src/contracts/Analytics/Query/TranslationStaleOwnersQuery.php) |

Pass the Criterion as the `filter` argument of the query.

## Translation analytics Search Criteria

Translation analytics Search Criteria implement the [`Ibexa\Contracts\TranslationsManagement\Analytics\Query\Criterion\CriterionInterface`](../../../../../../ibexa/translations-management/src/contracts/Analytics/Query/Criterion/CriterionInterface.php) interface. Not every provider supports every Criterion:

| Criterion                                                                                                                                                                                  | Description                                                                                                                                                                                                                                                                                                                | Coverage | Backlog | Stale owners |
| ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------- | ------- | ------------ |
| [`Ibexa\Contracts\TranslationsManagement\Analytics\Query\Criterion\BacklogActionCriterion`](../../../../../../ibexa/translations-management/src/contracts/Analytics/Query/Criterion/BacklogActionCriterion.php)   | Find content items that need a new translation, an update of an outdated translation, or both, by using [`Ibexa\Contracts\TranslationsManagement\Analytics\Values\TranslationBacklogAction`](../../../../../../ibexa/translations-management/src/contracts/Analytics/Values/TranslationBacklogAction.php) values: `Create` or `Update` |          | Yes     |              |
| [`Ibexa\Contracts\TranslationsManagement\Analytics\Query\Criterion\ContentNameCriterion`](../../../../../../ibexa/translations-management/src/contracts/Analytics/Query/Criterion/ContentNameCriterion.php)       | Find content items whose name in their main language contains the given phrase, case-insensitive. `%` and `_` match literally                                                                                                                                                                                              |          | Yes     |              |
| [`Ibexa\Contracts\TranslationsManagement\Analytics\Query\Criterion\ContentOwnerCriterion`](../../../../../../ibexa/translations-management/src/contracts/Analytics/Query/Criterion/ContentOwnerCriterion.php)     | Find content items owned by any of the given user IDs                                                                                                                                                                                                                                                                      |          | Yes     |              |
| [`Ibexa\Contracts\TranslationsManagement\Analytics\Query\Criterion\ContentTypeCriterion`](../../../../../../ibexa/translations-management/src/contracts/Analytics/Query/Criterion/ContentTypeCriterion.php)       | Find content items of any of the given content types, identified by content type identifier                                                                                                                                                                                                                                | Yes      | Yes     | Yes          |
| [`Ibexa\Contracts\TranslationsManagement\Analytics\Query\Criterion\LogicalAnd`](../../../../../../ibexa/translations-management/src/contracts/Analytics/Query/Criterion/LogicalAnd.php)                           | Composite criterion to group multiple criteria using the AND condition                                                                                                                                                                                                                                                     | Yes      | Yes     | Yes          |
| [`Ibexa\Contracts\TranslationsManagement\Analytics\Query\Criterion\PublishedSinceCriterion`](../../../../../../ibexa/translations-management/src/contracts/Analytics/Query/Criterion/PublishedSinceCriterion.php) | Count only content item and language pairs whose translation or source was published at or after the given date                                                                                                                                                                                                            | Yes      |         |              |
| [`Ibexa\Contracts\TranslationsManagement\Analytics\Query\Criterion\SubtreeCriterion`](../../../../../../ibexa/translations-management/src/contracts/Analytics/Query/Criterion/SubtreeCriterion.php)               | Find content items located in any of the given subtrees, identified by location path string, for example, `/1/2/`. `TranslationCoverageProviderInterface` accepts only one location path string                                                                                                                            | Yes      | Yes     | Yes          |

Translation analytics Search Criteria follow these rules:

- `LogicalAnd` is the only composite criterion: there is no `LogicalOr` or `LogicalNot`. Nested `LogicalAnd` criteria are flattened.
- A query can contain each Criterion type only once. To match several values, pass them all to the same Criterion, for example, `new ContentTypeCriterion('article', 'blog_post')`.
- A Criterion that the provider doesn't support results in an [`Ibexa\Contracts\TranslationsManagement\Analytics\Exception\UnsupportedCriterionException`](../../../../../../ibexa/translations-management/src/contracts/Analytics/Exception/UnsupportedCriterionException.php).
- An invalid query, for example, with a repeated Criterion type, an empty value list, or a malformed location path string, results in an [`Ibexa\Contracts\TranslationsManagement\Analytics\Exception\InvalidTranslationMetricsQueryException`](../../../../../../ibexa/translations-management/src/contracts/Analytics/Exception/InvalidTranslationMetricsQueryException.php).

## Backlog sorting

Translation analytics have no Sort Clauses. Instead, `TranslationBacklogQuery` takes the following sorting arguments:

- `sortBy` - a [`Ibexa\Contracts\TranslationsManagement\Analytics\Values\TranslationBacklogSortField`](../../../../../../ibexa/translations-management/src/contracts/Analytics/Values/TranslationBacklogSortField.php) value:
  - `Drift` (default) - number of times the source was published since the translation was last synchronized
  - `Name` - content name. Available only with a `BacklogActionCriterion` that contains `TranslationBacklogAction::Update` alone
- `sortDirection` - [`SortDirection::ASC`, `SortDirection::DESC`](../../../../../../ibexa/core-search/src/contracts/Values/Query/SortDirection.php), or `null` (default) for the natural order of the sort field: highest drift first, or names from A to Z

Ties are ordered by content ID and language code.

Missing translations always come after the outdated ones, ordered by content ID and language code, whatever the sorting arguments.

`TranslationBacklogQuery` accepts several language codes only with a `BacklogActionCriterion` that contains `TranslationBacklogAction::Update` alone.

## Example

The following example lists the outdated translations of articles and blog posts from the content tree, ordered by name:

```php
use Ibexa\Contracts\TranslationsManagement\Analytics\Query\Criterion as AnalyticsCriterion;
use Ibexa\Contracts\TranslationsManagement\Analytics\Query\TranslationBacklogQuery;
use Ibexa\Contracts\TranslationsManagement\Analytics\TranslationBacklogProviderInterface;
use Ibexa\Contracts\TranslationsManagement\Analytics\Values\TranslationBacklogAction;
use Ibexa\Contracts\TranslationsManagement\Analytics\Values\TranslationBacklogSortField;

// ...

$backlog = $this->backlogProvider->getTranslationBacklog(
    new TranslationBacklogQuery(
        languageCodes: [$languageCode],
        filter: new AnalyticsCriterion\LogicalAnd(
            new AnalyticsCriterion\SubtreeCriterion('/1/2/'),
            new AnalyticsCriterion\ContentTypeCriterion('article', 'blog_post'),
            new AnalyticsCriterion\BacklogActionCriterion(TranslationBacklogAction::Update)
        ),
        limit: 10,
        sortBy: TranslationBacklogSortField::Name
    )
);
$output->writeln(sprintf('Outdated %s translations of articles and blog posts:', $languageCode));
foreach ($backlog as $backlogItem) {
    $output->writeln(sprintf(
        '- content ID %d, source published %d times since the translation',
        $backlogItem->contentId,
        $backlogItem->drift
    ));
}
```
