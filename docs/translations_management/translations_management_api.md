---
description: Use the PHP API, REST API, and console commands to translate content, work with bulk translation jobs, read translation analytics, and maintain translation data.
month_change: true
---

# Translations management API

Translations management offers the following ways to work with translations outside the back office:

- [PHP API](#php-api) - find content that misses a translation, work with bulk translation jobs and review statuses, and read translation analytics
- [REST API](#rest-api) - do everything that the **Translations** screen of Translations hub does, including starting bulk translation jobs
- [console commands](#console-commands) - translate single content items and maintain translation data

## PHP API

The PHP API services of Translations hub let you build your own reports or automate the review of bulk translation jobs:

- [`ContentDiscoveryServiceInterface`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-ContentDiscoveryServiceInterface.html) finds content items that miss a translation
- [`JobServiceInterface`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-JobServiceInterface.html) reads bulk translation jobs and their items, and reviews, retries, and removes them
- [`ReviewItemServiceInterface`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-ReviewQueue-ReviewItemServiceInterface.html) lists machine translations by review status, both from bulk translation jobs and from individual translations
- [`TranslationCoverageProviderInterface`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-Analytics-TranslationCoverageProviderInterface.html), [`TranslationBacklogProviderInterface`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-Analytics-TranslationBacklogProviderInterface.html), and [`TranslationStaleOwnersProviderInterface`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-Analytics-TranslationStaleOwnersProviderInterface.html) return translation analytics

All of them respect the permissions of the current user.
For more information, see [Translations hub permissions]([[= user_doc =]]/translations/translations_hub/#permissions).

To start bulk translation jobs, use the [REST API](#rest-api).

### Find content that misses translation

[`ContentDiscoveryServiceInterface::findMissingTranslations()`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-ContentDiscoveryServiceInterface.html#method_findMissingTranslations) returns the content items that don't have a published version in the target language, and that the current user can translate into it.
Like the **Missing** tab, it searches the content structure and leaves out products.

Pass a [`ContentDiscoveryQuery`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-ContentDiscoveryQuery.html) with the target language code.
You can also filter the results by content type identifier, by a search phrase, and by a scope, such as a subtree or a source language, and set sorting and pagination.
For the list of Search Criteria and sort fields, see [Missing translation Search Criteria reference](missing_translation_criteria.md) and [Missing translation Sort Clauses reference](missing_translation_sort_clauses.md).
The method returns a `SearchResult` with `Content` objects.

### Read translation analytics

The analytics providers return the data that the **Analytics** screen of Translations hub shows.
Without a [`SubtreeCriterion`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-Analytics-Query-Criterion-SubtreeCriterion.html), they cover the whole content structure, and they count only the content items that the current user can read.

| Provider | Query | Returns |
|---|---|---|
| `TranslationCoverageProviderInterface::getTranslationCoverage()` | [`TranslationCoverageQuery`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-Analytics-Query-TranslationCoverageQuery.html) | For each language, the number of content items that are translated, missing, or outdated, the coverage ratio, and the average number of times the source was published again after the outdated translations |
| `TranslationBacklogProviderInterface::getTranslationBacklog()` | [`TranslationBacklogQuery`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-Analytics-Query-TranslationBacklogQuery.html) | Content items that need a new translation or an update of an outdated one |
| `TranslationStaleOwnersProviderInterface::getStaleOwnerIds()` | [`TranslationStaleOwnersQuery`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-Analytics-Query-TranslationStaleOwnersQuery.html) | IDs of the owners of content items with an outdated translation |

You can narrow the results with criteria from the `Ibexa\Contracts\TranslationsManagement\Analytics\Query\Criterion` namespace, for example, by subtree, content type, or publication date.
Not every provider supports every criterion: an unsupported criterion results in an `UnsupportedCriterionException`.
For the list of criteria and the providers that support them, see [Translation analytics Search Criteria reference](translation_analytics_criteria.md).

The following example prints the translation coverage of a language and the first content items that miss a translation into it:

``` php
[[= include_file('code_samples/translations_management/src/Command/TranslationsHubOverviewCommand.php') =]]
```

### Work with bulk translation jobs

[`JobServiceInterface`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-JobServiceInterface.html) gives access to the jobs listed in the **History** tab of Translations hub:

- `findBulkTranslationJobs()` and `countBulkTranslationJobs()` find jobs by status, target language, creator, title, or subtree, by using a [`JobQuery`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-Values-JobQuery.html)
- `getBulkTranslationJob()` loads a job by its ID
- `findJobItems()` lists the items of a job, optionally filtered by item status, review status, target language, or content type, by using a [`JobItemQuery`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-Values-JobItemQuery.html)
- `reviewBulkTranslationJobItems()` approves or rejects the translations of many job items at once
- `retryBulkTranslationJob()` translates the failed items of a finished job again
- `retranslateJobItem()` translates a single item of a finished job again, and removes its previous draft.
  The job then returns to the "For review" status
- `removeBulkTranslationJob()` removes a job, or cancels it first if it's pending or in progress.
  Its `keepDrafts` argument decides whether the drafts that the job created are removed (`false`) or kept (`true`).
  You can keep the drafts only for a job that didn't create all its translations, for example, a cancelled job

For the list of Search Criteria and sort fields, see [Bulk translation job Search Criteria reference](bulk_translation_job_criteria.md) and [Bulk translation job Sort Clauses reference](bulk_translation_job_sort_clauses.md).

Retrying, translating again, and removing happen in the [background](configure_translations_management.md#process-bulk-translation-jobs-in-background).

A job has one of the following statuses, defined in [`JobStatus`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-Values-JobStatus.html): `pending`, `in_progress`, `for_review`, `completed`, `failed`, or `cancelled`.
A job is `cancelled` when you remove it while it's pending or in progress.
Items of a job use [`JobItemStatus`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-Values-JobItemStatus.html): `pending`, `in_progress`, `completed`, `failed`, `cancelled`, or `not_created`.

When an item fails, its reason is one of the [`TranslationFailureReason`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-AutoTranslate-TranslationFailureReason.html) values, returned as `errorCode` by the REST API.
It's the reason of the last attempt, and it stays until the item is retried.

When a content item of a job is moved to the trash, its items don't count as failed or waiting for review anymore, so a job can be completed even if it contains them.
If such an item failed, it gets the `content_removed` reason.
When the content item is restored from the trash, the failed item gets the `content_restored` reason, and the job is recalculated.
Whether the content item is in the trash now is a separate `removed` flag of the item, returned by the `/job/{id}/items` endpoint of the REST API.

The following example lists the jobs that wait for review or failed, together with their failed items, and can retry the failed items or approve all translations of a job:

``` php
[[= include_file('code_samples/translations_management/src/Command/BulkTranslationJobsCommand.php') =]]
```

### Find translations by review status

[`ReviewItemServiceInterface::findReviewItems()`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-ReviewQueue-ReviewItemServiceInterface.html#method_findReviewItems) returns machine translations, like the **For review** and **Translated** tabs do.
Unlike `JobServiceInterface::findJobItems()`, it includes translations that editors created one by one, outside of bulk translation jobs.

Pass a [`ReviewItemQuery`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-ReviewQueue-Values-ReviewItemQuery.html) with criteria from the `Ibexa\Contracts\TranslationsManagement\ReviewQueue\Values\Criterion` namespace, for example `ReviewStatusCriterion`, `TargetLanguageCriterion`, `JobIdCriterion`, or `ProviderCriterion`, and combine them with `LogicalAnd` and `LogicalOr`.
Published translations aren't returned.
For the list of criteria and sort fields, see [Translation review queue Search Criteria reference](review_queue_criteria.md) and [Translation review queue Sort Clauses reference](review_queue_sort_clauses.md).
Each returned [`ReviewItem`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-ReviewQueue-Values-ReviewItem.html) contains the content ID, version number, languages, provider, review status, and, for translations from a bulk translation job, the job context.

## REST API

The REST API of Translations hub covers everything that the **Translations** screen does, including starting bulk translation jobs.
Its endpoints are available under `/api/ibexa/translations-hub/bulk-translation/`:

| Method | Endpoint | Description |
|---|---|---|
| `GET` | `/missing` | List content items that miss a translation |
| `GET` | `/missing/ids` | List the IDs of content items that miss a translation, for selecting them in a job |
| `GET` | `/missing/filters` | List the filter choices of the missing translations list |
| `GET` | `/outdated` | List outdated translations |
| `GET` | `/outdated/filters` | List the filter choices of the outdated translations list |
| `POST` | `/setup` | Preview a bulk translation job for the selected content items, without creating it |
| `POST` | `/start` | Start a bulk translation job |
| `GET` | `/history` | List bulk translation jobs |
| `GET` | `/history/filters` | List the filter choices of the job list |
| `GET` | `/job/{id}` | Get the summary of a job |
| `GET` | `/job/{id}/items` | List the items of a job |
| `POST` | `/job/{id}/retry` | Retry the failed items of a job |
| `DELETE` | `/job/{id}` | Remove a job, with the required `keepDrafts` query parameter set to `true` or `false`, like [`removeBulkTranslationJob()`](#work-with-bulk-translation-jobs) |
| `POST` | `/job-items/{id}/retranslate` | Translate a single job item again. Fails with `409 Conflict` when the content item is in the trash |
| `POST` | `/job-items/bulk-review` | Approve or reject the translations of many job items |
| `GET` | `/for-review` | List translations that wait for review |
| `GET` | `/for-review/filters` | List the filter choices of the review list |
| `GET` | `/translated` | List accepted translations that aren't published yet |
| `GET` | `/translated/filters` | List the filter choices of the accepted translations list |
| `POST` | `/translated/bulk-delete` | Delete the drafts of many accepted translations |

For request and response details, see the [REST API reference](https://doc.ibexa.co/en/6.0/api/rest_api/rest_api_reference/rest_api_reference.html#tag/Translations-Management).

To start a job, send the IDs of the content items, the source language, the target languages, and the provider identifier, for example:

``` bash
curl -X POST https://example.com/api/ibexa/translations-hub/bulk-translation/start \
    -H 'Content-Type: application/json' \
    -H 'Accept: application/json' \
    -d '{"contentIds": [57, 58, 59], "sourceLanguage": "eng-GB", "targetLanguages": ["ger-DE"], "provider": "deepl", "title": "German launch", "includeExistingTranslations": false}'
```

If no enabled translation provider supports the language pair, omit `provider` or set it to `null`.
The job then creates empty drafts in the target languages, with the "For review" status, for editors to translate.

The response says whether a job was started, its ID, and how many content items were accepted or skipped.
The job leaves out content items that don't exist, products, content items that don't have a version in the source language, and content items that the user can't translate, and, unless `includeExistingTranslations` is `true`, content items that already have all the target translations.
One job can contain at most 500 translations, counted as content items multiplied by target languages.
If a job for one of the target languages is already pending or in progress, the request fails with the `409 Conflict` status.

Errors are returned as [error documents](/api/php_api/php_api_reference/classes/Ibexa-Contracts-ApiPlatform-Error-IbexaError.html) that contain a machine-readable `code` and a `localizedMessage` translated into the user's language.
Validation errors also list the `violations`.

These endpoints use the same [authentication](rest_api_authentication.md) as the rest of the REST API.
With session authentication, requests that change data must contain the `X-CSRF-Token` header.

The [REST API reference](/api/rest_api/rest_api_reference/rest_api_reference.html) doesn't list these endpoints.
To get their full OpenAPI description, with request and response schemas, export it from your project:

``` bash
php bin/console api:openapi:export --output=openapi.json
```

## Console commands

### Translate content items

For the purposes of batch processing, automation, and other scripted actions, the [Translations management](translations_management_guide.md) package exposes a command that automatically translates content items or products by using any of the configured providers:

``` bash
php bin/console ibexa:translations:auto-translate-content \
    --content-id=42 \
    --provider=deepl \
    --from=eng-GB \
    --to=fre-FR
```

!!! tip "Command alias"

    You can use `ibexa:translations:translate-content` as an alias.

The command uses the same provider configuration and field value transformers as the UI.
Therefore, depending on the specific command options used, the result can be the same as if an editor [triggered the automated translation manually]([[= user_doc =]]/translations/translate_content/#add-translation).

Without the `--draft-only` option, the translation generated with a CLI command is instantly published, while a manual one requires that a human publishes it.

#### Command options

| Option | Required | Description |
|---|---|---|
| `--content-id` | Yes | ID of the content item or product to translate |
| `--provider` | Yes | Identifier of the translation provider to use |
| `--from` | Yes | Source language code |
| `--to` | Yes | Target language code |
| `--user-id` | No | Repository user ID to run the translation (default: `14`, which is the Administrator user) |
| `--draft-only` | No | Create a translated draft without publishing it |

### Purge translation attempts

[[= product_name =]] records every attempt to translate a content item with a translation provider, including attempts that failed.
Provider statistics in analytics use these records to calculate how often requests to each provider fail.

To remove attempts older than a specific number of days, run the `ibexa:translations:purge-translation-attempts` command.
By default, it removes attempts older than 365 days.
First, list the attempts that the command would remove:

``` bash
php bin/console ibexa:translations:purge-translation-attempts --older-than=180 --dry-run
```

Then, remove them:

``` bash
php bin/console ibexa:translations:purge-translation-attempts --older-than=180 --force
```

Without `--dry-run` or `--force`, the command doesn't remove anything.
After a purge, provider statistics no longer include the removed attempts.

### Reset stuck removals

When a user deletes a bulk translation job, or deletes drafts in the **Translated** tab, the job or the drafts disappear from the list while the worker removes them in the background.
If the removal doesn't finish, for example because the message was lost, you can list them again so that users can repeat the action:

- To list bulk translation jobs in the **History** tab again, run `ibexa:translations:reset-pending-job-removals` with job IDs, or with the `--all` option:

    ``` bash
    php bin/console ibexa:translations:reset-pending-job-removals 12 15
    ```

- To list translations in the **Translated** tab again, run `ibexa:translations:reset-pending-draft-removals` with the IDs of auto-translation records, or with the `--all` option:

    ``` bash
    php bin/console ibexa:translations:reset-pending-draft-removals --all
    ```
