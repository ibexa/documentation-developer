---
description: Cohesivo v6.0 incorporates features brought by LTS Updates from previous versions, brings upgrades to the tech stack and improvements to developer experience.
title: Cohesivo v6.0 LTS
month_change: true 
---

<!-- vale Ibexa.VariablesVersion = NO -->

[[= release_notes_filters('Cohesivo v6.0 LTS', ['Cohesivo', 'Commerce SDK', 'LTS Update', 'New feature', 'First release']) =]]

<div class="release-notes" markdown="1">

[[% set version = 'v6.0.0' %]]
[[% set date = '2026-12-TODO' %]]

[[= release_note_entry_begin(
    'Commerce SDK ' + version,
    date,
    ['Commerce SDK', 'New feature', 'First release']
) =]]

<!-- markdownlint-disable-next-line heading-increment -->
### [[= product_name_commerce_sdk =]]

The e-commerce capabilities are now the [[[= product_name_commerce_sdk =]]](https://doc.ibexa.co/en/6.0/ibexa_products/commerce_sdk/), a package that you install on top of [[= product_name =]].
[[= product_name =]] covers content management, customer experience, and the product catalog, while the [[= product_name_commerce_sdk =]] adds everything that you need to sell online:

- [Cart](https://doc.ibexa.co/en/6.0/commerce/cart/cart/), including Quick order
- [Checkout](https://doc.ibexa.co/en/6.0/commerce/checkout/checkout/), including Reorder
- [Payment](https://doc.ibexa.co/en/6.0/commerce/payment/payment/), with the Payum integration
- [Shipping](https://doc.ibexa.co/en/6.0/commerce/shipping_management/shipping_management/)
- [Order management](https://doc.ibexa.co/en/6.0/commerce/order_management/order_management/)
- [Discounts](https://doc.ibexa.co/en/6.0/discounts/discounts/), including discount codes
- [Storefront](https://doc.ibexa.co/en/6.0/commerce/storefront/storefront/)
- [Shopping list](https://doc.ibexa.co/en/6.0/commerce/shopping_list/shopping_list/)

To send [transactional emails](https://doc.ibexa.co/en/6.0/commerce/transactional_emails/transactional_emails/), extend the [[= product_name_commerce_sdk =]] with the Actito connector.

If your Ibexa DXP 5.0 project used the Commerce edition, and you're migrating to [[= product_name =]] with [[= product_name_commerce_sdk =]] to keep its e-commerce features, make sure you follow the [update guide](https://doc.ibexa.co/en/6.0/update_and_migration/from_5.0/update_to_6.0/).

Otherwise, you can start with [[= product_name =]] and [add the Commerce SDK](https://doc.ibexa.co/en/6.0/commerce/install_commerce_sdk/) whenever your project needs it.

For more information, see [Cohesivo products](https://doc.ibexa.co/en/6.0/ibexa_products/cohesivo_products/).

[[= release_note_entry_end() =]]

[[= release_note_entry_begin(
    product_name + ' ' + version,
    date,
    ['Cohesivo', 'New feature', 'First release']
) =]]

<!-- markdownlint-disable-next-line heading-increment -->
### Notable changes

This repackaged version incorporates into the product numerous features brought by LTS Updates from previous versions, brings upgrades to the tech stack and improvements to developer experience.

#### New packaging

[[= product_name =]] replaces the Ibexa DXP editions with a single product.
It includes all the features of the former Headless and Experience editions, and capabilities that used to be installed separately as LTS Updates, for example, Translations management, the Help center, and MCP servers.
There's no separate open-source edition anymore.

Commerce capabilities, such as cart, checkout, order management, payments, shipping, discounts, storefront, and shopping list, are available in the [Commerce SDK](https://doc.ibexa.co/en/6.0/ibexa_products/commerce_sdk/), which you [install on top of Cohesivo](https://doc.ibexa.co/en/6.0/commerce/install_commerce_sdk/).
The product catalog, corporate accounts, and Customer Portal remain part of Cohesivo.

You can extend Cohesivo further with add-ons, for example, connectors to Raptor, Actito, Qualifio, or Quable.

For more information, see [Cohesivo products](https://doc.ibexa.co/en/6.0/ibexa_products/cohesivo_products/).

#### Back office harmonization

[[= product_name =]] v6.0 brings a refreshed back office, with clearer navigation and easier access to key tools.

##### Product access and navigation

You can use the app switcher on the login page or the dashboard to open the pages of other Ibexa products.

You can expand or collapse the main menu.
It opens expanded by default and keeps your choice as you move between sections.

Navigation is organized around Content, Sites, and Products, with related configuration options grouped under each section.

##### Favourites

You can add items to **Favourites** or remove them with the star icon.

##### Engagement

The **Engagement** section shows whether the [[= product_name_engage =]] integration is active and gives access to campaign management.
You can add campaigns to pages with the [Campaign block](https://doc.ibexa.co/en/6.0/qualifio/create_campaign/#use-campaign-block-in-page-builder) or embed them in RichText fields with the [Campaign custom tag](https://doc.ibexa.co/en/6.0/qualifio/create_campaign/#embed-campaign-in-the-rich-text-field).

#### Translations hub

Translations hub is a new area of the back office, where editors and localization managers work with translations across the whole repository instead of one content item at a time.
It extends [[= product_name =]]'s existing translation capabilities with translation analytics and bulk translations.

##### Translation analytics

The **Analytics** screen helps understand your current situation with regard to content translation by showing translation coverage per language, outdated translations, translations that wait for review, the status of bulk translation jobs, and statistics for each translation provider and model.

For more information, see [Translation analytics](https://doc.ibexa.co/en/5.0/multisite/translations_management/translations_management_guide/#translation-data-and-analytics).

##### Bulk translations

The **Translations** screen of Translations hub lists content items that don't have a published version in a language, translations whose source content was published again after the translation, machine translations that wait for review, and approved translations that aren't published yet.

Here, you can:

- translate up to 500 content items into a target language in one job
- approve or reject many machine translations at once
- follow the status of each job

For more information, see [Bulk translations](https://doc.ibexa.co/en/5.0/multisite/translations_management/translations_management_guide/#bulk-translation-jobs)

#### Data Intelligence Layer

The Data Intelligence Layer (DIL) systematically collects, aggregates, and exposes editorial and content-centric metrics.
Editors and AI agents can use those metrics to identify possible content improvements.

#### Brand context

With brand context, you can describe a brand once and reuse that business perspective in all the websites that represent the brand.
A brand context holds the brand's name, logo, and colors, information about its market and communication channels, and guidelines for AI-generated content.

You can assign websites to a brand context, so when editors select one of these websites in the **Context** drop-down list in the top bar, AI actions follow the brand's guidelines, for example, its writing style, persona, and topics to avoid.

When you define a brand context, you can:

- fill in the basic information and attribute values of each brand, and translate them into the languages of the brand's websites
- assign websites to brand contexts, and see which brand each website belongs to in the **Context** drop-down list, the content tree, and the **Sites** list
- track how complete each brand context is, and how many of its AI guidelines are populated

For more information, see [Brand context](https://doc.ibexa.co/en/6.0/multisite/brand_context/brand_context_guide/).

#### Audience-based personalization with [[= product_name_cdp =]]

You can manage [audiences](https://doc.ibexa.co/en/6.0/personalization/audiences/audiences/) in the back office and use them to deliver tailored page content.
When Raptor metadata is available, the **Audiences** view supports filtering by source and tags.

##### Audience targeting and preview

The [Audience targeting block](https://doc.ibexa.co/en/6.0/personalization/audiences/audience_targeting_block/) supports multiple audiences per content variant, and optional fallback content.
When a visitor matches more than one variant, the block displays the first matching one in the configured order.
Editors can also [preview how pages render for individual audiences](https://doc.ibexa.co/en/6.0/personalization/audiences/audiences/#audience-preview-in-page-builder) directly in Page Builder.

##### Metadata synchronization

You can [synchronize](https://doc.ibexa.co/en/6.0/personalization/raptor_cdp/raptor_cdp_activation/raptor_cdp_synchronization_schedule/) [[= product_name_cdp =]] audience metadata, including descriptions, tags, profile counts, and the author and time of the last modification, to local audience records manually or on a schedule.
This makes the metadata available to the **Audiences** view, the Audience targeting block, and page preview without fetching it from [[= product_name_cdp =]] at request time.

#### Headless Page Builder

The Page Builder can edit in WYSIWYG pages that are not hosted by Cohesivo.
A JavaScript message protocol allows any frontend page renderer to interact with the Page Builder.

#### Page Builder UX

Page Builder interface has been reworked, for example, to take advantage of brand context, or to ease the navigation into blocks library.

#### MCP tools

Agentic oriented, Cohesivo introduces several built-in MCP tools.
Extend with your own MCP resources.
Set up your own MCP servers with built-in or custom resources.

#### No limit on the number of languages

Cohesivo doesn't limit the number of [languages](https://doc.ibexa.co/en/6.0/multisite/languages/languages/) in the system to 62.
In previous versions, the repository used to encode the languages of content items, versions, and URL aliases in a bitmask.
Now it stores them in dedicated tables, so you can add as many languages as your markets need.

When you update from Ibexa DXP v5.0, Doctrine migrations move the existing data to the new tables and, if you have more than one language, renumber the language IDs.
Follow the [update guide](https://doc.ibexa.co/en/6.0/update_and_migration/from_5.0/update_to_6.0/#language-storage) to prepare your database and integrations.

#### Webhooks

This new included Web API allows Cohesivo to push repository events to external applications.

### Developer experience

#### New packages

The following packages have been introduced in [[= product_name =]] v6.0.0:

- `ibexa/admin-ui-extras`
- `ibexa/cohesivo` - replaces the edition metapackages
- `ibexa/cohesivo-skeleton` - the project skeleton
- `ibexa/api-platform`
- `ibexa/data-intelligence-layer`
- `ibexa/featured`
- `ibexa/translations`
- `ibexa/integrated-help`
- `ibexa/mcp`
- `ibexa/translations-management`
- `ibexa/webhooks`

#### REST APIs

Cohesivo v6.0.0 introduces a REST API v3 only for new features.
The path of those REST endpoints is shorter as it doesn't have a version number in it.

Cohesivo v6.0.0 adds REST API coverage for the following features:

- [Data Intelligence Layer](https://doc.ibexa.co/en/6.0/content_management/data_intelligence_layer/dil_guide/#apis)
- [Page Builder](https://doc.ibexa.co/en/6.0/api/rest_api/rest_api_reference/rest_api_reference.html#/page-builder)
- [Translations management](https://doc.ibexa.co/en/6.0/translations_management/translations_management_api/#rest-api)
- [Webhooks](https://doc.ibexa.co/en/6.0/api/webhooks/webhooks_api/#rest-api)

#### PHP API

The PHP API has been expanded with the following classes and interfaces:

??? note "Translations management"

    - [`Ibexa\Contracts\TranslationsManagement\BulkTranslations\ContentDiscoveryServiceInterface`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-ContentDiscoveryServiceInterface.html)
    - [`Ibexa\Contracts\TranslationsManagement\BulkTranslations\JobServiceInterface`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-JobServiceInterface.html)
    - [`Ibexa\Contracts\TranslationsManagement\ReviewQueue\ReviewItemServiceInterface`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-ReviewQueue-ReviewItemServiceInterface.html)
    - [`Ibexa\Contracts\TranslationsManagement\Analytics\TranslationCoverageProviderInterface`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-Analytics-TranslationCoverageProviderInterface.html)
    - [`Ibexa\Contracts\TranslationsManagement\Analytics\TranslationBacklogProviderInterface`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-Analytics-TranslationBacklogProviderInterface.html)
    - [`Ibexa\Contracts\TranslationsManagement\Analytics\TranslationStaleOwnersProviderInterface`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-Analytics-TranslationStaleOwnersProviderInterface.html)

??? note "Brand context"

    - [`Ibexa\Contracts\SiteContext\BrandContextServiceInterface`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-SiteContext-BrandContextServiceInterface.html)
    - [`Ibexa\Contracts\SiteContext\BrandContextAssignmentServiceInterface`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-SiteContext-BrandContextAssignmentServiceInterface.html)
    - [`Ibexa\Contracts\SiteContext\AttributeGroupServiceInterface`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-SiteContext-AttributeGroupServiceInterface.html)
    - [`Ibexa\Contracts\SiteContext\AttributeDefinitionServiceInterface`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-SiteContext-AttributeDefinitionServiceInterface.html)
    - [`Ibexa\Contracts\SiteContext\BrandContextAiContextResolverInterface`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-SiteContext-BrandContextAiContextResolverInterface.html)

??? note "Webhooks"

    - [`Ibexa\Contracts\Webhooks\Service\WebhookServiceInterface`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-Webhooks-Service-WebhookServiceInterface.html)
    - [`Ibexa\Contracts\Webhooks\Service\SecretEncrypterInterface`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-Webhooks-Service-SecretEncrypterInterface.html)
    - [`Ibexa\Contracts\Webhooks\Event\WebhookEventTypeRegistryInterface`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-Webhooks-Event-WebhookEventTypeRegistryInterface.html)

??? note "Data Intelligence Layer"

    - [`Ibexa\Contracts\DataIntelligenceLayer\Reporting\ReportServiceInterface`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-DataIntelligenceLayer-Reporting-ReportServiceInterface.html)
    - [`Ibexa\Contracts\DataIntelligenceLayer\MetricEngineInterface`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-DataIntelligenceLayer-MetricEngineInterface.html)
    - [`Ibexa\Contracts\DataIntelligenceLayer\MetricReaderInterface`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-DataIntelligenceLayer-MetricReaderInterface.html)
    - [`Ibexa\Contracts\DataIntelligenceLayer\Metric\MetricInterface`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-DataIntelligenceLayer-Metric-MetricInterface.html)
    - [`Ibexa\Contracts\DataIntelligenceLayer\Reporting\ReportInterface`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-DataIntelligenceLayer-Reporting-ReportInterface.html)
    - [`Ibexa\Contracts\DataIntelligenceLayer\Cleanup\MetricCleanupAdapterInterface`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-DataIntelligenceLayer-Cleanup-MetricCleanupAdapterInterface.html)

??? note "Audiences"

    - [`Ibexa\Contracts\Segmentation\Metadata\SegmentMetadataServiceInterface`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-Segmentation-Metadata-SegmentMetadataServiceInterface.html)
    - [`Ibexa\Contracts\Segmentation\Metadata\FilterableMetadataProviderInterface`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-Segmentation-Metadata-FilterableMetadataProviderInterface.html)
    - [`Ibexa\Contracts\Segmentation\Link\SegmentLinkProviderInterface`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-Segmentation-Link-SegmentLinkProviderInterface.html)
    - [`Ibexa\Contracts\Cdp\AudienceMetadata\AudienceMetadataClientInterface`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-Cdp-AudienceMetadata-AudienceMetadataClientInterface.html)

??? note "Page Builder block usage"

    - [`Ibexa\Contracts\FieldTypePage\Reporting\BlockUsage\BlockUsage`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-FieldTypePage-Reporting-BlockUsage-BlockUsage.html)
    - [`Ibexa\Contracts\FieldTypePage\Reporting\BlockUsage\BlockUsageContent`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-FieldTypePage-Reporting-BlockUsage-BlockUsageContent.html)
    - [`Ibexa\Contracts\FieldTypePage\Reporting\BlockUsage\UnusedBlockType`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-FieldTypePage-Reporting-BlockUsage-UnusedBlockType.html)
    - [`Ibexa\Contracts\FieldTypePage\Reporting\BlockUsage\DefinitionState`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-FieldTypePage-Reporting-BlockUsage-DefinitionState.html)
    - [`Ibexa\Contracts\FieldTypePage\Reporting\BlockUsage\PublicationState`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-FieldTypePage-Reporting-BlockUsage-PublicationState.html)

??? note "Quable connector"

    - [`Ibexa\Contracts\ConnectorQuable\Config\ConnectionConfigProviderInterface`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-ConnectorQuable-Config-ConnectionConfigProviderInterface.html)
    - [`Ibexa\Contracts\ConnectorQuable\Channel\ChannelLoaderInterface`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-ConnectorQuable-Channel-ChannelLoaderInterface.html)
    - [`Ibexa\Contracts\ConnectorQuable\Connection\ConnectionCheckerInterface`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-ConnectorQuable-Connection-ConnectionCheckerInterface.html)
    - [`Ibexa\Contracts\ConnectorQuable\Language\LanguageMapValidatorInterface`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-ConnectorQuable-Language-LanguageMapValidatorInterface.html)
    - [`Ibexa\Contracts\ConnectorQuable\Synchronizer\ClassificationSynchronizationSchedulerInterface`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-ConnectorQuable-Synchronizer-ClassificationSynchronizationSchedulerInterface.html)

??? note "API Platform"

    - [`Ibexa\Contracts\ApiPlatform\Error\ExceptionMapperInterface`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-ApiPlatform-Error-ExceptionMapperInterface.html)
    - [`Ibexa\Contracts\ApiPlatform\State\Pagination\PaginatorFactoryInterface`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-ApiPlatform-State-Pagination-PaginatorFactoryInterface.html)
    - [`Ibexa\Contracts\ApiPlatform\Version\ApiVersion`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-ApiPlatform-Version-ApiVersion.html)
    - [`Ibexa\Contracts\ApiPlatform\Exception\RateLimitExceededException`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-ApiPlatform-Exception-RateLimitExceededException.html)

??? note "Featured"

    - [`Ibexa\Contracts\Featured\Product\ProductProviderInterface`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-Featured-Product-ProductProviderInterface.html)
    - [`Ibexa\Contracts\Featured\Product\ProductConnectorInterface`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-Featured-Product-ProductConnectorInterface.html)

#### Search Criteria

- Segment search has been added, [see the Segment Search Criteria reference](https://doc.ibexa.co/en/6.0/search/segmentation_search_reference/segment_criteria/).
- Translation Management searches have been added, see the related references:
    - [Translation Analytics Search Criteria reference](https://doc.ibexa.co/en/6.0/search/translation_search_reference/translation_analytics_criteria/)
    - [Translation Review Queue Search Criteria reference](https://doc.ibexa.co/en/6.0/search/translation_search_reference/review_queue_criteria/)
    - [Bulk Translation Job Search Criteria reference](https://doc.ibexa.co/en/6.0/search/translation_search_reference/bulk_translation_job_criteria/)
    - [Missing Translation Search Criteria reference](https://doc.ibexa.co/en/6.0/search/translation_search_reference/missing_translation_criteria/)

#### Events

The following events have been added in the v6.0 release:

??? note "Translation management"

    - [`TranslationAttemptSucceededEvent`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-AutoTranslate-Event-TranslationAttemptSucceededEvent.html)
    - [`TranslationAttemptFailedEvent`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-AutoTranslate-Event-TranslationAttemptFailedEvent.html)
    - [`TranslationDraftCreationFailedEvent`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-AutoTranslate-Event-TranslationDraftCreationFailedEvent.html)
    - [`AutoTranslationReviewStatusUpdatedEvent`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-AutoTranslate-Event-AutoTranslationReviewStatusUpdatedEvent.html)
    - [`BulkTranslationJobStartedEvent`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-Event-BulkTranslationJobStartedEvent.html)
    - [`BulkTranslationJobFinishedEvent`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-Event-BulkTranslationJobFinishedEvent.html)
    - [`BulkTranslationJobRemovedEvent`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-TranslationsManagement-BulkTranslations-Event-BulkTranslationJobRemovedEvent.html)

??? note "Brand context"

    - [`BrandContextAttributeRenderEvent`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-SiteContext-Event-BrandContextAttributeRenderEvent.html)

??? note "Miscellaneous"

    - [`ResolveGuidelinesEvent`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-ConnectorAi-Events-ResolveGuidelinesEvent.html)
    - [`EngineFailureEvent`](https://doc.ibexa.co/en/6.0/api/php_api/php_api_reference/classes/Ibexa-Contracts-ProductCatalog-Events-EngineFailureEvent.html)

#### Twig functions

The following Twig functions have been added in the v6.0 release:

- [`ibexa_format_brand_context_attribute`](https://doc.ibexa.co/en/6.0/templating/twig_function_reference/site_context_twig_functions/#ibexa_format_brand_context_attribute)

#### Other upgrades

This release brings other minor upgrades intended to improve the developer's experience:



### Deprecations

Refer to [Cohesivo v6.0 renames, deprecations and removals](https://doc.ibexa.co/en/6.0/release_notes/cohesivo_v6.0_deprecations/) for a full list of changes and how they influence your project.

### Full changelog

[[% include 'snippets/release_60.md' %]]

[[= release_note_entry_end() =]]
