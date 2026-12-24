# Bulk translation job Sort Clauses reference

Sort Clauses available for bulk translation jobs of Translations management

To sort the bulk translation jobs that [`JobServiceInterface::findBulkTranslationJobs()`](../../../../../../ibexa/translations-management/src/contracts/BulkTranslations/JobServiceInterface.php) returns, set the following arguments of the [`Ibexa\Contracts\TranslationsManagement\BulkTranslations\Values\JobQuery`](../../../../../../ibexa/translations-management/src/contracts/BulkTranslations/Values/JobQuery.php):

- [`sortField`](../../../../../../ibexa/translations-management/src/contracts/BulkTranslations/Values/JobQuery.php) - a [`Ibexa\Contracts\TranslationsManagement\BulkTranslations\Values\JobSortField`](../../../../../../ibexa/translations-management/src/contracts/BulkTranslations/Values/JobSortField.php) value, listed below
- [`sortDirection`](../../../../../../ibexa/translations-management/src/contracts/BulkTranslations/Values/JobQuery.php) - [`SortDirection::ASC`](../../../../../../ibexa/core-search/src/contracts/Values/Query/SortDirection.php) (default) or `SortDirection::DESC`

You can sort by one field only. Without `sortField`, jobs are sorted by creation date, newest first.

To filter the jobs, see [Bulk translation job Search Criteria reference](../bulk_translation_job_criteria/index.md). Job items can't be sorted.

## Sort fields

| Sort field        | Sorting based on                                                                                                                                                              |
| ----------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `CREATED_AT`      | Creation date of the job                                                                                                                                                      |
| `CREATOR`         | Name of the user who created the job, ordered as the search engine orders content names. Jobs whose creator doesn't exist anymore come last in both directions                |
| `STATUS`          | Status of the job, in the order of the job lifecycle: `pending`, `in_progress`, `for_review`, `completed`, `failed`, `cancelled`                                              |
| `TARGET_LANGUAGE` | Name of the target language, case-insensitive. For a job with several target languages, the first name in alphabetical order. Jobs without items come last in both directions |
| `TITLE`           | Title of the job, case-insensitive. Untitled jobs come first in ascending order                                                                                               |

Text fields follow the database collation for accents and locale ordering. Jobs that are equal for the sort field are ordered by ID, in the sort direction for `TITLE`, and ascending for other fields.

## Example

The following example sorts jobs by creation date, newest first:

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
```
