# Translation review queue Sort Clauses reference

Sort Clauses available for the translation review queue of Translations management

To sort the machine translations that [`ReviewItemServiceInterface::findReviewItems()`](../../../../../../ibexa/translations-management/src/contracts/ReviewQueue/ReviewItemServiceInterface.php) returns, pass a list of [`Ibexa\Contracts\TranslationsManagement\ReviewQueue\Values\SortClause`](../../../../../../ibexa/translations-management/src/contracts/ReviewQueue/Values/SortClause.php) objects as the second argument of a [`Ibexa\Contracts\TranslationsManagement\ReviewQueue\Values\ReviewItemQuery`](../../../../../../ibexa/translations-management/src/contracts/ReviewQueue/Values/ReviewItemQuery.php). To filter them, see [Translation review queue Search Criteria reference](../review_queue_criteria/index.md).

A `SortClause` takes the following arguments:

- `field` - a [`Ibexa\Contracts\TranslationsManagement\ReviewQueue\Values\SortField`](../../../../../../ibexa/translations-management/src/contracts/ReviewQueue/Values/SortField.php) value, listed below
- (optional) `direction` - [`SortDirection::ASC`](../../../../../../ibexa/core-search/src/contracts/Values/Query/SortDirection.php) (default) or `SortDirection::DESC`

The Sort Clauses apply in the order of the list. Translations that are equal for all of them are ordered by creation, oldest first.

## Sort fields

| Sort field        | Sorting based on                                                                                                                                                                                                          |
| ----------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `JOB_CREATOR`     | Name of the user who created the bulk translation job, ordered as the search engine orders content names. Individual translations, and translations whose job creator doesn't exist anymore, come last in both directions |
| `NAME`            | Content name, case-insensitive: the source language name of the published version, or the main language name if there is none. Accents and locale ordering follow the database collation                                  |
| `PROVIDER`        | Identifier of the translation provider                                                                                                                                                                                    |
| `REVIEW_STATUS`   | Review status                                                                                                                                                                                                             |
| `TARGET_LANGUAGE` | Name of the target language, case-insensitive                                                                                                                                                                             |

## Example

The following example sorts the translations that wait for review by content name:

```php
use Ibexa\Contracts\TranslationsManagement\ReviewQueue\Values\ReviewItemQuery;
use Ibexa\Contracts\TranslationsManagement\ReviewQueue\Values\SortClause;
use Ibexa\Contracts\TranslationsManagement\ReviewQueue\Values\SortField;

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
```
