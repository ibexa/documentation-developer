---
description: Adapt your project for the Cohesivo v6.0 release.
month_change: true
---

<!-- vale Ibexa.VariablesVersion = NO -->
<!-- vale Ibexa.VariablesGlobal = NO -->

# Cohesivo v6.0 renames, deprecations and removals

## Cohesivo v6.0

!!! note "Cohesivo v6.0 isn't released yet"

    This page is published ahead of the Cohesivo v6.0 release to give you time to prepare your code for the upcoming changes.

    As the work on Cohesivo 6.0 is in progress, this page **isn't exhaustive and will evolve with time**.

As announced during Ibexa Summit 2026, [Ibexa DXP will be renamed to Cohesivo](https://ibexa.ai/en/blog/redefining-the-dxp-from-execution-to-orchestration) to support the new [orchestration platform approach](https://ibexa.ai/en/blog/the-orchestration-era).

To learn more about the new brand, visit the [Cohesivo official site](https://cohesivo.com).

To make the update process between v5 and v6 easier, there are no plans for a large-scale renaming of `Ibexa` to `Cohesivo` in the code, database, or other parts of the product.

This page lists backwards compatibility breaks introduced in Cohesivo v6.0.

## Removed packages

- The `ibexa/app-switcher` package, and its `IbexaAppSwitcherBundle`, is no longer part of the 6.0.
- The `ibexa/automated-translation` package is no longer available as an opt-in. Use [Translations management](https://doc.ibexa.co/en/6.0/translations_management/configure_translations_management/) instead.
- The `ibexa/personalization` package is discontinued and isn't available for 6.0.
  Use the [Raptor connector](https://doc.ibexa.co/en/6.0/personalization/raptor_integration/raptor_connector_guide/) (`ibexa/connector-raptor`) instead.
  Existing Personalization blocks aren't migrated automatically.
  See [Remove Personalization](https://doc.ibexa.co/en/6.0/update_and_migration/from_5.0/update_to_6.0/#remove-personalization) for the upgrade steps.
- The `ibexa/fieldtype-richtext-rte` and `ibexa/ckeditor-premium` packages are removed, because real-time collaborative editing is discontinued. Content can only be shared for preview with [Content sharing](https://doc.ibexa.co/en/6.0/content_management/content_sharing/content_sharing/). Remove the `rte/edit` policy from your roles.

## PHP API changes

### ibexa/admin-ui

| Deprecated since | Entity | Change |
| --- | --- | --- |
| v4.6 | `ez_icon_path()` Twig function | Removed. Use `ibexa_icon_path()` instead. |

### ibexa/automated-translations

| Deprecated since | Entity                                                                   | Change                                                                                                                                                                                                    |
| --- |---------------------------------------------------------------------------|------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|
| v5.0.10 | `\Ibexa\Contracts\AutomatedTranslation`  | The `ibexa/automated-translation` package is replaced by `ibexa/translations-management`. For Translations management API, see [`Ibexa\Contracts\TranslationsManagement`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/namespaces/ibexa-contracts-translationsmanagement.html). |

### ibexa/content-forms

| Deprecated since | Entity | Change |
| --- | --- | --- |
| v4.6 | `\Ibexa\ContentForms\Content\Form\Provider\GroupedContentFormFieldsProvider` | Removed. `\Ibexa\Contracts\ContentForms\Content\Form\Provider\GroupedContentFormFieldsProviderInterface::getGroupedFields()` now returns field identifiers keyed by field group identifier instead of the translated field group name. In custom templates, render the group name with `ibexa_field_group_name(key)`. |

### ibexa/http-cache

| Deprecated since | Entity                                                                   | Change                                                                                                                                                                                                    |
| --- |---------------------------------------------------------------------------|------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|
| N/A | `\Ibexa\HttpCache\ResponseTagger\Delegator\DispatcherTagger`  | With `kernel.debug` enabled, [`DispatcherTagger`](https://doc.ibexa.co/en/6.0/infrastructure_and_maintenance/cache/http_cache/content_aware_cache/#dispatchertagger) will throw an exception when you pass an unsupported value instead of silently ignoring it. |
| v5.0.7 | [`ResponseTagger::supports`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-HttpCache-ResponseTagger-ResponseTagger.html#method_supports) | Method added to the interface. All implementations must specify [the value they support for tagging](https://doc.ibexa.co/en/6.0/infrastructure_and_maintenance/cache/http_cache/content_aware_cache/#delegator-and-value-taggers). |
| v1.12 | `X-Location-Id` response header | No longer translated into cache tags, and no longer removed from the response. `XLocationIdResponseSubscriber` is removed. Tag responses in custom controllers with [`ResponseTagger` or `ContentTagInterface`](https://doc.ibexa.co/en/6.0/infrastructure_and_maintenance/cache/http_cache/content_aware_cache/#response-tagging-in-controllers) instead. |

### ibexa/collaboration

| Deprecated since | Entity | Change |
| --- | --- | --- |
| v5.0.12 | `\Ibexa\Contracts\Collaboration\RealTimeEditing\HandlerInterface` | Removed, because real-time collaborative editing is discontinued. |

### ibexa/core

| Deprecated since | Entity                                                                                                                                                      | Change                                                                                                                                                          |
| --- |-------------------------------------------------------------------------------------------------------------------------------------------------------------------|--------------------------------------------------------------------------------------------------------------------------------------------------------------------|
| N/A | <nobr>[`ValidationError::getTranslatableMessage`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-Core-FieldType-ValidationError.html#method_getTranslatableMessage)</nobr> | Return type narrowed from [`Translation`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-Core-Repository-Values-Translation.html) to [`Message`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-Core-Repository-Values-Translation-Message.html) \| [`Plural`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-Core-Repository-Values-Translation-Plural.html). Custom `ValidationError` implementations must update their return type. |
| N/A | `\Ibexa\Core\Persistence\Legacy\Content\Language\MaskGenerator` | Removed. Content items, versions, URL aliases, content types, and object states no longer store their languages in a language bitmask, which removes the limit of 62 languages. Language IDs are no longer powers of two. To convert between language codes and IDs, use `\Ibexa\Contracts\Core\Persistence\Content\Language\Handler`, for example, `loadByLanguageCode()` or `loadList()`. To get the languages of content items or versions, use `\Ibexa\Core\Persistence\Legacy\Content\Gateway::loadContentTranslations()` and `loadVersionTranslations()`, or the public API, for example, `VersionInfo::getLanguageCodes()`. |
| N/A | `\Ibexa\Core\Persistence\Legacy\SharedGateway\Gateway::getSetNameLanguageMaskSubQuery` | Removed, with no replacement. Content languages are stored in the `ibexa_content_translation` and `ibexa_content_version_translation` tables. |
| N/A | `\Ibexa\Core\Persistence\Legacy\Content\Gateway` | New abstract methods: `loadContentTranslations()` and `loadVersionTranslations()`. Classes that extend the gateway directly must implement them. |
| N/A | `\Ibexa\Core\Persistence\Legacy\Content\UrlAlias\Gateway` | New abstract method: `loadTranslationLanguageIds()`. Classes that extend the gateway directly must implement it. |
| N/A | `\Ibexa\Core\Persistence\Legacy\Content\Type\Gateway` | New abstract method: `loadContentTypeTranslations()`. Classes that extend the gateway directly must implement it. |
| N/A | `\Ibexa\Core\Persistence\Legacy\Content\Mapper::extractContentFromRows`, `\Ibexa\Core\Persistence\Legacy\Content\Mapper::extractVersionInfoListFromRows` | New required third argument: `array $versionLanguageIds`, which maps version IDs to language IDs, as returned by `\Ibexa\Core\Persistence\Legacy\Content\Gateway::loadVersionTranslations()`. In `extractContentFromRows()`, the `$prefix` and `$translations` arguments move to the fourth and fifth positions. |
| N/A | `\Ibexa\Core\Persistence\Legacy\Content\UrlAlias\Gateway::historizeBeforeSwap` | The second argument changed from `int $languageMask` to `array $languageIds`. |
| N/A | `\Ibexa\Core\Persistence\Legacy\Content\UrlAlias\Mapper::__construct`, `\Ibexa\Core\Persistence\Legacy\Content\Type\Mapper::__construct` | Take `\Ibexa\Contracts\Core\Persistence\Content\Language\Handler` instead of `MaskGenerator`. |
| N/A | `\Ibexa\Core\Persistence\Legacy\Content\Type\Mapper::extractTypeFromRow` | Protected method. New optional argument `array $languageCodes = []` and a `Type` return type. Subclasses that override it must update its signature. |
| N/A | `\Ibexa\Core\Search\Legacy\Content\Common\Gateway\CriterionHandler\FieldBase::__construct`, and the constructors of the `Field` and `FieldEmpty` criterion handlers and of `\Ibexa\Core\Search\Legacy\Content\Common\Gateway\SortClauseHandler\Field` | New required last argument: `\Ibexa\Core\Search\Legacy\Content\Common\Gateway\LanguagePriorityConditionBuilder`. The three criterion handlers also take a new `\Ibexa\Core\Persistence\Doctrine\JoinedTablesTracker` argument before it. Custom Search Criterion handlers for the Legacy search engine that extend these classes must pass them to the parent constructor. |
| N/A | Constructors of other Legacy storage and Legacy search services that took `MaskGenerator`, for example, `\Ibexa\Core\Persistence\Legacy\Content\UrlAlias\Handler`, `\Ibexa\Core\Persistence\Legacy\Filter\Gateway\Content\Mapper\DoctrineGatewayDataMapper`, the `DoctrineDatabase` gateways, and the `FullText` and `LanguageCode` criterion handlers | The `MaskGenerator` argument is removed, or replaced with `\Ibexa\Contracts\Core\Persistence\Content\Language\Handler` or `LanguagePriorityConditionBuilder`. If you extend or decorate these services, update your code and service definitions. |
| N/A | `\Ibexa\Core\Search\Legacy\Content\Handler::extractMatchedLanguage` | Protected method. Takes a single language ID, or `null`, instead of a language mask, main language ID, and language settings, and returns `?string`. Subclasses that override it must update its signature. |
| eZ Platform v2.5 | <nobr>[`\Ibexa\Contracts\Core\FieldType\FieldType`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-Core-FieldType-FieldType.html)</nobr> | Implements [`Comparable`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-Core-FieldType-Comparable.html). Custom field types extending this class directly must implement `valuesEqual(Value $value1, Value $value2): bool`. `ContentService` no longer falls back to comparing `toHash()` results for field types that don't implement it. Field types extending `\Ibexa\Core\FieldType\FieldType` or `\Ibexa\Contracts\Core\FieldType\Generic\Type` already inherit an implementation. |

### ibexa/messenger

| Deprecated since | Entity                                                                          | Change                                              |
| --- |------------------------------------------------------------------------------------|-----------------------------------------------------------|
| v5.0.9 | [`\Ibexa\Contracts\Messenger\Stamp\SudoStamp`](https://doc.ibexa.co/en/6.0/infrastructure_and_maintenance/background_tasks/#sudostamp)     | No longer attached automatically to every dispatched message. For messages that should be processed without taking permissions into account, always attach the SudoStamp manually.                                             |
| v5.0.9 | <nobr>`\Ibexa\Bundle\Messenger\Stamp\DeduplicateStamp`</nobr>                                     | Moved to `\Ibexa\Contracts\Messenger\Stamp\DeduplicateStamp`. Covered by [[[= product_name_base =]] Rector](https://doc.ibexa.co/en/6.0/resources/rector/) refactoring rules. |
| v5.0.10 | <nobr>[`\Ibexa\Contracts\Messenger\Stamp\DeduplicateStamp`](https://doc.ibexa.co/en/5.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-Messenger-Stamp-DeduplicateStamp.html)</nobr>                               | Replaced in v6.0 with [`\Symfony\Component\Messenger\Stamp\DeduplicateStamp`]([[= symfony_doc =]]/messenger.html#message-deduplication). A Rector rule will be available for the Cohesivo 6.0 upgrade. Until then, keep using the deprecated `\Ibexa\Contracts\Messenger\Stamp\DeduplicateStamp`, as Ibexa DXP 5.0 doesn't handle the native Symfony stamp. |

### ibexa/product-catalog

| Deprecated since | Entity | Change |
| --- | --- | --- |
| v4.6 | `\Ibexa\Contracts\ProductCatalog\Values\Availability\AvailabilityInterface::isAvailable()` | Removed. Use `getComputedAvailability()` instead. |
| v5.0 | `\Ibexa\Bundle\ProductCatalog\UI\ProductSelector\BaseProduct::getBasePrice()`, `setBasePrice()` | Removed. Use `getPrice()` and `setPrice()` instead. |

### ibexa/share

| Deprecated since | Entity | Change |
| --- | --- | --- |
| v5.0.12 | `\Ibexa\Contracts\Share\Collaboration\ContentSessionScope::EDIT` | Removed. Content can only be shared for preview, so use `ContentSessionScope::VIEW`. Existing participants and `share_scope` policy limitations with the `edit` scope are changed to `view` by a database migration. |

### ibexa/shipping

| Deprecated since | Entity | Change |
| --- | --- | --- |
| v4.6 | `\Ibexa\Bundle\Shipping\Form\Data\DateRangeData`, `\Ibexa\Bundle\Shipping\Form\Type\DateRangeType` | Removed. Use `\Ibexa\AdminUi\Form\Data\DateRangeData` and `\Ibexa\AdminUi\Form\Type\DateRangeType` instead. |

### ibexa/solr

| Deprecated since | Entity | Change |
| --- | --- | --- |
| v3.2 | `ibexa.solr.result_extractor`, `ibexa.solr.result_extractor.native` services | Removed. Use `ibexa.solr.result_extractor.content` or `ibexa.solr.result_extractor.location` instead. |

### ibexa/storefront

| Deprecated since | Entity | Change |
| --- | --- | --- |
| N/A | `ibexa/storefront` package | Requires `ibexa/discounts`. Installing the storefront without discounts is no longer supported. |

### ibexa/taxonomy

| Deprecated since | Entity | Change |
| --- | --- | --- |
| v4.5 | [`\Ibexa\Contracts\Taxonomy\Search\Query\Criterion\TaxonomyEntryId`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-Taxonomy-Search-Query-Criterion-TaxonomyEntryId.html) | The `$taxonomyIdentifier` constructor argument is required. See [TaxonomyEntryId Criterion](https://doc.ibexa.co/en/6.0/search/criteria_reference/taxonomy_entry_id/). |

### ibexa/translations-management

| Deprecated since | Entity | Change |
| --- | --- | --- |
| v5.0.11 | `\Ibexa\Contracts\TranslationsManagement\AutoTranslate\DependencyInjection\AutoTranslateServiceTags::PROVIDER_LANGUAGE_NORMALIZER`, `PROVIDER_AI_TRANSLATION_STRATEGY`, `REVIEW_STATUS_CONTEXT_RESOLVER` | Removed. Implementations are tagged automatically. Use the `SERVICE_TAG` constant of `LanguageNormalizerInterface`, `AiTranslationStrategyInterface` or `ContextResolverInterface` if you need the tag name. |

### ibexa/user

| Deprecated since | Entity                                                    | Change                                                                                                                       |
| --- |----------------------------------------------------------------|-------------------------------------------------------------------------------------------------------------------------------------|
| N/A | `\Ibexa\User\UserSetting\Group\LocationGroup`                   | Renamed to `\Ibexa\User\UserSetting\Group\LocaleGroup`. The [user setting](https://doc.ibexa.co/en/6.0/administration/back_office/add_user_setting/) group identifier `location` is renamed to `locale`. Custom settings registered under the `location` identifier must be updated to use `locale` instead. |
| v4.6 | `ibexa_user_get_current()` Twig function | Removed. Use [`ibexa_current_user()`](https://doc.ibexa.co/en/6.0/templating/twig_function_reference/user_twig_functions/#ibexa_current_user) instead. |
| N/A | `\Ibexa\User\Form\Data\UserPasswordResetData` | The content type constructor argument, `getContentType()` and `setContentType()` are removed. Pass the content type to `\Ibexa\User\Form\Factory\FormFactory::resetUserPassword()`, which now requires it, or as the `content_type` option of `UserPasswordResetType`. |

## Database schema

The language bitmask columns are removed: `language_mask` from the `ibexa_content`, `ibexa_content_version`, `ibexa_content_type`, `ibexa_object_state`, `ibexa_object_state_group`, and `ibexa_search_object_word_link` tables, and `lang_mask` from the `ibexa_url_alias_ml` table.
Their data moves to the new `ibexa_content_translation`, `ibexa_content_version_translation`, and `ibexa_url_alias_ml_translation` tables, and to new columns that store the always-available flag.
Custom SQL queries and custom Search Criterion handlers for the Legacy search engine that use the removed columns stop working.

## Configuration keys

| Old name | New name / Comment |
| --- | --- |
| `ibexa_system_info.system_info.powered_by.release` | Removed. See [X-Powered-By header](https://doc.ibexa.co/en/6.0/infrastructure_and_maintenance/devops/#x-powered-by-header) for how the header works in Cohesivo v6.0. |

## Console commands

| Command | Comment |
| --- | --- |
| `ibexa:migrate:flex-workflow` | Removed. The command migrated Flex Workflow data from eZ Platform v2.5 to the Quick Review workflow. If you still have Flex Workflow data, migrate it as described in [Update workflow](https://doc.ibexa.co/en/6.0/update_and_migration/from_2.5/update_code/6_update_workflow/) before you upgrade to v6.0. |

## Back office label renames

### Bookmarks

Bookmarks are renamed to favourites in the UI.
In PHP and REST API they remain unchanged.
