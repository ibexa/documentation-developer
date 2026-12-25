# Translations management product guide

Translations management helps managers, developers and localization teams with multilingual content delivery.

## What is Translations management

Content managers, editors, translators, and proofreaders who work with multilingual content in Cohesivo often face a common set of challenges:

- context is lost when the source text isn't visible alongside the translation
- translating long and complex content items is time-consuming
- quality assurance is slow and error-prone without a direct comparison view
- switching between tools or tabs to cross-reference languages disrupts focus and slows down publishing
- translating many content items one by one doesn't scale when a website adds a language or a large amount of content changes
- without an overview, it's hard to tell which content is missing translations, which translations are outdated, and how well translation providers perform
- machine translation saves time, but without a clear indication that shows which content a person has checked, teams hesitate to rely on it

The Translations management package addresses these pain points through a side-by-side view, machine translation, and a review step in which editors approve or reject machine translations of content items and products. The motto behind the feature is "speed with control". AI providers do the heavy work, and people always see which content was machine-translated and decide whether it's good enough.

The package supports machine translation services such as Google Translate and DeepL, and AI-powered translation services like OpenAI, Anthropic, and Google Gemini, which it accesses through the [AI Actions framework](../../ai/ai_actions/ai_actions_guide/index.md).

Administrators can manage providers and configure default provider-to-language-pair mappings directly in Cohesivo's back office, while editors can trigger machine translation from the content editing interface.

Translations hub, a dedicated area of the back office, extends this work from single content items to the whole repository. Editors and localization managers can translate many content items in one job, and follow translation coverage, review backlog, and provider quality in analytics.

## Availability

Translations management, including Translations hub, is part of Cohesivo.

