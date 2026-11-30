---
description: Translations management helps managers, developers and localization teams with multilingual content delivery.
edition: lts-update
month_change: true
---

# Translations management product guide

## What is Translations management

Content managers, editors, translators, and proofreaders who work with multilingual content in [[= product_name =]] often face a common set of challenges:

- context is lost when the source text isn't visible alongside the translation
- translating long and complex content items is time-consuming
- quality assurance is slow and error-prone without a direct comparison view
- switching between tools or tabs to cross-reference languages disrupts focus and slows down publishing
- translating many content items one by one doesn't scale when a website adds a language or a large amount of content changes
- without an overview, it's hard to tell which content is missing translations, which translations are outdated, and how well translation providers perform

The Translations management package addresses these pain points through a side-by-side view, machine translation and the ability to invite reviewers to collaborate on the translation of content items or products.

The package integrates with the [AI Actions framework](ai_actions_guide.md) to support machine translation providers such as Google Translate and DeepL, and AI-powered translation services like OpenAI, Anthropic, and Google Gemini.

Administrators can manage providers and configure default provider-to-language-pair mappings directly in [[= product_name =]]'s back office, while editors can trigger machine translation from the content editing interface.

Translations Hub, a dedicated area of the back office, extends this work from single content items to the whole repository.
Editors and localization managers can translate many content items in one job, and follow translation coverage, review backlog, and provider quality in analytics.

## Availability

Translations management, including Translations Hub, is part of [[= product_name =]].

