# Cohesivo v6.0 renames, deprecations and removals

Adapt your project for the Cohesivo v6.0 release.

## Cohesivo v6.0

> **Note: Cohesivo v6.0 isn't released yet**
>
> This page is published ahead of the Cohesivo v6.0 release to give you time to prepare your code for the upcoming changes.
>
> As the work on Cohesivo 6.0 is in progress, this page **isn't exhaustive and will evolve with time**.

As announced during Ibexa Summit 2026, [Ibexa DXP will be renamed to Cohesivo](https://ibexa.ai/en/blog/redefining-the-dxp-from-execution-to-orchestration) to support the new [orchestration platform approach](https://ibexa.ai/en/blog/the-orchestration-era).

To learn more about the new brand, visit the [Cohesivo official site](https://cohesivo.com).

To make the update process between v5 and v6 easier, there are no plans for a large-scale renaming of `Ibexa` to `Cohesivo` in the code, database, or other parts of the product.

This page lists backwards compatibility breaks introduced in Cohesivo v6.0.

## Removed packages

- The `ibexa/app-switcher` package, and its `IbexaAppSwitcherBundle`, is no longer part of the 6.0.
- The `ibexa/automated-translation` package is no longer available as an opt-in. Use [Translations management](../../translations_management/configure_translations_management/index.md) instead.
- The `ibexa/fieldtype-richtext-rte` and `ibexa/ckeditor-premium` packages are removed, because real-time collaborative editing is discontinued. Content can only be shared for preview with [Content sharing](../../content_management/content_sharing/content_sharing/index.md). Remove the `rte/edit` policy from your roles.

## PHP API changes

### ibexa/admin-ui

| Deprecated since | Entity                         | Change                                    |
| ---------------- | ------------------------------ | ----------------------------------------- |
| v4.6             | `ez_icon_path()` Twig function | Removed. Use `ibexa_icon_path()` instead. |

### ibexa/automated-translations

| Deprecated since | Entity                                  | Change                                                                                                                                                                                                                                                                                       |
| ---------------- | --------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| v5.0.10          | `\Ibexa\Contracts\AutomatedTranslation` | The `ibexa/automated-translation` package is replaced by `ibexa/translations-management`. For Translations management API, see [`Ibexa\Contracts\TranslationsManagement`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/namespaces/ibexa-contracts-translationsmanagement.html). |

### ibexa/content-forms

| Deprecated since | Entity                                                                       | Change                                                                                                                                                                                                                                                                                                                |
| ---------------- | ---------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| v4.6             | `\Ibexa\ContentForms\Content\Form\Provider\GroupedContentFormFieldsProvider` | Removed. `\Ibexa\Contracts\ContentForms\Content\Form\Provider\GroupedContentFormFieldsProviderInterface::getGroupedFields()` now returns field identifiers keyed by field group identifier instead of the translated field group name. In custom templates, render the group name with `ibexa_field_group_name(key)`. |

### ibexa/http-cache

| Deprecated since | Entity                                                                                                                                                       | Change                                                                                                                                                                                                                                                                                                                                                     |
| ---------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------ | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| N/A              | `\Ibexa\HttpCache\ResponseTagger\Delegator\DispatcherTagger`                                                                                                 | With `kernel.debug` enabled, [`DispatcherTagger`](../../infrastructure_and_maintenance/cache/http_cache/content_aware_cache/index.md#dispatchertagger) will throw an exception when you pass an unsupported value instead of silently ignoring it.                                                                                           |
| v5.0.7           | [`ResponseTagger::supports`](../../../../../ibexa/http-cache/src/contracts/ResponseTagger/ResponseTagger.php) | Method added to the interface. All implementations must specify [the value they support for tagging](../../infrastructure_and_maintenance/cache/http_cache/content_aware_cache/index.md#delegator-and-value-taggers).                                                                                                                        |
| v1.12            | `X-Location-Id` response header                                                                                                                              | No longer translated into cache tags, and no longer removed from the response. `XLocationIdResponseSubscriber` is removed. Tag responses in custom controllers with [`ResponseTagger` or `ContentTagInterface`](../../infrastructure_and_maintenance/cache/http_cache/content_aware_cache/index.md#response-tagging-in-controllers) instead. |

### ibexa/collaboration

| Deprecated since | Entity                                                            | Change                                                            |
| ---------------- | ----------------------------------------------------------------- | ----------------------------------------------------------------- |
| v5.0.12          | `\Ibexa\Contracts\Collaboration\RealTimeEditing\HandlerInterface` | Removed, because real-time collaborative editing is discontinued. |

### ibexa/core

| Deprecated since | Entity                                                                                                                                                                                           | Change                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      |
| ---------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| N/A              | [`ValidationError::getTranslatableMessage`](../../../../../ibexa/core/src/contracts/FieldType/ValidationError.php) | Return type narrowed from [`Ibexa\Contracts\Core\Repository\Values\Translation`](../../../../../ibexa/core/src/contracts/Repository/Values/Translation.php) to [`Ibexa\Contracts\Core\Repository\Values\Translation\Message`](../../../../../ibexa/core/src/contracts/Repository/Values/Translation/Message.php)                                                                                                                                                                                                      |
| eZ Platform v2.5 | [`\Ibexa\Contracts\Core\FieldType\FieldType`](../../../../../ibexa/core/src/contracts/FieldType/FieldType.php)                                   | Implements [`Ibexa\Contracts\Core\FieldType\Comparable`](../../../../../ibexa/core/src/contracts/FieldType/Comparable.php). Custom field types extending this class directly must implement `valuesEqual(Value $value1, Value $value2): bool`. `ContentService` no longer falls back to comparing `toHash()` results for field types that don't implement it. Field types extending `\Ibexa\Core\FieldType\FieldType` or `\Ibexa\Contracts\Core\FieldType\Generic\Type` already inherit an implementation. |

### ibexa/messenger

| Deprecated since | Entity                                                                                                                                                                         | Change                                                                                                                                                                                                                                                                                                                                                              |
| ---------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| v5.0.9           | [`\Ibexa\Contracts\Messenger\Stamp\SudoStamp`](../../infrastructure_and_maintenance/background_tasks/index.md#sudostamp)                                         | No longer attached automatically to every dispatched message. For messages that should be processed without taking permissions into account, always attach the SudoStamp manually.                                                                                                                                                                                  |
| v5.0.9           | `\Ibexa\Bundle\Messenger\Stamp\DeduplicateStamp`                                                                                                                               | Moved to `\Ibexa\Contracts\Messenger\Stamp\DeduplicateStamp`. Covered by [Ibexa Rector](../../resources/rector/index.md) refactoring rules.                                                                                                                                                                                                   |
| v5.0.10          | [`\Ibexa\Contracts\Messenger\Stamp\DeduplicateStamp`](https://doc.ibexa.co/en/5.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-Messenger-Stamp-DeduplicateStamp.html) | Replaced in v6.0 with [`\Symfony\Component\Messenger\Stamp\DeduplicateStamp`](https://symfony.com/doc/8.1/messenger.html#message-deduplication). A Rector rule will be available for the Cohesivo 6.0 upgrade. Until then, keep using the deprecated `\Ibexa\Contracts\Messenger\Stamp\DeduplicateStamp`, as Ibexa DXP 5.0 doesn't handle the native Symfony stamp. |

### ibexa/product-catalog

| Deprecated since | Entity                                                                                          | Change                                              |
| ---------------- | ----------------------------------------------------------------------------------------------- | --------------------------------------------------- |
| v4.6             | `\Ibexa\Contracts\ProductCatalog\Values\Availability\AvailabilityInterface::isAvailable()`      | Removed. Use `getComputedAvailability()` instead.   |
| v5.0             | `\Ibexa\Bundle\ProductCatalog\UI\ProductSelector\BaseProduct::getBasePrice()`, `setBasePrice()` | Removed. Use `getPrice()` and `setPrice()` instead. |

### ibexa/share

| Deprecated since | Entity                                                           | Change                                                                                                                                                                                                               |
| ---------------- | ---------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| v5.0.12          | `\Ibexa\Contracts\Share\Collaboration\ContentSessionScope::EDIT` | Removed. Content can only be shared for preview, so use `ContentSessionScope::VIEW`. Existing participants and `share_scope` policy limitations with the `edit` scope are changed to `view` by a database migration. |

### ibexa/shipping

| Deprecated since | Entity                                                                                             | Change                                                                                                      |
| ---------------- | -------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------- |
| v4.6             | `\Ibexa\Bundle\Shipping\Form\Data\DateRangeData`, `\Ibexa\Bundle\Shipping\Form\Type\DateRangeType` | Removed. Use `\Ibexa\AdminUi\Form\Data\DateRangeData` and `\Ibexa\AdminUi\Form\Type\DateRangeType` instead. |

### ibexa/solr

| Deprecated since | Entity                                                                       | Change                                                                                                |
| ---------------- | ---------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------- |
| v3.2             | `ibexa.solr.result_extractor`, `ibexa.solr.result_extractor.native` services | Removed. Use `ibexa.solr.result_extractor.content` or `ibexa.solr.result_extractor.location` instead. |

### ibexa/storefront

| Deprecated since | Entity                     | Change                                                                                          |
| ---------------- | -------------------------- | ----------------------------------------------------------------------------------------------- |
| N/A              | `ibexa/storefront` package | Requires `ibexa/discounts`. Installing the storefront without discounts is no longer supported. |

### ibexa/taxonomy

| Deprecated since | Entity                                                                                                                                                                                                       | Change                                                                                                                                                                         |
| ---------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| v4.5             | [`\Ibexa\Contracts\Taxonomy\Search\Query\Criterion\TaxonomyEntryId`](../../../../../ibexa/taxonomy/src/contracts/Search/Query/Criterion/TaxonomyEntryId.php) | The `$taxonomyIdentifier` constructor argument is required. See [TaxonomyEntryId Criterion](../../search/criteria_reference/taxonomy_entry_id/index.md). |

### ibexa/translations-management

| Deprecated since | Entity                                                                                                                                                                                                   | Change                                                                                                                                                                                                       |
| ---------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| v5.0.11          | `\Ibexa\Contracts\TranslationsManagement\AutoTranslate\DependencyInjection\AutoTranslateServiceTags::PROVIDER_LANGUAGE_NORMALIZER`, `PROVIDER_AI_TRANSLATION_STRATEGY`, `REVIEW_STATUS_CONTEXT_RESOLVER` | Removed. Implementations are tagged automatically. Use the `SERVICE_TAG` constant of `LanguageNormalizerInterface`, `AiTranslationStrategyInterface` or `ContextResolverInterface` if you need the tag name. |

### ibexa/user

| Deprecated since | Entity                                        | Change                                                                                                                                                                                                                                                                                                               |
| ---------------- | --------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| N/A              | `\Ibexa\User\UserSetting\Group\LocationGroup` | Renamed to `\Ibexa\User\UserSetting\Group\LocaleGroup`. The [user setting](../../administration/back_office/add_user_setting/index.md) group identifier `location` is renamed to `locale`. Custom settings registered under the `location` identifier must be updated to use `locale` instead. |
| v4.6             | `ibexa_user_get_current()` Twig function      | Removed. Use [`ibexa_current_user()`](../../templating/twig_function_reference/user_twig_functions/index.md#ibexa_current_user) instead.                                                                                                                                                               |
| N/A              | `\Ibexa\User\Form\Data\UserPasswordResetData` | The content type constructor argument, `getContentType()` and `setContentType()` are removed. Pass the content type to `\Ibexa\User\Form\Factory\FormFactory::resetUserPassword()`, which now requires it, or as the `content_type` option of `UserPasswordResetType`.                                               |

## Configuration keys

| Old name                                           | New name / Comment                                                                                                                                                    |
| -------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `ibexa_system_info.system_info.powered_by.release` | Removed. See [X-Powered-By header](../../infrastructure_and_maintenance/devops/index.md#x-powered-by-header) for how the header works in Cohesivo v6.0. |

## Console commands

| Command                       | Comment                                                                                                                                                                                                                                                                                                               |
| ----------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `ibexa:migrate:flex-workflow` | Removed. The command migrated Flex Workflow data from eZ Platform v2.5 to the Quick Review workflow. If you still have Flex Workflow data, migrate it as described in [Update workflow](../../update_and_migration/from_2.5/update_code/6_update_workflow/index.md) before you upgrade to v6.0. |

## Back office label renames

### Bookmarks

Bookmarks are renamed to favourites in the UI. In PHP and REST API they remain unchanged.
