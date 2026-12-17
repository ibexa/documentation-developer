# Translations management events

Events that are triggered when working with translations management.

The [Translations management](../../../translations_management/translations_management_guide/index.md) package dispatches events when it translates content, creates side-by-side translation drafts, records translation attempts and review decisions, and runs [bulk translation jobs](../../../translations_management/configure_translations_management/index.md#configure-translations-hub).

## Translation events

Translation events are dispatched for every field in each selected target language. Use them for logging, analytics, and observability. Both events are read-only, you can't use them to override the translation result.

| Event                                                                                                                                                                            | Dispatched by                        | Dispatched when                                      |
| -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------ | ---------------------------------------------------- |
| [`Ibexa\Contracts\TranslationsManagement\AutoTranslate\Event\BeforeTranslateEvent`](../../../../../../ibexa/translations-management/src/contracts/AutoTranslate/Event/BeforeTranslateEvent.php) | `EventDispatchingProviderTranslator` | Before a translation request is sent to the provider |
| [`Ibexa\Contracts\TranslationsManagement\AutoTranslate\Event\TranslateEvent`](../../../../../../ibexa/translations-management/src/contracts/AutoTranslate/Event/TranslateEvent.php)             | `EventDispatchingProviderTranslator` | After a translation response is received             |

## Side-by-side creation events

Side-by-side creation events are dispatched when preparing a new translation draft.

| Event                                                                                                                                                                                                                   | Dispatched by                        | Dispatched when                                                  |
| ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------ | ---------------------------------------------------------------- |
| [`Ibexa\Contracts\TranslationsManagement\SideBySide\Event\OnContentSideBySideTranslationCreateEvent`](../../../../../../ibexa/translations-management/src/contracts/SideBySide/Event/OnContentSideBySideTranslationCreateEvent.php) | `ContentTranslationCreateController` | When creating a draft side-by-side translation of a content item |
| [`Ibexa\Contracts\TranslationsManagement\SideBySide\Event\OnProductSideBySideTranslationCreateEvent`](../../../../../../ibexa/translations-management/src/contracts/SideBySide/Event/OnProductSideBySideTranslationCreateEvent.php) | `ProductTranslationViewController`   | When creating a draft side-by-side translation of a product      |

## Translation attempt events

Translation attempt events are dispatched once for each content item and target language that a translation provider is asked to translate: in the back office, in [bulk translation jobs](../../../translations_management/configure_translations_management/index.md#configure-translations-hub), and with the [console command](../../../translations_management/translations_management_api/index.md#translate-content-items). They implement [`Ibexa\Contracts\TranslationsManagement\AutoTranslate\Event\TranslationAttemptEventInterface`](../../../../../../ibexa/translations-management/src/contracts/AutoTranslate/Event/TranslationAttemptEventInterface.php), which gives access to the content ID, the provider identifier, and the source and target language codes. If a listener throws an exception, the exception is logged and doesn't stop the translation.

| Event                                                                                                                                                                                                          | Dispatched when                                                                                                  |
| -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------- |
| [`Ibexa\Contracts\TranslationsManagement\AutoTranslate\Event\TranslationAttemptSucceededEvent`](../../../../../../ibexa/translations-management/src/contracts/AutoTranslate/Event/TranslationAttemptSucceededEvent.php)       | After the provider translated the content item, also when the translated draft is discarded later                |
| [`Ibexa\Contracts\TranslationsManagement\AutoTranslate\Event\TranslationAttemptFailedEvent`](../../../../../../ibexa/translations-management/src/contracts/AutoTranslate/Event/TranslationAttemptFailedEvent.php)             | When the request to the provider failed                                                                          |
| [`Ibexa\Contracts\TranslationsManagement\AutoTranslate\Event\TranslationDraftCreationFailedEvent`](../../../../../../ibexa/translations-management/src/contracts/AutoTranslate/Event/TranslationDraftCreationFailedEvent.php) | When the provider translated the content item, but the translated draft or its review status couldn't be created |

## Review events

| Event                                                                                                                                                                                                                  | Dispatched when                                                                                                                                                   |
| ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| [`Ibexa\Contracts\TranslationsManagement\AutoTranslate\Event\AutoTranslationReviewStatusUpdatedEvent`](../../../../../../ibexa/translations-management/src/contracts/AutoTranslate/Event/AutoTranslationReviewStatusUpdatedEvent.php) | After the review status of one or more machine translations changed, for example when a reviewer approved or rejected them, or when the translation was published |

A batch update, such as approving many translations at once, dispatches the event once, with the IDs of all the updated auto-translation records. The event's context identifies the content item or product when the update concerned a single one, and is `null` otherwise.

## Bulk translation events

Bulk translation events are dispatched by the worker that [processes bulk translation jobs](../../../translations_management/configure_translations_management/index.md#process-bulk-translation-jobs-in-background). They're informative: you can't use them to change the job.

| Event                                                                                                                                                                                                     | Dispatched when                                                                            |
| --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------ |
| [`Ibexa\Contracts\TranslationsManagement\BulkTranslations\Event\BulkTranslationJobStartedEvent`](../../../../../../ibexa/translations-management/src/contracts/BulkTranslations/Event/BulkTranslationJobStartedEvent.php)   | When the worker starts processing a pending job                                            |
| [`Ibexa\Contracts\TranslationsManagement\BulkTranslations\Event\BulkTranslationJobFinishedEvent`](../../../../../../ibexa/translations-management/src/contracts/BulkTranslations/Event/BulkTranslationJobFinishedEvent.php) | When a job ends with the "For review", "Completed", or "Failed" status, also after a retry |
| [`Ibexa\Contracts\TranslationsManagement\BulkTranslations\Event\BulkTranslationJobRemovedEvent`](../../../../../../ibexa/translations-management/src/contracts/BulkTranslations/Event/BulkTranslationJobRemovedEvent.php)   | When the removal of a job that a user requested ends                                       |

`BulkTranslationJobStartedEvent` isn't dispatched again when a job resumes after the worker stopped, so listeners might miss the start of a job. `BulkTranslationJobFinishedEvent` carries the final status and the number of failed items. `BulkTranslationJobRemovedEvent` carries the number of remaining items: if some drafts couldn't be removed, the job stays listed with these items. If the number is 0, the job was removed completely.
