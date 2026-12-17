---
description: Search Criteria available for the translation review queue of Translations management
month_change: true
---

# Translation review queue Search Criteria reference

Translation review queue Search Criteria are found in the [`Ibexa\Contracts\TranslationsManagement\ReviewQueue\Values\Criterion`](/api/php_api/php_api_reference/namespaces/ibexa-contracts-translationsmanagement-reviewqueue-values-criterion.html) namespace.
Use them to [find machine translations by review status](translations_management_api.md#find-translations-by-review-status) with the following methods of [`ReviewItemServiceInterface`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-ReviewQueue-ReviewItemServiceInterface.html):

- [`findReviewItems()`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-ReviewQueue-ReviewItemServiceInterface.html#method_findReviewItems), with the Criterion as the first argument of a [`ReviewItemQuery`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-ReviewQueue-Values-ReviewItemQuery.html).
  To sort the results, see [Translation review queue Sort Clauses reference](review_queue_sort_clauses.md).
- [`findNewestJobTitles()`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-ReviewQueue-ReviewItemServiceInterface.html#method_findNewestJobTitles), [`findDistinctContentTypeIdentifiers()`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-ReviewQueue-ReviewItemServiceInterface.html#method_findDistinctContentTypeIdentifiers), [`findDistinctTargetLanguageIds()`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-ReviewQueue-ReviewItemServiceInterface.html#method_findDistinctTargetLanguageIds), and [`findDistinctCreatorIds()`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-ReviewQueue-ReviewItemServiceInterface.html#method_findDistinctCreatorIds), with the Criterion as an optional argument, to list the values available among the matching translations, for example, to build filters

## Translation review queue Search Criteria

Translation review queue Search Criteria implement the [`CriterionInterface`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-ReviewQueue-Values-Criterion-CriterionInterface.html) interface.
Only the Criteria from this namespace are supported: you can't create custom ones.
`LogicalAnd` and `LogicalOr` are the only composite Criteria: there is no `LogicalNot`.

| Criterion | Description |
|---|---|
| [ContentNameCriterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-ReviewQueue-Values-Criterion-ContentNameCriterion.html) | Find translations whose content name contains the given phrase, case-insensitive. The name is the source language name of the published version, or the main language name if there is none. Translations of deleted content never match |
| [ContentTypeCriterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-ReviewQueue-Values-Criterion-ContentTypeCriterion.html) | Find translations of content items of any of the given content types, identified by content type identifier. Translations of deleted content never match |
| [JobCreatorCriterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-ReviewQueue-Values-Criterion-JobCreatorCriterion.html) | Find translations from bulk translation jobs created by any of the given user IDs. Individual translations never match |
| [JobIdCriterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-ReviewQueue-Values-Criterion-JobIdCriterion.html) | Find translations from any of the given bulk translation jobs, identified by job ID. Individual translations never match |
| [JobItemStatusCriterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-ReviewQueue-Values-Criterion-JobItemStatusCriterion.html) | Find translations from bulk translation job items with any of the given [`JobItemStatus`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-Values-JobItemStatus.html) values. Individual translations never match |
| [LogicalAnd](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-ReviewQueue-Values-Criterion-LogicalAnd.html) | Composite criterion to group multiple criteria using the AND condition |
| [LogicalOr](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-ReviewQueue-Values-Criterion-LogicalOr.html) | Composite criterion to group multiple criteria using the OR condition |
| [NeverReviewedCriterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-ReviewQueue-Values-Criterion-NeverReviewedCriterion.html) | Find translations that wait for review and that no reviewer ever approved or rejected. Takes no arguments |
| [NoReviewActivitySinceCriterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-ReviewQueue-Values-Criterion-NoReviewActivitySinceCriterion.html) | Find translations that wait for review and weren't approved or rejected after the given date. The creation of the translation counts as its first activity, so a translation created after the date never matches. Content edits and new versions don't count as activity |
| [NotApprovedLongerThanCriterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-ReviewQueue-Values-Criterion-NotApprovedLongerThanCriterion.html) | Find translations created at or before the given date that still wait for review. A rejected translation stays in the queue, so it keeps waiting since its creation |
| [ProviderCriterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-ReviewQueue-Values-Criterion-ProviderCriterion.html) | Find translations produced by any of the given [translation providers](configure_translations_management.md#configure-translation-providers), for example, `deepl` or `google` |
| [ReviewStatusCriterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-ReviewQueue-Values-Criterion-ReviewStatusCriterion.html) | Find translations with any of the given [`AutoTranslationReviewStatus`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-AutoTranslate-AutoTranslationReviewStatus.html) values, for example, `STATUS_FOR_REVIEW` or `STATUS_TRANSLATED` |
| [SubtreeCriterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-ReviewQueue-Values-Criterion-SubtreeCriterion.html) | Find translations of content items with a location in any of the given subtrees, identified by location path string, for example, `/1/2/`. Location visibility isn't taken into account |
| [TargetLanguageCriterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-ReviewQueue-Values-Criterion-TargetLanguageCriterion.html) | Find translations into any of the given target languages, identified by language code |

## Example

The following example finds the translations into a language that wait for review, and that nobody reviewed yet or that wait for more than a week:

``` php
[[= include_code('code_samples/translations_management/src/Command/TranslationsSearchCommand.php', 7, 7) =]]
[[= include_code('code_samples/translations_management/src/Command/TranslationsSearchCommand.php', 15, 18) =]]

// ...

[[= include_code('code_samples/translations_management/src/Command/TranslationsSearchCommand.php', 79, 103, remove_indent=True) =]]
```
