# Translation review queue Search Criteria reference

Search Criteria available for the translation review queue of Translations management

Translation review queue Search Criteria are found in the [`Ibexa\Contracts\TranslationsManagement\ReviewQueue\Values\Criterion`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/namespaces/ibexa-contracts-translationsmanagement-reviewqueue-values-criterion.html) namespace. Use them to [find machine translations by review status](../../../translations_management/translations_management_api/index.md#find-translations-by-review-status) with the following methods of [`Ibexa\Contracts\TranslationsManagement\ReviewQueue\ReviewItemServiceInterface`](../../../../../../ibexa/translations-management/src/contracts/ReviewQueue/ReviewItemServiceInterface.php):

- [`findReviewItems()`](../../../../../../ibexa/translations-management/src/contracts/ReviewQueue/ReviewItemServiceInterface.php), with the Criterion as the first argument of a [`Ibexa\Contracts\TranslationsManagement\ReviewQueue\Values\ReviewItemQuery`](../../../../../../ibexa/translations-management/src/contracts/ReviewQueue/Values/ReviewItemQuery.php). To sort the results, see [Translation review queue Sort Clauses reference](../review_queue_sort_clauses/index.md).
- [`findNewestJobTitles()`](../../../../../../ibexa/translations-management/src/contracts/ReviewQueue/ReviewItemServiceInterface.php), [`findDistinctContentTypeIdentifiers()`](../../../../../../ibexa/translations-management/src/contracts/ReviewQueue/ReviewItemServiceInterface.php), [`findDistinctTargetLanguageIds()`](../../../../../../ibexa/translations-management/src/contracts/ReviewQueue/ReviewItemServiceInterface.php), and [`findDistinctCreatorIds()`](../../../../../../ibexa/translations-management/src/contracts/ReviewQueue/ReviewItemServiceInterface.php), with the Criterion as an optional argument, to list the values available among the matching translations, for example, to build filters

## Translation review queue Search Criteria

Translation review queue Search Criteria implement the [`Ibexa\Contracts\TranslationsManagement\ReviewQueue\Values\Criterion\CriterionInterface`](../../../../../../ibexa/translations-management/src/contracts/ReviewQueue/Values/Criterion/CriterionInterface.php) interface. Only the Criteria from this namespace are supported: you can't create custom ones. `LogicalAnd` and `LogicalOr` are the only composite Criteria: there is no `LogicalNot`.

| Criterion                                                                                                                                                                                                   | Description                                                                                                                                                                                                                                                                                      |
| ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| [`Ibexa\Contracts\TranslationsManagement\ReviewQueue\Values\Criterion\ContentNameCriterion`](../../../../../../ibexa/translations-management/src/contracts/ReviewQueue/Values/Criterion/ContentNameCriterion.php)                     | Find translations whose content name contains the given phrase, case-insensitive. The name is the source language name of the published version, or the main language name if there is none. Translations of deleted content never match                                                         |
| [`Ibexa\Contracts\TranslationsManagement\ReviewQueue\Values\Criterion\ContentTypeCriterion`](../../../../../../ibexa/translations-management/src/contracts/ReviewQueue/Values/Criterion/ContentTypeCriterion.php)                     | Find translations of content items of any of the given content types, identified by content type identifier. Translations of deleted content never match                                                                                                                                         |
| [`Ibexa\Contracts\TranslationsManagement\ReviewQueue\Values\Criterion\JobCreatorCriterion`](../../../../../../ibexa/translations-management/src/contracts/ReviewQueue/Values/Criterion/JobCreatorCriterion.php)                       | Find translations from bulk translation jobs created by any of the given user IDs. Individual translations never match                                                                                                                                                                           |
| [`Ibexa\Contracts\TranslationsManagement\ReviewQueue\Values\Criterion\JobIdCriterion`](../../../../../../ibexa/translations-management/src/contracts/ReviewQueue/Values/Criterion/JobIdCriterion.php)                                 | Find translations from any of the given bulk translation jobs, identified by job ID. Individual translations never match                                                                                                                                                                         |
| [`Ibexa\Contracts\TranslationsManagement\ReviewQueue\Values\Criterion\JobItemStatusCriterion`](../../../../../../ibexa/translations-management/src/contracts/ReviewQueue/Values/Criterion/JobItemStatusCriterion.php)                 | Find translations from bulk translation job items with any of the given [`Ibexa\Contracts\TranslationsManagement\BulkTranslations\Values\JobItemStatus`](../../../../../../ibexa/translations-management/src/contracts/BulkTranslations/Values/JobItemStatus.php) values. Individual translations never match       |
| [`Ibexa\Contracts\TranslationsManagement\ReviewQueue\Values\Criterion\LogicalAnd`](../../../../../../ibexa/translations-management/src/contracts/ReviewQueue/Values/Criterion/LogicalAnd.php)                                         | Composite criterion to group multiple criteria using the AND condition                                                                                                                                                                                                                           |
| [`Ibexa\Contracts\TranslationsManagement\ReviewQueue\Values\Criterion\LogicalOr`](../../../../../../ibexa/translations-management/src/contracts/ReviewQueue/Values/Criterion/LogicalOr.php)                                           | Composite criterion to group multiple criteria using the OR condition                                                                                                                                                                                                                            |
| [`Ibexa\Contracts\TranslationsManagement\ReviewQueue\Values\Criterion\NeverReviewedCriterion`](../../../../../../ibexa/translations-management/src/contracts/ReviewQueue/Values/Criterion/NeverReviewedCriterion.php)                 | Find translations that wait for review and that no reviewer ever approved or rejected. Takes no arguments                                                                                                                                                                                        |
| [`Ibexa\Contracts\TranslationsManagement\ReviewQueue\Values\Criterion\NoReviewActivitySinceCriterion`](../../../../../../ibexa/translations-management/src/contracts/ReviewQueue/Values/Criterion/NoReviewActivitySinceCriterion.php) | Find translations that wait for review and weren't approved or rejected after the given date. The creation of the translation counts as its first activity, so a translation created after the date never matches. Content edits and new versions don't count as activity                        |
| [`Ibexa\Contracts\TranslationsManagement\ReviewQueue\Values\Criterion\NotApprovedLongerThanCriterion`](../../../../../../ibexa/translations-management/src/contracts/ReviewQueue/Values/Criterion/NotApprovedLongerThanCriterion.php) | Find translations created at or before the given date that still wait for review. A rejected translation stays in the queue, so it keeps waiting since its creation                                                                                                                              |
| [`Ibexa\Contracts\TranslationsManagement\ReviewQueue\Values\Criterion\ProviderCriterion`](../../../../../../ibexa/translations-management/src/contracts/ReviewQueue/Values/Criterion/ProviderCriterion.php)                           | Find translations produced by any of the given [translation providers](../../../translations_management/configure_translations_management/index.md#configure-translation-providers), for example, `deepl` or `google`                                                                 |
| [`Ibexa\Contracts\TranslationsManagement\ReviewQueue\Values\Criterion\ReviewStatusCriterion`](../../../../../../ibexa/translations-management/src/contracts/ReviewQueue/Values/Criterion/ReviewStatusCriterion.php)                   | Find translations with any of the given [`Ibexa\Contracts\TranslationsManagement\AutoTranslate\AutoTranslationReviewStatus`](../../../../../../ibexa/translations-management/src/contracts/AutoTranslate/AutoTranslationReviewStatus.php) values, for example, `STATUS_FOR_REVIEW` or `STATUS_TRANSLATED` |
| [`Ibexa\Contracts\TranslationsManagement\ReviewQueue\Values\Criterion\SubtreeCriterion`](../../../../../../ibexa/translations-management/src/contracts/ReviewQueue/Values/Criterion/SubtreeCriterion.php)                             | Find translations of content items with a location in any of the given subtrees, identified by location path string, for example, `/1/2/`. Location visibility isn't taken into account                                                                                                          |
| [`Ibexa\Contracts\TranslationsManagement\ReviewQueue\Values\Criterion\TargetLanguageCriterion`](../../../../../../ibexa/translations-management/src/contracts/ReviewQueue/Values/Criterion/TargetLanguageCriterion.php)               | Find translations into any of the given target languages, identified by language code                                                                                                                                                                                                            |

## Example

The following example finds the translations into a language that wait for review, and that nobody reviewed yet or that wait for more than a week:

```php
use DateTimeImmutable;
use Ibexa\Contracts\TranslationsManagement\AutoTranslate\AutoTranslationReviewStatus;
use Ibexa\Contracts\TranslationsManagement\ReviewQueue\ReviewItemServiceInterface;
use Ibexa\Contracts\TranslationsManagement\ReviewQueue\Values\Criterion as ReviewCriterion;
use Ibexa\Contracts\TranslationsManagement\ReviewQueue\Values\ReviewItemQuery;

// ...

$reviewItems = $this->reviewItemService->findReviewItems(
    new ReviewItemQuery(
        new ReviewCriterion\LogicalAnd(
            new ReviewCriterion\ReviewStatusCriterion(AutoTranslationReviewStatus::STATUS_FOR_REVIEW),
            new ReviewCriterion\TargetLanguageCriterion($languageCode),
            new ReviewCriterion\LogicalOr(
                new ReviewCriterion\NeverReviewedCriterion(),
                new ReviewCriterion\NotApprovedLongerThanCriterion(new DateTimeImmutable('-7 days'))
            )
        ),
        [
            new SortClause(SortField::NAME),
        ],
        10
    )
);
$output->writeln(sprintf('%d %s translations wait for review:', $reviewItems->totalCount, $languageCode));
foreach ($reviewItems as $reviewItem) {
    $output->writeln(sprintf(
        '- content ID %d, version %d, translated by %s',
        $reviewItem->contentId,
        $reviewItem->versionNo,
        $reviewItem->providerIdentifier ?? 'no provider'
    ));
}
```
