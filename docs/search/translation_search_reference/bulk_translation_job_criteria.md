---
description: Search criteria available for bulk translation jobs and job items of Translations management
month_change: true
---

# Bulk translation job search criteria reference

To [work with bulk translation jobs](translations_management_api.md#work-with-bulk-translation-jobs), [`JobServiceInterface`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-JobServiceInterface.html) searches for jobs and job items by using query objects.
Unlike other searches, these queries don't take Search Criterion objects: you set the search criteria as arguments of the query.
All the arguments you set must match.

## Bulk translation job search criteria

[`findBulkTranslationJobs()`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-JobServiceInterface.html#method_findBulkTranslationJobs) and [`countBulkTranslationJobs()`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-JobServiceInterface.html#method_countBulkTranslationJobs) take a [`JobQuery`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-Values-JobQuery.html) with the following search criteria:

| Argument | Description |
|---|---|
| [`statuses`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-Values-JobQuery.html#property_statuses) | Find jobs with any of the given [`JobStatus`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-Values-JobStatus.html) values. An empty list (default) matches every status |
| [`targetLanguageCodes`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-Values-JobQuery.html#property_targetLanguageCodes) | Find jobs that translate into any of the given languages, identified by language code |
| [`creatorId`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-Values-JobQuery.html#property_creatorId) | Find jobs created by the user with the given ID |
| [`search`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-Values-JobQuery.html#property_search) | Find jobs whose title contains the given phrase, case-insensitive |
| [`subtreePathStrings`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-Values-JobQuery.html#property_subtreePathStrings) | Find jobs with at least one item whose content item has a location in any of the given subtrees, identified by location path string, for example, `/1/2/`. With `targetLanguageCodes`, this item must also translate into one of the given languages |

Jobs that are being removed aren't returned.

To sort the jobs, see [Bulk translation job sort clauses reference](bulk_translation_job_sort_clauses.md).

## Bulk translation job item search criteria

[`findJobItems()`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-JobServiceInterface.html#method_findJobItems) takes a [`JobItemQuery`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-Values-JobItemQuery.html) with the following search criteria:

| Argument | Description |
|---|---|
| [`jobId`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-Values-JobItemQuery.html#property_jobId) | Required. Find items of the job with the given ID |
| [`status`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-Values-JobItemQuery.html#property_status) | Find items with the given [`JobItemStatus`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-Values-JobItemStatus.html) value |
| [`reviewStatus`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-Values-JobItemQuery.html#property_reviewStatus) | Find items whose translation has the given [`AutoTranslationReviewStatus`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-AutoTranslate-AutoTranslationReviewStatus.html) value |
| [`targetLanguageCode`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-Values-JobItemQuery.html#property_targetLanguageCode) | Find items that translate into the language with the given code |
| [`contentTypeIdentifier`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-Values-JobItemQuery.html#property_contentTypeIdentifier) | Find items of content items of the content type with the given identifier |

Job items can't be sorted: they're returned in the order of their creation.

## Example

The following example finds the jobs from the content tree that have "launch" in their title, translate into a language, and wait for review or are completed, newest first.
For each job, it counts the articles whose translation waits for review:

``` php
[[= include_code('code_samples/translations_management/src/Command/BulkTranslationJobSearchCommand.php', 9, 15) =]]

// ...

[[= include_code('code_samples/translations_management/src/Command/BulkTranslationJobSearchCommand.php', 52, 77, remove_indent=True) =]]
```
