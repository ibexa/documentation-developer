# Translations hub

Translations hub helps you find content that needs translation, translate many items at once, and monitor translation progress and quality.

Translations hub is the area of the back office where you work with translations of the whole repository, instead of one content item at a time. Editors and translators use it to find content items that are missing a translation or whose translation is outdated, translate many of them in one job, and review the machine translations. Localization managers use it to follow translation coverage, the review backlog, and the quality of translation providers.

To open Translations hub, in the main menu, click **Translations hub**, and then select one of its screens:

- **Translations** - for bulk translation and review
- **Analytics** - for translation figures and provider statistics

![Translations hub in the main menu](https://doc.ibexa.co/projects/userguide/en/6.0/translations/img/translations_hub_menu.png "Translations hub in the main menu")

Machine translation in Translations hub uses the same translation providers and language pairs as [automatic translation](../translate_content/index.md#add-translation) of a single content item. Before you can use it, an administrator must [configure translation providers](../../../developer/translations_management/configure_translations_management/index.md) and [set up the processing of bulk translation jobs](../../../developer/translations_management/configure_translations_management/index.md#configure-translations-hub).

## Bulk translations

The **Translations** screen organizes translation work in tabs. In the **Missing** tab, you select content items that don't have a published version in a selected language, and start a job that translates them into that language. The job runs in the background, and when it ends, you receive a notification.

Each translated content item becomes a draft with the "For review" status. Reviewers approve or reject the drafts in the **For review** tab, one by one in the side-by-side view, or many at once. Other tabs list translations that became outdated because the source content has changed since the last translation, accepted translations that aren't published yet, and the history of jobs, where you can follow their progress, translate failed items again, or delete a job.

Bulk translation doesn't include products. Translate products one by one, in the [side-by-side view](../translate_content/index.md#side-by-side-translation-view).

For more information, see [Work with bulk translations](../bulk_translations/index.md).

## Translation analytics

The **Analytics** screen shows how complete translations are in each language, how many translations wait for review and for how long, how many translations are outdated, and what the status of translation jobs is. Provider statistics show, for each translation provider and model, how often requests fail, how often reviewers reject translations, and how much of the translated text reviewers change.

For more information, see [Translation analytics](../translation_analytics/index.md).

## Translations hub in multisite installations

When you select a website in the [**Context**](../../getting_started/discover_ui/index.md#context) drop-down list in the top bar, the **Analytics** screen covers only the content and languages of that website. The **Translations** screen doesn't depend on the site context and always lists content from the whole content structure.

## Permissions

All users with access to the back office see Translations hub in the main menu. What they can see and do there depends on their [permissions](../../permission_management/work_with_permissions/index.md):

- the lists of content items on the **Translations** screen, and the analytics figures about translations waiting for review, include only content items that the user can edit in the target language
- the **History** tab lists all bulk translation jobs, regardless of who started them
- to start a bulk translation job, the user needs the permission to edit the content items in the target language and to view their versions, because the job runs with the user's permissions, creates drafts, and reads them
- to approve or reject a translation, the user needs the permission to edit the content item in the target language
- to translate a content item again, the user needs the permission to edit the content item in the target language
- to delete a job, the user must be able to edit all the content items in the job
- to delete drafts, for example, when deleting a job together with its drafts, or when translating a content item that already has a draft again, the user needs the permission to remove its versions
