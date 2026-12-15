---
description: Sort Clauses available for the translation review queue of Translations management
month_change: true
---

# Translation review queue Sort Clauses reference

To sort the machine translations that [`ReviewItemServiceInterface::findReviewItems()`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-ReviewQueue-ReviewItemServiceInterface.html#method_findReviewItems) returns, pass a list of [`SortClause`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-ReviewQueue-Values-SortClause.html) objects as the second argument of a [`ReviewItemQuery`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-ReviewQueue-Values-ReviewItemQuery.html).
To filter them, see [Translation review queue Search Criteria reference](review_queue_criteria.md).

A `SortClause` takes the following arguments:

- `field` - a [`SortField`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-ReviewQueue-Values-SortField.html) value, listed below
- (optional) `direction` - [`SortDirection::ASC`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-CoreSearch-Values-Query-SortDirection.html) (default) or `SortDirection::DESC`

The Sort Clauses apply in the order of the list.
Translations that are equal for all of them are ordered by creation, oldest first.

## Sort fields

| Sort field | Sorting based on |
|---|---|
| `JOB_CREATOR` | Name of the user who created the bulk translation job, ordered as the search engine orders content names. Individual translations, and translations whose job creator doesn't exist anymore or can't be read by the current user, come last in both directions |
| `NAME` | Content name, case-insensitive: the source language name of the published version, or the main language name if there is none. Accents and locale ordering follow the database collation |
| `PROVIDER` | Identifier of the translation provider |
| `REVIEW_STATUS` | Review status |
| `TARGET_LANGUAGE` | Name of the target language, case-insensitive |

## Example

The following example sorts the translations that wait for review by content name:

``` php hl_lines="18"
[[= include_code('code_samples/translations_management/src/Command/TranslationsSearchCommand.php', 18, 20) =]]

// ...

[[= include_code('code_samples/translations_management/src/Command/TranslationsSearchCommand.php', 79, 94, remove_indent=True) =]]
```
