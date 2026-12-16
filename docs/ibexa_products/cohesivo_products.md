---
description: Learn about Cohesivo, the Commerce SDK, LTS Updates, and add-ons, and the features that each of them brings.
page_type: landing_page
month_change: true
---

# [[= product_name =]] products

[[= product_name =]] is a content management system (CMS) that combines content management, customer experience, and product catalog capabilities in one package.
You can extend it with the [[= product_name_commerce_sdk =]], which you [install separately](install_commerce_sdk.md), to build a complete e-commerce presence, and with optional [LTS Updates](#lts-updates) and [add-ons](#add-ons).

[[= cards([
    "ibexa_products/cohesivo",
    "ibexa_products/commerce_sdk",
], columns=2) =]]

## Cohesivo feature list

[[= product_name =]] includes the following features.

| Area | Features |
|---|---|
| Content management | <ul><li>[Content model](content_model.md)</li><li>[Content translation]([[= user_doc =]]/translations/translate_content/)</li><li>[Translations management](translations_management_guide.md)</li><li>[Editorial workflow]([[= user_doc =]]/content_management/workflow_management/editorial_workflow/)</li><li>[Content scheduling]([[= user_doc =]]/content_management/schedule_publishing/), including the [Scheduler tab]([[= user_doc =]]/content_management/schedule_publishing/#scheduler-tab) and the [Content Scheduler block]([[= user_doc =]]/content_management/schedule_publishing/#content-scheduler-block)</li><li>[Migrations](managing_migrations.md)</li><li>[Recent activity](recent_activity.md)</li></ul> |
| Page and form building | <ul><li>[Page Builder](page_builder_guide.md)</li><li>[Form Builder](form_builder_guide.md)</li><li>[Site Factory](site_factory.md)</li></ul> |
| Editorial experience | <ul><li>[Customizable Dashboard]([[= user_doc =]]/getting_started/dashboard/work_with_dashboard/#customize-dashboard)</li><li>[Focus Mode]([[= user_doc =]]/getting_started/discover_ui/#focus-mode)</li><li>[Image editor]([[= user_doc =]]/image_management/edit_images/)</li><li>[Digital Asset Management]([[= user_doc =]]/dam/ibexa_dam/)</li><li>[Integrated help](integrated_help.md)</li><li>[SEO]([[= user_doc =]]/search_engine_optimization/seo/)</li><li>[Search]([[= user_doc =]]/search/search_for_content/)</li></ul> |
| AI | <ul><li>[AI Actions](ai_actions_guide.md)</li><li>[MCP servers](mcp_guide.md)</li></ul> |
| Product catalog and customers | <ul><li>[Product catalog]([[= user_doc =]]/product_catalog/product_catalog/), including the [date and time](date_and_time.md) and [symbol](symbol_attribute_type.md) attribute types</li><li>[Corporate account management]([[= user_doc =]]/customer_management/manage_customers/)</li><li>[Customer Portal](customer_portal_guide.md)</li><li>[Audiences](../personalization/audiences/audiences.md)</li></ul> |
| Users and integrations | <ul><li>[User management](user_management_guide.md)</li><li>[OAuth client](oauth_client.md)</li><li>[[[= product_name_connect =]]]([[= connect_doc =]]/)</li></ul> |

## [[= product_name_commerce_sdk =]] feature list

The [[= product_name_commerce_sdk =]] adds the following features to [[= product_name =]].

- [Cart](cart.md), including [Quick order](quick_order.md)
- [Checkout](checkout.md), including [Reorder](reorder.md)
- [Order management](order_management.md)
- [Payment](payment.md)
- [Shipping](shipping_management.md)
- [Storefront](storefront.md)
- [Discounts](discounts.md)
- [Shopping list](shopping_list.md)
- [Transactional emails](transactional_emails.md), with the [Actito connector add-on](#add-ons)

## LTS Updates

LTS Updates are opt-in packages that build upon your exiting installation and bring additional features to the [LTS releases](release_process_and_roadmap.md#long-term-support-releases) that they enhance.
The features brought by LTS Updates become standard parts of the next LTS release.

| LTS Update | Package |
|-----------------|-----------------|
| [Anthropic connector](configure_ai_actions.md#install-anthropic-connector) | Exchange data with Anthropic Claude |
| [Google Gemini connector](configure_ai_actions.md#install-google-gemini-connector) | Exchange data with google Gemini |

## Add-ons

Add-ons are separate capabilities that integrate with your platform to provide new functionalities but never become core [[= product_name =]] features.

| Add-on | Description |
|-----------------|-----------------|
| [Raptor connector](raptor_connector_guide.md) | Track customer behaviors and serve recommendations |
| [[[= product_name_cdp =]]](../personalization/raptor_cdp/raptor_cdp_guide.md) | Monitor and compile data about your customers' activity |
| [[[= pim_product_name =]] connector](../product_catalog/quable/quable_guide.md) | Use [[= pim_product_name =]] as the source of product information |
| [[[= product_name_engage =]] connector](../qualifio/qualifio.md) | Build relationships and collect important information about customers |
| [Actito connector](transactional_emails.md) | Send transactional emails through the Actito gateway  |
| [SeenThis! connector]([[= user_doc =]]/content_management/block_reference/#seenthis-block) | Stream videos with SeenThis! technology |
| [Unsplash connector](add_image_asset_from_dam.md) | Use media assets directly from the Unsplash DAM |
| [[[= product_name_cloud =]]](../ibexa_cloud/ibexa_cloud_guide.md) | Host your application in the cloud |
| [OAuth server](oauth_server.md) | Run an OAuth2 server that acts as an Authorization Server and a Resource Server |
| Mercure | Add real-time messaging |
| Async content publishing | Publish content asynchronously |
