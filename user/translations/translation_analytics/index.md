# Translation analytics

Monitor translation coverage, review backlog, translation jobs, and the quality of translation providers.

The **Analytics** screen of [Translations hub](../translations_hub/index.md) shows the state of translations in your repository. Localization managers use it to see how complete translations are in each language, which translations are outdated, where review work accumulates, and how well translation providers perform. Each figure has a link to its tab on the **Translations** screen where localization managers can take actions, for example, start a bulk translation of missing content items or review waiting drafts. The links open the tab with filters already set, for example, to the target language that you selected in the section, or to the job status that you clicked in the chart.

To open the screen, in the main menu, go to **Translations hub** -> **Analytics**.

## Scope of analytics

Analytics count translations of content items in the content structure, one for each content item and target language. A content item counts only for languages other than its main language.

Which content and languages fall within the scope of analytics depends on the [**Context**](../../getting_started/discover_ui/index.md#context) drop-down list in the top bar:

- when you select a website, the scope is the content of that website and the languages that it uses
- when you don't select any website, the scope is the whole content structure and all languages in the repository

A translation counts as translated when it's published. Drafts, including accepted machine translations that aren't published yet, don't count as translated.

A translation is outdated when the source version of a content item was published again after the translation was last updated.

## Translation overview

The **Translation overview** section summarizes the current state of translations:

- **Translation coverage** - the share of translated content items, compared with all content items that should exist in the target languages, and the number of content items that are translated and remaining
- **In progress** - the number of bulk translation jobs that are running
- **Waiting for review** - the number of machine translations that have waited for review longer than the period that you select under **Waiting time**: one week, two weeks, one month, or one year
- **Outdated** - the share of translated content items whose source version has changed after the translation

![Overview part of the Analytics screen](https://doc.ibexa.co/projects/userguide/en/6.0/translations/img/translations_hub_analytics_overview.png "Overview part of the Analytics screen")

Links in the section lead to the jobs in the **History** tab, to the translations waiting for review, and to the outdated translations.

## Translation

The **Translation** section shows coverage in detail. At the top of the section, you can limit the data presented in the section to content published in the last week, month, or year, and to one language.

![Translation part of the Analytics screen](https://doc.ibexa.co/projects/userguide/en/6.0/translations/img/translations_hub_analytics_translation.png "Translation part of the Analytics screen")

**Coverage** lists the target languages, with the share and number of content items translated into each. To hide the languages where all content is translated, turn on **Hide completed**. In the **Actions** column, click the **Start translation** icon to open the **Missing** tab for that language, where you can start a [bulk translation](../bulk_translations/index.md) job.

**Content items** shows how translations of content items split into:

- **Translated** - published translations
- **For review** - machine translations that wait for review
- **Missing** - translations that aren't published and don't wait for review, including accepted translations that aren't published yet

## Provider statistics

The **Provider statistics** section shows how well translation providers perform. It includes all translations made by the providers so far, and you can limit the data presented in this section to selected providers. The section shows the overall figures and a chart that compares them for each provider and model:

- **Modification rate** - how much of the machine-translated text reviewers changed before the translation was published
- **Failed rate** - how many translation requests the provider failed to handle
- **Rejection rate** - how many machine translations reviewers rejected at least once

Use these figures to compare providers when you decide which provider handles which [language pair](../translate_content/index.md#language-pairs).

![Provider statistics part of the Analytics screen](https://doc.ibexa.co/projects/userguide/en/6.0/translations/img/translations_hub_analytics_translation.png "Provider statistics part of the Analytics screen")

### How provider statistics are calculated

**Modification rate** compares the text that the provider returned with the text after review. The system counts the characters that reviewers added, removed, or replaced, and divides the sum by the length of the provider's output. Longer texts weigh more than shorter ones. Formatting is ignored, the system compares the text only.

The modification is measured when a reviewer approves or publishes the translation, and again every time the approved draft is saved, until the translation is published. The measurement at publishing is the last one, and changes made after the translation is published don't count. Changes that a reviewer makes in the side-by-side view count only after they are saved.

**Failed rate** divides the number of requests that the provider failed, for example, because the service was unavailable, the quota was exceeded, or the result was empty, by the number of all translation requests. Every retry counts as a separate request. Requests that the system rejected before calling the provider, for example, because the language isn't supported or the content item is too large, don't count.

**Rejection rate** divides the number of translations that reviewers rejected at least once by the number of reviewed translations. A translation counts as reviewed when it was approved, rejected, or published while it waited for review.

When you select a website, provider statistics also include product translations, which don't belong to the website's content structure.

## Translation jobs

The **Jobs translation** section shows bulk translation jobs. A chart shows how jobs split by status: for review, in progress, translated, and failed. The list shows the latest jobs with their status and the user who started them. To see all jobs, click **View all**, which opens the **History** tab. You can limit the data presented in this section to jobs by selecting target languages.

![Jobs statistics part of the Analytics screen](https://doc.ibexa.co/projects/userguide/en/6.0/translations/img/translations_hub_analytics_jobs.png "Jobs statistics part of the Analytics screen")

## Translation analytics on the dashboard

You can add translation analytics to your [dashboard](../../getting_started/dashboard/work_with_dashboard/index.md) with the following blocks:

- [**Translation overview**](../../getting_started/dashboard/dashboard_block_reference/index.md#translation-overview-block)
- [**Translation coverage**](../../getting_started/dashboard/dashboard_block_reference/index.md#translation-coverage-block)
- [**Translation jobs**](../../getting_started/dashboard/dashboard_block_reference/index.md#translation-jobs-block)
- [**Translation provider statistics**](../../getting_started/dashboard/dashboard_block_reference/index.md#translation-provider-statistics-block)

Each block links to the **Analytics** screen.