Machine translation requires at least one [configured translation provider](configure_translations_management.md#configure-translation-providers).
Bulk translation jobs run in the background, so a [worker process must be running](configure_translations_hub.md#process-bulk-translation-jobs-in-the-background).

## How it works

Before the translation flow can happen, an administrator sets up the translation providers and assigns language pairs to them.

### Translation of a single content item

When an editor opens a content item or product and requests a new machine translation, the system resolves which provider to use.
If no language-pair rule matches, it falls back to the user's manual selection.
The system then extracts the translatable fields from the source language version of a content item and sends them to the configured provider's API.
The system writes the translated strings into a target-language draft of the content item or a target-language version of a product, and opens it in a side-by-side view for the editor to review and refine.
The editor can save the result of content item translation as a draft, share it with a reviewer or publish it.
Product translations are published when the editor closes the view without rejecting it.

![Translations management flow for content item translation](translations_management_flow.png "Translations management flow for content item translation")

### Bulk translation jobs

In Translations Hub, the **Missing** tab lists content items that don't have a version in a selected target language.
An editor selects the items, chooses the source and target language, and starts a bulk translation job.
The provider assigned to the language pair is pre-selected, and the editor can choose another one.
If some of the selected items already have a version in the target language, the job creates a new version of that translation.

The job runs in the background and processes the items one by one.
For each item, the system sends the translatable fields to the provider and saves the result as a draft in the target language, with the "For review" status.
When the job ends, the editor who started it receives a notification that links to the job details.

Reviewers then approve or reject the drafts, one by one in the side-by-side view, or many at once.
Failed items can be translated again, and a job can be deleted together with the drafts that it created.
Published translations aren't affected.

![Bulk translation flow](bulk_translation_flow.png "Bulk translation flow")

### Translation data and analytics

While editors work, [[= product_name =]] collects data about translations: which content items exist in which languages, whether the source content was published again after it was translated, the review status of machine translations, the state of bulk translation jobs, and the result of every request sent to a translation provider.

The **Analytics** screen of Translations Hub turns this data into coverage, backlog, and quality figures.
When you select a website in the back office top bar, analytics covers only the content and languages of that website.

## Capabilities

### Translation provider management

Administrators can manage translation providers and configure translation provider/language combination assignments ([language pairs](configure_translations_management.md#define-language-pairs)).
This allows administrators to define which provider handles which language combination.
Editors see the configured provider pre-selected when creating a new translation, but can override it if needed.

![Creating a language pair](translations_management_language_pairs.png "Creating a language pair")

The package provides integrations with several translation providers, including REST API-based services such as Google Translate and DeepL, and AI-powered services through the [AI Actions](ai_actions_guide.md).

### Side-by-side translation view

Translations management introduces a [side-by-side translation view]([[= user_doc =]]/translations/translate_content/#side-by-side-translation-view) that displays the read-only source language content next to an editable target language form.
In this view, editors can provide and review translations in context, without having to leave the content editing interface.

![Side-by-side translation view](managing_translations_sxs_view.png "Side-by-side translation view")

Editors can:

- access the side-by-side view when creating a new translation, reviewing an existing one, or editing a draft
- compare source and target content field by field while editing
- copy all content from the source column to the target column with a single action
- provide localized versions of media assets and their alternative text
- use the distraction-free mode for focused editing of individual fields, with AI actions available inline
- choose whether the source column appears on the left or right in user settings

!!! note "Excluded content types"

    Content types that are editable in [Page builder](page_builder_guide.md) or [Form builder](form_builder_guide.md) are excluded from side-by-side editing.

    Products are editable in the side-by-side view, but [product attributes aren't translatable](products.md#product-attributes).

### Translation review

When a draft translation of a content item or product is created by going through the automatic translation process in the back office, the system creates a review status record and marks the draft as "For review".
The console command bypasses this and drafts created with command-line translation aren't assigned a review status.
Editors can [accept or reject the translation]([[= user_doc =]]/translations/translate_content/#review-automatic-translation) directly in the side-by-side view.
Accepted drafts are marked as "Translated".

When the editor rejects the translation, the status doesn't change, but the system records that the draft translation required corrections.
Rejections are counted in the [provider statistics](#translation-analytics) in Translations Hub.

Drafts created by [bulk translation](#bulk-translations) get the same review status, and reviewers can approve or reject many of them at once.
A draft translation in the "Translated" state can't be rejected anymore.

The `ibexa_auto_translation_review` workflow is separate from the [editorial workflow](workflow.md).
Accepting or rejecting draft translations does not trigger editorial workflow transitions or notifications.

!!! note "No review for human translations"

    Draft translations that were created by a human don't have a review status.

### Translations Hub

Translations Hub is an area of the back office where editors and localization managers work with translations across the whole repository, instead of one content item at a time.
It has two screens: **Translations**, for bulk translation, and **Analytics**.

Users see and act only on content items that their [permissions](permissions.md) allow them to edit.

<***>Screenshot: main menu with Translations Hub expanded, showing Translations and Analytics.</***>

#### Bulk translations

The **Translations** screen organizes bulk translation work in tabs.
Editors can:

- find content items that don't have a version in a selected language, filter them, and search for them (**Missing** tab)
- start a job that translates up to 500 selected content items into one target language
- see translations that became outdated because the source content was published again, and update them in the side-by-side view (**Outdated** tab)
- approve or reject machine translations, one by one or many at once (**For review** tab)
- see the translations that were accepted (**Translated** tab)
- follow the status and items of each job, translate failed items again, and delete a job together with its drafts (**History** tab)

Editors receive a notification when a job is completed, finishes with errors, or fails.
To retry or delete a job, a user must be able to edit all the content items in it.

!!! note "Products"

    Bulk translation doesn't include products.
    Translate products one by one, in the side-by-side view.

<***>Screenshot: Translations screen with the Missing tab and a few items selected.</***>

#### Translation analytics

The **Analytics** screen shows:

- an overview of translation coverage, jobs in progress, translations waiting for review longer than a selected period, and outdated translations
- coverage per target language, with an action that starts bulk translation of the missing content items
- the number of content items that are translated, waiting for review, or missing a translation
- statistics for each translation provider and model: the failed rate, the rejection rate, and the modification rate, which shows how much reviewers change the provider's output
- the status of translation jobs and a list of the latest jobs

You can filter the results by time period, language, and translation provider.
The overview, coverage, jobs, and provider statistics are also available as blocks that you can add to the [dashboard](customize_dashboard.md).

<***>Screenshot: Analytics screen.</***>

### Command-line translation

The Translations management package exposes a [console command](translate_with_cli.md) for translating content items from the command line.
You can use it for batch processing or automated workflows.

### Extensibility

Developers can [extend the translations management](extend_translations_management.md) package:

- create custom translation providers
- add support for custom fields
- add custom content type exclusion rules
- tap into the translation lifecycle with [events](translations_management_events.md)

## Benefits

### Streamlined translation process

Translations management reduces the time needed to create and publish multilingual content.
Editors can initiate machine translation directly from the content editing interface and work on the result immediately in the side-by-side translation view, without having to switch contexts or use another translation tool.

### Better translation quality and consistency

Machine-translated drafts are marked for review, allowing editors to accept or reject them directly in the side-by-side translation view.
This eliminates the need for a separate workflow or tool.

With the side-by-side translation view, editors can conveniently compare source and target content while editing.
Seeing the translation in context makes it easier to identify omissions, inconsistencies, and translation errors.

### Flexible support for different translation providers

Regardless of technical and conceptual differences, the experience of working with various translation providers is the same.
Administrators can assign providers to specific language pairs and editors can override the assignment when needed.

### Translation at scale

When a website adds a language, or a large amount of source content changes, bulk translation replaces hundreds of individual translation requests with a single job.
Machine translations still go through review, so working faster doesn't mean publishing unchecked content.

### Visibility into translation work

Analytics shows which languages lag behind, which translations are outdated, and where review work accumulates, so that teams can decide what to translate or review next.
Provider statistics show how often each provider fails and how much reviewers change its output, which helps administrators choose providers for language pairs based on data.

### Readiness for automated processing

The CLI command enables integration with automated processes, which can help you reduce manual effort for large content volumes.
