# Cohesivo v6.0 LTS

Cohesivo v6.0 incorporates features brought by LTS Updates from previous versions, brings upgrades to the tech stack and improvements to developer experience.

## Commerce SDK v6.0.0 (New feature, First release)

Release date: 2026-12-16

### Commerce SDK

The e-commerce capabilities are now the [Commerce SDK](../../ibexa_products/commerce_sdk/index.md), a package that you install on top of Cohesivo. Cohesivo covers content management, customer experience, and the product catalog, while the Commerce SDK adds everything that you need to sell online:

- [Cart](../../commerce/cart/cart/index.md), including Quick order
- [Checkout](../../commerce/checkout/checkout/index.md), including Reorder
- [Payment](../../commerce/payment/payment/index.md), with the Payum integration
- [Shipping](../../commerce/shipping_management/shipping_management/index.md)
- [Order management](../../commerce/order_management/order_management/index.md)
- [Discounts](../../discounts/discounts/index.md), including discount codes
- [Storefront](../../commerce/storefront/storefront/index.md)
- [Shopping list](../../commerce/shopping_list/shopping_list/index.md)

To send [transactional emails](../../commerce/transactional_emails/transactional_emails/index.md), extend the Commerce SDK with the Actito connector.

If your Ibexa DXP 5.0 project used the Commerce edition, and you're migrating to Cohesivo with Commerce SDK to keep its e-commerce features, make sure you follow the [update guide](../../update_and_migration/from_5.0/update_to_6.0/index.md).

Otherwise, you can start with Cohesivo and [add the Commerce SDK](../../commerce/install_commerce_sdk/index.md) whenever your project needs it.

For more information, see [Cohesivo products](../../ibexa_products/cohesivo_products/index.md).

## Cohesivo v6.0.0 (New feature, First release)

Release date: 2026-12-16

### Notable changes

This repackaged version incorporates into the product numerous features brought by LTS Updates from previous versions, brings upgrades to the tech stack and improvements to developer experience.

#### New packaging

Cohesivo replaces the Ibexa DXP editions with a single product. It includes all the features of the former Headless and Experience editions, and capabilities that used to be installed separately as LTS Updates, for example, Translations management, the Help center, and MCP servers. There's no separate open-source edition anymore.

Commerce capabilities, such as cart, checkout, order management, payments, shipping, discounts, storefront, and shopping list, are available in the [Commerce SDK](../../ibexa_products/commerce_sdk/index.md), which you [install on top of Cohesivo](../../commerce/install_commerce_sdk/index.md). The product catalog, corporate accounts, and Customer Portal remain part of Cohesivo.

You can extend Cohesivo further with add-ons, for example, connectors to Raptor, Actito, Qualifio, or Quable.

For more information, see [Cohesivo products](../../ibexa_products/cohesivo_products/index.md).

#### Back office harmonization

Cohesivo v6.0 brings a refreshed back office, with clearer navigation and easier access to key tools.

##### Product access and navigation

You can use the app switcher on the login page or the dashboard to open the pages of other Ibexa products.

You can expand or collapse the main menu. It opens expanded by default and keeps your choice as you move between sections.

Navigation is organized around Content, Sites, and Products, with related configuration options grouped under each section.

##### Favourites

You can add items to **Favourites** or remove them with the star icon.

##### Engagement

