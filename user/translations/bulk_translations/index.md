# Work with bulk translations

Translate many content items at once, review the results, and manage bulk translation jobs.

With bulk translation, you translate many content items into one language in a single job. The job runs in the background and creates a draft in the target language for each content item, which reviewers then approve or reject.

You work with bulk translations on the **Translations** screen of the [Translations hub](../translations_hub/index.md). To open it, in the main menu, go to **Translations hub** -> **Translations**.

The screen has the following tabs:

- **Missing** - content items that miss a language version in the selected language
- **For review** - translations that wait for review
- **Translated** - translations that a reviewer approved
- **Outdated** - translations whose source content was published again after the translation
- **History** - bulk translation jobs and their items

The "Translated" status means that a translation was reviewed, not that it's published. A language version counts as missing until it's published, regardless of the review status of its draft. Therefore, a content item whose translation is approved but not published yet appears in both the **Translated** and **Missing** tabs.

The **Missing**, **For review**, **Translated**, and **Outdated** tabs list only content items that you have [a permission](../../permission_management/work_with_permissions/index.md) to edit in the target language. The **History** tab lists all jobs. You can search the lists by name, and filter them, for example, by content type, target language, or the user who created the translation.

> **Note: Bulk translation limitation**
>
> With bulk translation, you can process content items from the content structure, including pages built with Page Builder, but you can't translate products. To translate a product, use the [side-by-side view](../translate_content/index.md#side-by-side-translation-view).

## Start translation job

To translate content items in bulk:

1. In the **Missing** tab, in the **Target language** filter, select the language that you want to translate into. The list shows content items that don't have a published version in that language.

> **Note: Maximum job size**
>
> A job can include up to 500 content items. When you start a job for all missing content items in a language, for example, from the [coverage table in analytics](../translation_analytics/index.md#translation), only the first 500 are selected.

2. Select the content items that you want to translate, and click **Start translation**.

![Content items selected in the Missing tab](https://doc.ibexa.co/projects/userguide/en/6.0/translations/img/bulk_translation_missing_tab.png "Content items selected in the Missing tab")

3. In the **Translation setup** window, in the **Configuration** section, you can change the source language, for example, if you know that versions in a certain language are more recent than the default one. The source language must be different from the target language. Content items that don't have a version in the source language are left out of the job.

4. In the **Translation provider** field, check the translation provider. The provider assigned to the [language pair](../translate_content/index.md#language-pairs) is pre-selected. If no language pair matches, the default provider is pre-selected. You can select another provider. You can also start a job even if [no provider exists](#start-job-without-translation-provider) for the selected language pair.

![Translation setup](https://doc.ibexa.co/projects/userguide/en/6.0/translations/img/bulk_translation_setup.png "Translation setup")

5. Click **Save and continue**.

6. Some of the selected content items already have a version in the target language, for example, because you changed the target language in the previous step. The **Duplicates** section lists them. To remove a content item from the job, click the **Remove** icon next to it. To remove all of them, click **Remove duplicates**. For the content items that you keep, the job creates a new version of the existing translation.

7. Click **Create drafts**.

![Content items with existing translations in the target language](https://doc.ibexa.co/projects/userguide/en/6.0/translations/img/bulk_translation_duplicates.png "Content items with existing translations in the target language")

8. In the **Translation items** section, you can remove the content items that you don't want to translate.

9. Click **Start translation**.

> **Note: Concurrent jobs**
>
> You can't start a job for a target language when another job for that language is waiting or in progress.

A message confirms that the job has started. When the job ends, you receive a [notification](../../getting_started/notifications/index.md). Click the notification to see job details.

### Start job without translation provider

If no translation provider supports the selected language pair, the **Translation provider** field shows **No options available**, and a warning explains that the job creates language versions without a machine translation.

![Translation setup without a translation provider](https://doc.ibexa.co/projects/userguide/en/6.0/translations/img/bulk_translation_no_provider.png "Translation setup without a translation provider")

When you start a job without a provider, it creates empty drafts in the target language, with the "For review" status, which you can translate yourself.

At this point, you can also click **Go back**, discard the translation job, and ask your administrator to [enable a translation service](../translate_content/index.md#translation-services).

## Track translation jobs

The **History** tab lists bulk translation jobs with their target language, number of items, creator, end time, and status. You can filter the list by status, target language, and the user who created the job.

![History tab](https://doc.ibexa.co/projects/userguide/en/6.0/translations/img/bulk_translation_history.png "History tab")

A job can have one of the following statuses:

- **Pending** - the job waits to be processed
- **In progress** - the job is translating content items
- **For review** - the job created drafts that wait for review
- **Completed** - the job ended and its translations don't wait for review anymore
- **Failed** - the job failed
- **Cancelled** - the job was stopped before it ended

To see the details of a job, click the **View** icon next to it. The job details screen shows the source language, the number of items, the estimated translation time, and each item with its target language, review status, and translation status.

![Job details](https://doc.ibexa.co/projects/userguide/en/6.0/translations/img/bulk_translation_job_details.png "Job details")

In the job details screen, you can select the translations that wait for review, and approve or reject them at once. You can also click the three dots icon next to an item, and, depending on the item's state, select an action:

- open the translation for [review](#review-translations)
- translate the content item again, for example, when the translation has failed
- [compare versions](../../content_management/workflow_management/work_with_versions/index.md#compare-versions) of the content item
- delete the translation draft

If a content item was removed after the job ended, its row is greyed out and has no actions.

To translate a content item again, you must have permissions to edit it in the target language. If the item already has a translation draft, you also need permissions to remove versions, because the new translation replaces that draft.

Starting, completing, failing, and deleting a job are also recorded in [Recent activity](../../recent_activity/recent_activity/index.md).

### Delete translation jobs

To delete a job, in the **History** tab, click the **Delete** icon next to it, and confirm. Deleting a job deletes the drafts that it created, while published translations stay as they are. If the job is still running, it's stopped first. To delete a job, you must be able to edit all its content items.

If the job didn't translate all its content items, for example, because it's still running, it was cancelled, or some items failed, you can choose whether to delete the drafts that it already created or keep them.

To delete drafts, you need permissions to remove versions. For more information, see [Translations hub permissions](../translations_hub/index.md#permissions).

## Review translations

Every draft created by a bulk translation job has the "For review" status, and appears in the **For review** tab. The list also contains the manually triggered machine translations that wait for review.

![For review tab](https://doc.ibexa.co/projects/userguide/en/6.0/translations/img/bulk_translation_for_review.png "For review tab")

To review a single translation, click the **Review** icon next to it. Content item drafts open in the [side-by-side view](../translate_content/index.md#review-automatic-translation), where you can edit the translation, and accept or reject it. Drafts of pages open in Page Builder.

To accept or reject many translations at once:

1. In the **For review** tab, or in the [job details screen](#track-translation-jobs), select the translations that you want to process.
2. Click **Approve** or **Reject**.

Approved translations get the "Translated" status and move to the **Translated** tab. Rejected translations stay in the **For review** tab, and the rejection is counted in the [provider statistics](../translation_analytics/index.md#provider-statistics).

While the **Translated** tab lists accepted translations that aren't published yet, accepting a translation doesn't publish it. To publish a translation, [open the draft and publish it](../translate_content/index.md#publish-translation), for example, from the content item's **Versions** tab.

## Update outdated translations

When an editor publishes the source content again, its existing translations become outdated, and they appear in the **Outdated** tab.

To update an outdated translation, click the **Edit side-by-side** icon next to it. The translation opens in the [side-by-side view](../translate_content/index.md#side-by-side-translation-view), where you can compare it with the updated source content.
