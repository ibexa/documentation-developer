---
description: Sort clauses available for bulk translation jobs of Translations management
month_change: true
---

# Bulk translation job sort clauses reference

To sort the bulk translation jobs that [`JobServiceInterface::findBulkTranslationJobs()`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-JobServiceInterface.html#method_findBulkTranslationJobs) returns, set the following arguments of the [`JobQuery`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-Values-JobQuery.html):

- [`sortField`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-Values-JobQuery.html#property_sortField) - a [`JobSortField`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-Values-JobSortField.html) value, listed below
- [`sortDirection`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-Values-JobQuery.html#property_sortDirection) - [`SortDirection::ASC`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-CoreSearch-Values-Query-SortDirection.html) (default) or `SortDirection::DESC`

You can sort by one field only.
Without `sortField`, jobs are sorted by creation date, newest first.

To filter the jobs, see [Bulk translation job search criteria reference](bulk_translation_job_criteria.md).
Job items can't be sorted.

## Sort fields

| Sort field | Sorting based on |
|---|---|
| `CREATED_AT` | Creation date of the job |
| `CREATOR` | Name of the user who created the job, ordered as the search engine orders content names. Jobs whose creator doesn't exist anymore come last in both directions |
| `STATUS` | Status of the job, in the order of the job lifecycle: `pending`, `in_progress`, `for_review`, `completed`, `failed`, `cancelled` |
| `TARGET_LANGUAGE` | Name of the target language, case-insensitive. For a job with several target languages, the first name in alphabetical order. Jobs without items come last in both directions |
| `TITLE` | Title of the job, case-insensitive. Untitled jobs come first in ascending order |

Text fields follow the database collation for accents and locale ordering.
Jobs that are equal for the sort field are ordered by ID, in the sort direction for `TITLE`, and ascending for other fields.

## Example

The following example sorts jobs by creation date, newest first:

``` php hl_lines="16 17"
[[= include_code('code_samples/translations_management/src/Command/BulkTranslationJobSearchCommand.php', 9, 15) =]]

// ...

[[= include_code('code_samples/translations_management/src/Command/BulkTranslationJobSearchCommand.php', 52, 60, remove_indent=True) =]]
```