The **Engagement** section shows whether the Qualifio integration is active and gives access to campaign management. You can add campaigns to pages with the [Campaign block](../../qualifio/create_campaign/index.md#use-campaign-block-in-page-builder) or embed them in RichText fields with the [Campaign custom tag](../../qualifio/create_campaign/index.md#embed-campaign-in-the-rich-text-field).

#### Translations hub

Translations hub is a new area of the back office, where editors and localization managers work with translations across the whole repository instead of one content item at a time. It extends Cohesivo's existing translation capabilities with translation analytics and bulk translations.

##### Translation analytics

The **Analytics** screen helps understand your current situation with regard to content translation by showing translation coverage per language, outdated translations, translations that wait for review, the status of bulk translation jobs, and statistics for each translation provider and model.

For more information, see [Translation analytics](../../translations_management/translations_management_guide/index.md#translation-data-and-analytics).

##### Bulk translations

The **Translations** screen of Translations hub lists content items that don't have a published version in a language, translations whose source content was published again after the translation, machine translations that wait for review, and approved translations that aren't published yet.

Here, you can:

- translate up to 500 content items into a target language in one job
- approve or reject many machine translations at once
- follow the status of each job

For more information, see [Bulk translations](../../translations_management/translations_management_guide/index.md#bulk-translation-jobs)

#### Data Intelligence Layer

The Data Intelligence Layer (DIL) systematically collects, aggregates, and exposes editorial and content-centric metrics. Editors and AI agents can use those metrics to identify possible content improvements.

#### Brand context

With brand context, you can describe a brand once and reuse that business perspective in all the websites that represent the brand. A brand context holds the brand's name, logo, and colors, information about its market and communication channels, and guidelines for AI-generated content.

You can assign websites to a brand context, so when editors select one of these websites in the **Context** drop-down list in the top bar, AI actions follow the brand's guidelines, for example, its writing style, persona, and topics to avoid.

When you define a brand context, you can:

- fill in the basic information and attribute values of each brand, and translate them into the languages of the brand's websites
- assign websites to brand contexts, and see which brand each website belongs to in the **Context** drop-down list, the content tree, and the **Sites** list
- track how complete each brand context is, and how many of its AI guidelines are populated

For more information, see [Brand context](../../multisite/brand_context/brand_context_guide/index.md).

#### Audience-based personalization with Raptor CDP

You can manage [audiences](../../personalization/audiences/audiences/index.md) in the back office and use them to deliver tailored page content. When Raptor metadata is available, the **Audiences** view supports filtering by source and tags.

##### Audience targeting and preview

The [Audience targeting block](../../personalization/audiences/audience_targeting_block/index.md) supports multiple audiences per content variant, and optional fallback content. When a visitor matches more than one variant, the block displays the first matching one in the configured order. Editors can also [preview how pages render for individual audiences](../../personalization/audiences/audiences/index.md#audience-preview-in-page-builder) directly in Page Builder.

##### Metadata synchronization

You can [synchronize](../../personalization/raptor_cdp/raptor_cdp_activation/raptor_cdp_synchronization_schedule/index.md) Raptor CDP audience metadata, including descriptions, tags, profile counts, and the author and time of the last modification, to local audience records manually or on a schedule. This makes the metadata available to the **Audiences** view, the Audience targeting block, and page preview without fetching it from Raptor CDP at request time.

#### Headless Page Builder

The Page Builder can edit in WYSIWYG pages that are not hosted by Cohesivo. A JavaScript message protocol allows any frontend page renderer to interact with the Page Builder.

#### Page Builder UX

Page Builder interface has been reworked, for example, to take advantage of brand context, or to ease the navigation into blocks library.

#### MCP tools

Agentic oriented, Cohesivo introduces several built-in MCP tools. Extend with your own MCP resources. Set up your own MCP servers with built-in or custom resources.

#### No limit on the number of languages

Cohesivo doesn't limit the number of [languages](../../multisite/languages/languages/index.md) in the system to 62. In previous versions, the repository used to encode the languages of content items, versions, and URL aliases in a bitmask. Now it stores them in dedicated tables, so you can add as many languages as your markets need.

When you update from Ibexa DXP v5.0, Doctrine migrations move the existing data to the new tables and, if you have more than one language, renumber the language IDs. Follow the [update guide](../../update_and_migration/from_5.0/update_to_6.0/index.md#language-storage) to prepare your database and integrations.

#### Webhooks

This new included Web API allows Cohesivo to push repository events to external applications.

### Developer experience

#### New packages

The following packages have been introduced in Cohesivo v6.0.0:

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

Cohesivo v6.0.0 introduces a REST API v3 only for new features. The path of those REST endpoints is shorter as it doesn't have a version number in it.

Cohesivo v6.0.0 adds REST API coverage for the following features:

- [Data Intelligence Layer](../../content_management/data_intelligence_layer/dil_guide/index.md#apis)
- [Page Builder](https://doc.ibexa.co/en/6.0/api/rest_api/rest_api_reference/rest_api_reference.html#/page-builder)
- [Translations management](../../translations_management/translations_management_api/index.md#rest-api)
- [Webhooks](../../api/webhooks/webhooks_api/index.md#rest-api)

#### PHP API

The PHP API has been expanded with the following classes and interfaces:

Translations management

- [`Ibexa\Contracts\TranslationsManagement\BulkTranslations\ContentDiscoveryServiceInterface`](../../../../../ibexa/translations-management/src/contracts/BulkTranslations/ContentDiscoveryServiceInterface.php)
- [`Ibexa\Contracts\TranslationsManagement\BulkTranslations\JobServiceInterface`](../../../../../ibexa/translations-management/src/contracts/BulkTranslations/JobServiceInterface.php)
- [`Ibexa\Contracts\TranslationsManagement\ReviewQueue\ReviewItemServiceInterface`](../../../../../ibexa/translations-management/src/contracts/ReviewQueue/ReviewItemServiceInterface.php)
- [`Ibexa\Contracts\TranslationsManagement\Analytics\TranslationCoverageProviderInterface`](../../../../../ibexa/translations-management/src/contracts/Analytics/TranslationCoverageProviderInterface.php)
- [`Ibexa\Contracts\TranslationsManagement\Analytics\TranslationBacklogProviderInterface`](../../../../../ibexa/translations-management/src/contracts/Analytics/TranslationBacklogProviderInterface.php)
- [`Ibexa\Contracts\TranslationsManagement\Analytics\TranslationStaleOwnersProviderInterface`](../../../../../ibexa/translations-management/src/contracts/Analytics/TranslationStaleOwnersProviderInterface.php)

Brand context

- [`Ibexa\Contracts\SiteContext\BrandContextServiceInterface`](../../../../../ibexa/site-context/src/contracts/BrandContextServiceInterface.php)
- [`Ibexa\Contracts\SiteContext\BrandContextAssignmentServiceInterface`](../../../../../ibexa/site-context/src/contracts/BrandContextAssignmentServiceInterface.php)
- [`Ibexa\Contracts\SiteContext\AttributeGroupServiceInterface`](../../../../../ibexa/site-context/src/contracts/AttributeGroupServiceInterface.php)
- [`Ibexa\Contracts\SiteContext\AttributeDefinitionServiceInterface`](../../../../../ibexa/site-context/src/contracts/AttributeDefinitionServiceInterface.php)
- [`Ibexa\Contracts\SiteContext\BrandContextAiContextResolverInterface`](../../../../../ibexa/site-context/src/contracts/BrandContextAiContextResolverInterface.php)

Webhooks

- [`Ibexa\Contracts\Webhooks\Service\WebhookServiceInterface`](../../../../../ibexa/webhooks/src/contracts/Service/WebhookServiceInterface.php)
- [`Ibexa\Contracts\Webhooks\Service\SecretEncrypterInterface`](../../../../../ibexa/webhooks/src/contracts/Service/SecretEncrypterInterface.php)
- [`Ibexa\Contracts\Webhooks\Event\WebhookEventTypeRegistryInterface`](../../../../../ibexa/webhooks/src/contracts/Event/WebhookEventTypeRegistryInterface.php)

Data Intelligence Layer

- [`Ibexa\Contracts\DataIntelligenceLayer\Reporting\ReportServiceInterface`](../../../../../ibexa/data-intelligence-layer/src/contracts/Reporting/ReportServiceInterface.php)
- [`Ibexa\Contracts\DataIntelligenceLayer\MetricEngineInterface`](../../../../../ibexa/data-intelligence-layer/src/contracts/MetricEngineInterface.php)
- [`Ibexa\Contracts\DataIntelligenceLayer\MetricReaderInterface`](../../../../../ibexa/data-intelligence-layer/src/contracts/MetricReaderInterface.php)
- [`Ibexa\Contracts\DataIntelligenceLayer\Metric\MetricInterface`](../../../../../ibexa/data-intelligence-layer/src/contracts/Metric/MetricInterface.php)
- [`Ibexa\Contracts\DataIntelligenceLayer\Reporting\ReportInterface`](../../../../../ibexa/data-intelligence-layer/src/contracts/Reporting/ReportInterface.php)
- [`Ibexa\Contracts\DataIntelligenceLayer\Cleanup\MetricCleanupAdapterInterface`](../../../../../ibexa/data-intelligence-layer/src/contracts/Cleanup/MetricCleanupAdapterInterface.php)

Audiences

- [`Ibexa\Contracts\Segmentation\Metadata\SegmentMetadataServiceInterface`](../../../../../ibexa/segmentation/src/contracts/Metadata/SegmentMetadataServiceInterface.php)
- [`Ibexa\Contracts\Segmentation\Metadata\FilterableMetadataProviderInterface`](../../../../../ibexa/segmentation/src/contracts/Metadata/FilterableMetadataProviderInterface.php)
- [`Ibexa\Contracts\Segmentation\Link\SegmentLinkProviderInterface`](../../../../../ibexa/segmentation/src/contracts/Link/SegmentLinkProviderInterface.php)
- [`Ibexa\Contracts\Cdp\AudienceMetadata\AudienceMetadataClientInterface`](../../../../../ibexa/cdp/src/contracts/AudienceMetadata/AudienceMetadataClientInterface.php)

Page Builder block usage

- [`Ibexa\Contracts\FieldTypePage\Reporting\BlockUsage\BlockUsage`](../../../../../ibexa/fieldtype-page/src/contracts/Reporting/BlockUsage/BlockUsage.php)
- [`Ibexa\Contracts\FieldTypePage\Reporting\BlockUsage\BlockUsageContent`](../../../../../ibexa/fieldtype-page/src/contracts/Reporting/BlockUsage/BlockUsageContent.php)
- [`Ibexa\Contracts\FieldTypePage\Reporting\BlockUsage\UnusedBlockType`](../../../../../ibexa/fieldtype-page/src/contracts/Reporting/BlockUsage/UnusedBlockType.php)
- [`Ibexa\Contracts\FieldTypePage\Reporting\BlockUsage\DefinitionState`](../../../../../ibexa/fieldtype-page/src/contracts/Reporting/BlockUsage/DefinitionState.php)
- [`Ibexa\Contracts\FieldTypePage\Reporting\BlockUsage\PublicationState`](../../../../../ibexa/fieldtype-page/src/contracts/Reporting/BlockUsage/PublicationState.php)

Quable connector

- [`Ibexa\Contracts\ConnectorQuable\Config\ConnectionConfigProviderInterface`](../../../../../ibexa/connector-quable/src/contracts/Config/ConnectionConfigProviderInterface.php)
- [`Ibexa\Contracts\ConnectorQuable\Channel\ChannelLoaderInterface`](../../../../../ibexa/connector-quable/src/contracts/Channel/ChannelLoaderInterface.php)
- [`Ibexa\Contracts\ConnectorQuable\Connection\ConnectionCheckerInterface`](../../../../../ibexa/connector-quable/src/contracts/Connection/ConnectionCheckerInterface.php)
- [`Ibexa\Contracts\ConnectorQuable\Language\LanguageMapValidatorInterface`](../../../../../ibexa/connector-quable/src/contracts/Language/LanguageMapValidatorInterface.php)
- [`Ibexa\Contracts\ConnectorQuable\Synchronizer\ClassificationSynchronizationSchedulerInterface`](../../../../../ibexa/connector-quable/src/contracts/Synchronizer/ClassificationSynchronizationSchedulerInterface.php)

API Platform

- [`Ibexa\Contracts\ApiPlatform\Error\ExceptionMapperInterface`](../../../../../ibexa/api-platform/src/contracts/Error/ExceptionMapperInterface.php)
- [`Ibexa\Contracts\ApiPlatform\State\Pagination\PaginatorFactoryInterface`](../../../../../ibexa/api-platform/src/contracts/State/Pagination/PaginatorFactoryInterface.php)
- [`Ibexa\Contracts\ApiPlatform\Version\ApiVersion`](../../../../../ibexa/api-platform/src/contracts/Version/ApiVersion.php)
- [`Ibexa\Contracts\ApiPlatform\Exception\RateLimitExceededException`](../../../../../ibexa/api-platform/src/contracts/Exception/RateLimitExceededException.php)

Featured

- [`Ibexa\Contracts\Featured\Product\ProductProviderInterface`](../../../../../ibexa/featured/src/contracts/Product/ProductProviderInterface.php)
- [`Ibexa\Contracts\Featured\Product\ProductConnectorInterface`](../../../../../ibexa/featured/src/contracts/Product/ProductConnectorInterface.php)

#### Search Criteria

- Segment search has been added, [see the Segment Search Criteria reference](../../search/segmentation_search_reference/segment_criteria/index.md).
- Translation Management searches have been added, see the related references:
  - [Translation Analytics Search Criteria reference](../../search/translation_search_reference/translation_analytics_criteria/index.md)
  - [Translation Review Queue Search Criteria reference](../../search/translation_search_reference/review_queue_criteria/index.md)
  - [Bulk Translation Job Search Criteria reference](../../search/translation_search_reference/bulk_translation_job_criteria/index.md)
  - [Missing Translation Search Criteria reference](../../search/translation_search_reference/missing_translation_criteria/index.md)

#### Events

The following events have been added in the v6.0 release:

Translation management

- [`Ibexa\Contracts\TranslationsManagement\AutoTranslate\Event\TranslationAttemptSucceededEvent`](../../../../../ibexa/translations-management/src/contracts/AutoTranslate/Event/TranslationAttemptSucceededEvent.php)
- [`Ibexa\Contracts\TranslationsManagement\AutoTranslate\Event\TranslationAttemptFailedEvent`](../../../../../ibexa/translations-management/src/contracts/AutoTranslate/Event/TranslationAttemptFailedEvent.php)
- [`Ibexa\Contracts\TranslationsManagement\AutoTranslate\Event\TranslationDraftCreationFailedEvent`](../../../../../ibexa/translations-management/src/contracts/AutoTranslate/Event/TranslationDraftCreationFailedEvent.php)
- [`Ibexa\Contracts\TranslationsManagement\AutoTranslate\Event\AutoTranslationReviewStatusUpdatedEvent`](../../../../../ibexa/translations-management/src/contracts/AutoTranslate/Event/AutoTranslationReviewStatusUpdatedEvent.php)
- [`Ibexa\Contracts\TranslationsManagement\BulkTranslations\Event\BulkTranslationJobStartedEvent`](../../../../../ibexa/translations-management/src/contracts/BulkTranslations/Event/BulkTranslationJobStartedEvent.php)
- [`Ibexa\Contracts\TranslationsManagement\BulkTranslations\Event\BulkTranslationJobFinishedEvent`](../../../../../ibexa/translations-management/src/contracts/BulkTranslations/Event/BulkTranslationJobFinishedEvent.php)
- [`Ibexa\Contracts\TranslationsManagement\BulkTranslations\Event\BulkTranslationJobRemovedEvent`](../../../../../ibexa/translations-management/src/contracts/BulkTranslations/Event/BulkTranslationJobRemovedEvent.php)

Brand context

- [`Ibexa\Contracts\SiteContext\Event\BrandContextAttributeRenderEvent`](../../../../../ibexa/site-context/src/contracts/Event/BrandContextAttributeRenderEvent.php)

Miscellaneous

- [`Ibexa\Contracts\ConnectorAi\Events\ResolveGuidelinesEvent`](../../../../../ibexa/connector-ai/src/contracts/Events/ResolveGuidelinesEvent.php)
- [`Ibexa\Contracts\ProductCatalog\Events\EngineFailureEvent`](../../../../../ibexa/product-catalog/src/contracts/Events/EngineFailureEvent.php)

#### Twig functions

The following Twig functions have been added in the v6.0 release:

- [`ibexa_format_brand_context_attribute`](../../templating/twig_function_reference/site_context_twig_functions/index.md#ibexa_format_brand_context_attribute)

### Deprecations

Refer to [Cohesivo v6.0 renames, deprecations and removals](../cohesivo_v6.0_deprecations/index.md) for a full list of changes and how they influence your project.

### Full changelog
