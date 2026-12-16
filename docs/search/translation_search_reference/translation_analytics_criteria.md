---
description: Search Criteria available for translation analytics of Translations management
month_change: true
---

# Translation analytics Search Criteria reference

Translation analytics Search Criteria are found in the [`Ibexa\Contracts\TranslationsManagement\Analytics\Query\Criterion`](/api/php_api/php_api_reference/namespaces/ibexa-contracts-translationsmanagement-analytics-query-criterion.html) namespace.
Use them to narrow the [translation analytics](translations_management_api.md#read-translation-analytics) that the following providers return:

| Provider method | Query |
|---|---|
| [`TranslationCoverageProviderInterface::getTranslationCoverage()`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-Analytics-TranslationCoverageProviderInterface.html#method_getTranslationCoverage) | [`TranslationCoverageQuery`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-Analytics-Query-TranslationCoverageQuery.html) |
| [`TranslationBacklogProviderInterface::getTranslationBacklog()`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-Analytics-TranslationBacklogProviderInterface.html#method_getTranslationBacklog) | [`TranslationBacklogQuery`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-Analytics-Query-TranslationBacklogQuery.html) |
| [`TranslationStaleOwnersProviderInterface::getStaleOwnerIds()`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-Analytics-TranslationStaleOwnersProviderInterface.html#method_getStaleOwnerIds) | [`TranslationStaleOwnersQuery`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-Analytics-Query-TranslationStaleOwnersQuery.html) |

Pass the Criterion as the `filter` argument of the query.

## Translation analytics Search Criteria

Translation analytics Search Criteria implement the [`CriterionInterface`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-Analytics-Query-Criterion-CriterionInterface.html) interface.
Not every provider supports every Criterion:

| Criterion | Description | Coverage | Backlog | Stale owners |
|---|---|---|---|---|
| [BacklogActionCriterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-Analytics-Query-Criterion-BacklogActionCriterion.html) | Find content items that need a new translation, an update of an outdated translation, or both, by using [`TranslationBacklogAction`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-Analytics-Values-TranslationBacklogAction.html) values: `Create` or `Update` | | &#10004; | |
| [ContentNameCriterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-Analytics-Query-Criterion-ContentNameCriterion.html) | Find content items whose name in their main language contains the given phrase, case-insensitive. `%` and `_` match literally | | &#10004; | |
| [ContentOwnerCriterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-Analytics-Query-Criterion-ContentOwnerCriterion.html) | Find content items owned by any of the given user IDs | | &#10004; | |
| [ContentTypeCriterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-Analytics-Query-Criterion-ContentTypeCriterion.html) | Find content items of any of the given content types, identified by content type identifier | &#10004; | &#10004; | &#10004; |
| [LogicalAnd](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-Analytics-Query-Criterion-LogicalAnd.html) | Composite criterion to group multiple criteria using the AND condition | &#10004; | &#10004; | &#10004; |
| [PublishedSinceCriterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-Analytics-Query-Criterion-PublishedSinceCriterion.html) | Count only content item and language pairs whose translation or source was published at or after the given date | &#10004; | | |
| [SubtreeCriterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-Analytics-Query-Criterion-SubtreeCriterion.html) | Find content items located in any of the given subtrees, identified by location path string, for example, `/1/2/`. `TranslationCoverageProviderInterface` accepts only one location path string | &#10004; | &#10004; | &#10004; |

Translation analytics Search Criteria follow these rules:

- `LogicalAnd` is the only composite criterion: there is no `LogicalOr` or `LogicalNot`.
  Nested `LogicalAnd` criteria are flattened.
- A query can contain each Criterion type only once.
  To match several values, pass them all to the same Criterion, for example, `new ContentTypeCriterion('article', 'blog_post')`.
- A Criterion that the provider doesn't support results in an [`UnsupportedCriterionException`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-Analytics-Exception-UnsupportedCriterionException.html).
- An invalid query, for example, with a repeated Criterion type, an empty value list, or a malformed location path string, results in an [`InvalidTranslationMetricsQueryException`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-Analytics-Exception-InvalidTranslationMetricsQueryException.html).

## Backlog sorting

Translation analytics have no Sort Clauses.
Instead, `TranslationBacklogQuery` takes the following sorting arguments:

- `sortBy` - a [`TranslationBacklogSortField`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-Analytics-Values-TranslationBacklogSortField.html) value:
    - `Drift` (default) - number of times the source was published since the translation was last synchronized
    - `Name` - content name.
      Available only with a `BacklogActionCriterion` that contains `TranslationBacklogAction::Update` alone
- `sortDirection` - [`SortDirection::ASC`, `SortDirection::DESC`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-CoreSearch-Values-Query-SortDirection.html), or `null` (default) for the natural order of the sort field: highest drift first, or names from A to Z

Ties are ordered by content ID and language code.

Missing translations always come after the outdated ones, ordered by content ID and language code, whatever the sorting arguments.

`TranslationBacklogQuery` accepts several language codes only with a `BacklogActionCriterion` that contains `TranslationBacklogAction::Update` alone.

## Example

The following example lists the outdated translations of articles and blog posts from the content tree, ordered by name:

``` php
[[= include_code('code_samples/translations_management/src/Command/TranslationsSearchCommand.php', 10, 14) =]]

// ...

[[= include_code('code_samples/translations_management/src/Command/TranslationsSearchCommand.php', 58, 77, remove_indent=True) =]]
```