Machine translation requires at least one [configured translation provider](../configure_translations_management/index.md#configure-translation-providers). However, editors can still start a bulk translation without a provider. The job then creates empty drafts in the target language, which editors translate themselves in the side-by-side view. Bulk translation jobs run in the background, so a [worker process must be running](../configure_translations_management/index.md#process-bulk-translation-jobs-in-background).

## How it works

Before the translation flow can happen, an administrator sets up the translation providers and assigns language pairs to them.

### Translation of single content items

When an editor opens a content item or product and requests a new machine translation, the system resolves which provider to use. If no language-pair rule matches, it falls back to the user's manual selection. The system then extracts the translatable fields from the source language version of a content item and sends them to the configured provider's API. The system writes the translated strings into a target-language draft of the content item or a target-language version of a product, and opens it in a side-by-side view for the editor to review and refine. The editor can save the result of content item translation as a draft, share it with a reviewer or publish it. Product translations are published when the editor closes the view without rejecting it.

![Translations management flow for content item translation](https://doc.ibexa.co/en/6.0/translations_management/img/translations_management_flow.png "Translations management flow for content item translation")

### Bulk translation jobs

In Translations hub, the **Missing** tab lists content items from the content structure, including pages built with Page Builder, that don't have a published version in a selected target language. An editor selects the items, chooses the source and target language, and starts a bulk translation job. The provider assigned to the language pair is pre-selected, and the editor can choose another one. If no language pair matches, the default provider is pre-selected. If some of the selected items already have a version in the target language, the job creates a new version of that translation. Only one job per target language can be waiting or in progress at a time.

The job runs in the background and processes the items one by one. For each item, the system sends the translatable fields to the provider, if the job uses one, and saves the result as a draft in the target language, with the "For review" status. When the job ends, the editor who started it receives a notification that links to the job details.

Reviewers then approve or reject the drafts, one by one in the side-by-side view, or many at once. Approving a draft marks it as "Translated", which means that it's ready to be published. Rejecting it keeps it in the "For review" state and records that the machine translation needed corrections. For more information, see [Translation review](#translation-review). Drafts of content that the side-by-side view doesn't support, such as Page Builder pages, open for review in the content editor. Failed items can be translated again, and a job can be deleted together with the drafts that it created, or, if it didn't finish, without them. Published translations aren't affected.

![Bulk translation flow](https://doc.ibexa.co/en/6.0/translations_management/img/bulk_translation_flow.png "Bulk translation flow")

For more information, see [Bulk translations](../../../user/translations/bulk_translations/index.md) in user documentation.

### Translation data and analytics

While editors work, Cohesivo collects data about translations: which content items exist in which languages, whether the main language version was published again after it was translated, the review status of machine translations, the state of bulk translation jobs, and the result of every request sent to a translation provider.

The **Analytics** screen of Translations hub turns this data into coverage, backlog, and quality figures. When you select a website in the **Context** drop-down list in the top bar, the screen shows only the content and languages of that website.

For more information, see [Translation analytics](../../../user/translations/translation_analytics/index.md) in user documentation.

## Capabilities

### Translation provider management

Administrators can manage translation providers and configure translation provider/language combination assignments that Cohesivo calls [language pairs](../configure_translations_management/index.md#define-language-pairs). This allows administrators to define which provider handles which language combination. Editors see the configured provider pre-selected when creating a new translation, but can override it if needed.

![Creating a language pair](https://doc.ibexa.co/en/6.0/translations_management/img/translations_management_language_pairs.png "Creating a language pair")

The package provides integrations with several translation providers, including REST API-based services such as Google Translate and DeepL, and AI-powered services through the [AI Actions](../../ai/ai_actions/ai_actions_guide/index.md).

### Side-by-side translation view

Translations management introduces a [side-by-side translation view](../../../user/translations/translate_content/index.md#side-by-side-translation-view) that displays the read-only source language content next to an editable target language form. In this view, editors can provide and review translations in context, without having to leave the content editing interface.

![Side-by-side translation view](https://doc.ibexa.co/en/6.0/translations_management/img/managing_translations_sxs_view.png "Side-by-side translation view")

Editors can:

- access the side-by-side view when creating a new translation, reviewing an existing one, or editing a draft
- compare source and target content field by field while editing
- copy all content from the source column to the target column with a single action
- provide localized versions of media assets and their alternative text
- use the distraction-free mode for focused editing of individual fields, with AI actions available inline
- choose whether the source column appears on the left or right in user settings

> **Note: Excluded content types**
>
> Content types that are editable in [Page builder](../../content_management/pages/page_builder_guide/index.md) or [Form builder](../../content_management/forms/form_builder_guide/index.md) are excluded from side-by-side editing.
>
> Products are editable in the side-by-side view, but [product attributes aren't translatable](../../product_catalog/products/index.md#product-attributes).

### Translation review

When a draft translation of a content item or product is created by going through the automatic translation process in the back office, the system creates a review status record and marks the draft as "For review". The console command bypasses this and drafts created with command-line translation aren't assigned a review status. Editors can [accept or reject the translation](../../../user/translations/translate_content/index.md#review-automatic-translation) directly in the side-by-side view. Accepted drafts are marked as "Translated". The status means that a person reviewed the machine translation, and either corrected it or confirmed it as good enough without changes. It doesn't mean that the translation is published. Organizations that must check translations before publication, for example, for legal reasons, can use the status to see which translations a person has reviewed.

When the editor rejects the translation, the status doesn't change, but the system records that the draft translation required corrections. Rejections are counted in the [provider statistics](#translation-analytics) in Translations hub.

Drafts created by [bulk translation](#bulk-translations) get the same review status. A draft translation in the "Translated" state can't be rejected anymore.

The automatic translation review workflow is separate from the [editorial workflow](../../content_management/workflow/workflow/index.md). Accepting or rejecting draft translations does not trigger editorial workflow transitions or notifications. The "For review" status gives visibility, but doesn't block processing, so a draft translation that has not been approved can still be published.

> **Note: No review for human translations**
>
> Draft translations that were created by a human don't have a review status.

### Translations hub

Translations hub is an area of the back office where editors and localization managers work with translations across the whole repository, instead of one content item at a time. It has two screens: **Translations**, for bulk translation, and **Analytics**. The first one always lists content from the whole content structure, while the second adjusts based on the website selected in the top bar's **Context** list.

Users see and act only on content items that their [permissions](../../../user/translations/translations_hub/index.md#permissions) allow them to edit.

![Translations hub in the main menu](https://doc.ibexa.co/en/6.0/translations_management/img/translations_hub_menu.png "Translations hub in the main menu")

#### Bulk translations

The **Translations** screen organizes bulk translation work in tabs. Editors can:

- find content items that don't have a published version in a selected language, filter them, and search for them on a **Missing** tab
- start a job that translates up to 500 selected content items into one target language
- see translations that became outdated, because the content in its main language was changed and published after the translation, so the language versions no longer match, and update them in the side-by-side view on the **Outdated** tab
- approve or reject machine translations, one by one or many at once on the **For review** tab
- see approved translations that aren't published yet on the **Translated** tab, and delete their drafts there - deleting a draft doesn't delete the content item or its published versions
- follow the status and items of each job, translate failed items again, and delete a job on the **History** tab

Editors receive a notification when a job is completed, finishes with errors, or fails. To delete a job, a user must be able to edit all the content items in it.

> **Note: Products**
>
> Bulk translation doesn't include products. Translate products one by one if needed, in the side-by-side view.

![Content items selected for bulk translation in the Missing tab](https://doc.ibexa.co/en/6.0/translations_management/img/translations_hub_missing_tab.png "Content items selected for bulk translation in the Missing tab")

#### Translation analytics

The **Analytics** screen shows:

- an overview of translation coverage, jobs in progress, translations waiting for review longer than a selected period, and outdated translations
- coverage per target language, with an action that starts bulk translation of the missing content items
- the number of content items that are translated, waiting for review, or missing a translation
- statistics for each translation provider and model: how often requests to the provider fail, how often reviewers reject its translations, and how much of its output reviewers change
- the status of translation jobs and a list of the latest jobs

Each section has its own filters, for example, coverage by language and by how recently the content was published, and provider statistics by provider. Figures in analytics link to the lists where you can act on them, for example, the missing content items in a language or the translations that wait for review. The overview, coverage, jobs, and provider statistics are also available as blocks that you can add to the [dashboard](../../administration/dashboard/customize_dashboard/index.md).

![Analytics screen of Translations hub](https://doc.ibexa.co/en/6.0/translations_management/img/translations_hub_analytics.png "Analytics screen of Translations hub")

### Command-line translation

The Translations management package exposes a [console command](../translations_management_api/index.md#translate-content-items) for translating content items from the command line. You can use it for batch processing or automated workflows.

### Extensibility

Developers can [extend the translations management](../extend_translations_management/index.md) package:

- create custom translation providers
- add support for custom fields
- add custom content type exclusion rules
- tap into the translation lifecycle with [events](../../api/event_reference/translations_management_events/index.md)

## Benefits

### Streamlined translation process

Translations management reduces the time needed to create and publish multilingual content. Editors can initiate machine translation directly from the content editing interface and work on the result immediately in the side-by-side translation view, without having to switch contexts or use another translation tool.

### Better translation quality and consistency

Machine-translated drafts are marked for review, allowing editors to accept or reject them directly in the side-by-side translation view. This eliminates the need for a separate workflow or tool.

With the side-by-side translation view, editors can conveniently compare source and target content while editing. Seeing the translation in context makes it easier to identify omissions, inconsistencies, and translation errors.

### Support for different translation providers

Regardless of technical and conceptual differences, the experience of working with various translation providers is the same. Administrators can assign providers to specific language pairs and editors can override the assignment when needed.

### Bulk translation

When a website adds a language, or a large amount of source content changes, bulk translation replaces hundreds of individual translation requests with a single job. Machine translations still go through review, so working faster doesn't mean publishing unchecked content.

### Work scope visibility

Analytics shows which languages lag behind, which translations are outdated, and where review work accumulates, so that teams can decide what to translate or review next. This way they can find and update outdated translations early, and visitors in every market see the same current information, for example, prices and legal terms. Provider statistics show how often each provider fails and how much reviewers change its output, which helps administrators choose providers for language pairs based on data.

### Readiness for automated processing

The CLI command enables integration with automated processes, which can help you reduce manual effort for large content volumes.

## Use cases

### Launch in a new market

A company adds a language to its website ahead of a market launch or an international campaign. In the **Missing** tab, a localization manager lists the content items that aren't published in the new language yet, selects them, and starts a bulk translation job with the provider assigned to the language pair. Reviewers check the drafts and approve them in batches, while the coverage figures in analytics show how close the language is to being complete.

### Keep translations current

Editors update and publish source content, and the translations fall behind. The **Outdated** tab and the outdated figure in analytics show which translations no longer match the source. Editors update them in the side-by-side view, where they can see the source and the translation next to each other.

### Translate in one screen

A translator used to compare languages by opening the same content item in two browser tabs, switching between them, and copying text field by field. Now the translator requests a machine translation of a content item, and the result opens in the side-by-side view, with the source and the translation next to each other. The translator checks and corrects the translation field by field, localizes images and their alternative text, and then saves the draft and shares it with another reviewer, or publishes it.

### Use machine translation under human control

A company with legal or regulatory content wants to save time with machine translation, but can't publish machine-translated text that nobody has checked. Every machine translation is marked "For review" until a reviewer accepts it in the side-by-side view. The team agrees which content must be reviewed before publication, for example, policy pages, and which can be published first and reviewed later, for example, news. Because the review status doesn't block publishing, each team decides how strict the policy should be.

### Clear the review backlog

Machine translation is fast, but review can become the bottleneck. The analytics overview shows how many translations have waited for review longer than desired. Reviewers open them from there and approve or reject many drafts at once.

### Choose providers based on data

An organization uses several translation providers, for example, one AI-powered service for some languages and a machine translation service for others. Provider statistics compare how often requests to each provider and model fail, how often reviewers reject their translations, and how much of their output reviewers change. Administrators use these figures when they assign providers to language pairs.

### Report translation status

A localization manager needs to regularly report to the management about the progress with translations. Instead of collecting figures from individual editors and various pages, the manager adds the translation blocks to the dashboard, and sees coverage per language, translations that wait for review, outdated translations, and the status of bulk translation jobs in one place. When a figure needs explanation, a link from the dashboard opens the details in the analytics screen.

### Monitor translations per website

In a multisite setup, each website can use different languages. When a website is selected in the back office top bar, analytics show only for that website's content and languages, so localization managers can follow each website separately. Analytics blocks on the dashboard keep these figures in view.
