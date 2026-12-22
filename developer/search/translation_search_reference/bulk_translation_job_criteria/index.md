# Bulk translation job Search Criteria reference

Search Criteria available for bulk translation jobs and job items of Translations management

To [work with bulk translation jobs](../../../translations_management/translations_management_api/index.md#work-with-bulk-translation-jobs), [`Ibexa\Contracts\TranslationsManagement\BulkTranslations\JobServiceInterface`](../../../../../../ibexa/translations-management/src/contracts/BulkTranslations/JobServiceInterface.php) searches for jobs and job items by using query objects. Unlike other searches, these queries don't take Search Criterion objects: you set the Search Criteria as arguments of the query. All the arguments you set must match.

## Bulk translation job Search Criteria

[`findBulkTranslationJobs()`](../../../../../../ibexa/translations-management/src/contracts/BulkTranslations/JobServiceInterface.php) and [`countBulkTranslationJobs()`](../../../../../../ibexa/translations-management/src/contracts/BulkTranslations/JobServiceInterface.php) take a [`Ibexa\Contracts\TranslationsManagement\BulkTranslations\Values\JobQuery`](../../../../../../ibexa/translations-management/src/contracts/BulkTranslations/Values/JobQuery.php) with the following Search Criteria:

| Argument                                                                                                                                                                                             | Description                                                                                                                                                                                                                                          |
| ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| [`statuses`](../../../../../../ibexa/translations-management/src/contracts/BulkTranslations/Values/JobQuery.php)                       | Find jobs with any of the given [`Ibexa\Contracts\TranslationsManagement\BulkTranslations\Values\JobStatus`](../../../../../../ibexa/translations-management/src/contracts/BulkTranslations/Values/JobStatus.php) values. An empty list (default) matches every status  |
| [`targetLanguageCodes`](../../../../../../ibexa/translations-management/src/contracts/BulkTranslations/Values/JobQuery.php) | Find jobs that translate into any of the given languages, identified by language code                                                                                                                                                                |
| [`creatorId`](../../../../../../ibexa/translations-management/src/contracts/BulkTranslations/Values/JobQuery.php)                     | Find jobs created by the user with the given ID                                                                                                                                                                                                      |
| [`search`](../../../../../../ibexa/translations-management/src/contracts/BulkTranslations/Values/JobQuery.php)                           | Find jobs whose title contains the given phrase, case-insensitive                                                                                                                                                                                    |
| [`subtreePathStrings`](../../../../../../ibexa/translations-management/src/contracts/BulkTranslations/Values/JobQuery.php)   | Find jobs with at least one item whose content item has a location in any of the given subtrees, identified by location path string, for example, `/1/2/`. With `targetLanguageCodes`, this item must also translate into one of the given languages |

Jobs that are being removed aren't returned.

To sort the jobs, see [Bulk translation job Sort Clauses reference](../bulk_translation_job_sort_clauses/index.md).

## Bulk translation job item Search Criteria

[`findJobItems()`](../../../../../../ibexa/translations-management/src/contracts/BulkTranslations/JobServiceInterface.php) takes a [`Ibexa\Contracts\TranslationsManagement\BulkTranslations\Values\JobItemQuery`](../../../../../../ibexa/translations-management/src/contracts/BulkTranslations/Values/JobItemQuery.php) with the following Search Criteria:

| Argument                                                                                                                                                                                                     | Description                                                                                                                                                                                                                               |
| ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| [`jobId`](../../../../../../ibexa/translations-management/src/contracts/BulkTranslations/Values/JobItemQuery.php)                                 | Required. Find items of the job with the given ID                                                                                                                                                                                         |
| [`status`](../../../../../../ibexa/translations-management/src/contracts/BulkTranslations/Values/JobItemQuery.php)                               | Find items with the given [`Ibexa\Contracts\TranslationsManagement\BulkTranslations\Values\JobItemStatus`](../../../../../../ibexa/translations-management/src/contracts/BulkTranslations/Values/JobItemStatus.php) value                                    |
| [`reviewStatus`](../../../../../../ibexa/translations-management/src/contracts/BulkTranslations/Values/JobItemQuery.php)                   | Find items whose translation has the given [`Ibexa\Contracts\TranslationsManagement\AutoTranslate\AutoTranslationReviewStatus`](../../../../../../ibexa/translations-management/src/contracts/AutoTranslate/AutoTranslationReviewStatus.php) value |
| [`targetLanguageCode`](../../../../../../ibexa/translations-management/src/contracts/BulkTranslations/Values/JobItemQuery.php)       | Find items that translate into the language with the given code                                                                                                                                                                           |
| [`contentTypeIdentifier`](../../../../../../ibexa/translations-management/src/contracts/BulkTranslations/Values/JobItemQuery.php) | Find items of content items of the content type with the given identifier                                                                                                                                                                 |

Job items can't be sorted: they're returned in the order of their creation.

## Example

The following example finds the jobs from the content tree that have "launch" in their title, translate into a language, and wait for review or are completed, newest first. For each job, it counts the articles whose translation waits for review:

```php
use Ibexa\Contracts\CoreSearch\Values\Query\SortDirection;
use Ibexa\Contracts\TranslationsManagement\AutoTranslate\AutoTranslationReviewStatus;
use Ibexa\Contracts\TranslationsManagement\BulkTranslations\JobServiceInterface;
use Ibexa\Contracts\TranslationsManagement\BulkTranslations\Values\JobItemQuery;
use Ibexa\Contracts\TranslationsManagement\BulkTranslations\Values\JobQuery;
use Ibexa\Contracts\TranslationsManagement\BulkTranslations\Values\JobSortField;
use Ibexa\Contracts\TranslationsManagement\BulkTranslations\Values\JobStatus;

// ...

$jobs = $this->jobService->findBulkTranslationJobs(new JobQuery(
    limit: 10,
    statuses: [JobStatus::STATUS_FOR_REVIEW, JobStatus::STATUS_COMPLETED],
    targetLanguageCodes: [$languageCode],
    search: 'launch',
    sortField: JobSortField::CREATED_AT,
    sortDirection: SortDirection::DESC,
    subtreePathStrings: ['/1/2/']
));

foreach ($jobs as $job) {
    $output->writeln(sprintf(
        '#%d %s, created on %s',
        $job->id,
        $job->title ?? 'Untitled',
        $job->createdAt->format('Y-m-d')
    ));

    $articlesForReview = $this->jobService->findJobItems(new JobItemQuery(
        jobId: $job->id,
        reviewStatus: AutoTranslationReviewStatus::STATUS_FOR_REVIEW,
        targetLanguageCode: $languageCode,
        contentTypeIdentifier: 'article'
    ));
    $output->writeln(sprintf('  Articles waiting for review: %d', $articlesForReview->totalCount));
}
```
