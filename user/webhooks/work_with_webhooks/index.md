# Work with webhooks

Create webhooks that notify external systems about content changes, and monitor their deliveries.

Webhooks send notifications about changes in the repository to external systems. If you have the required [permissions](../../../developer/permissions/policies/index.md#webhooks), you can create, modify, test, and remove webhooks, and review the history of notifications that they've sent.

> **Note: Before you begin**
>
> To create a webhook, you need the payload URL of the external system that receives notifications. The external system must be prepared to receive them. Ask your organization's development team or the provider of the external system for the URL.

## View webhooks

With the right permissions, you can view all webhooks configured in the application by navigating to the Admin Panel and selecting **Webhooks**.

![Webhooks in Admin Panel](https://doc.ibexa.co/projects/userguide/en/6.0/webhooks/img/webhooks_list.png)

The list displays the following information about each webhook:

- **Name** - the name of the webhook
- **URL** - the payload URL to which notifications are sent
- **Status** - whether the webhook is **Enabled** or **Disabled**
- **Subscribed events** - the number of events that the webhook reacts to
- **Last status** - the delivery health of the webhook:
  - **OK** - recent notifications have been delivered successfully
  - **recent failure(s)** - the most recent notifications couldn't be delivered
  - **Disabled** - the webhook was disabled automatically because of repeated failures. Hover over the label to see the reason.
- **Owner** - the user who created the webhook

## Create webhooks

1. Navigate to the Admin Panel and select **Webhooks**.

2. In the **Webhooks** list, click **Create**.

3. In the **General** section, provide the following information:

   - **Name** - a name that helps you recognize the webhook, for example, "CRM integration"
   - **Payload URL** - the full address to which notifications are sent, starting with `https://` or `http://`
   - **Enabled** - toggle the switch to decide whether the webhook starts sending notifications immediately

4. In the **Event types** section, select at least one event that the webhook reacts to, for example, **Content published**. Events are grouped by the type of item that they concern: **Content**, **Trash**, **Location**, **User**, **Section**, and **Object state**. For a list of available events, see [Event types](#event-types).

5. Optionally, in the **Filters** section, limit the events that the webhook reacts to. For more information, see [Filter events](#filter-events).

6. Click **Create**.

![Creating a webhook](https://doc.ibexa.co/projects/userguide/en/6.0/webhooks/img/webhook_create.png)

After the webhook is created, the **Signing secret** panel appears at the top of the screen.

### Copy the signing secret

The signing secret is a key that the external system uses to verify that notifications really come from Cohesivo.

Click **Copy** next to the signing secret and pass it securely to the team responsible for the external system.

> **Caution: The signing secret is displayed only once**
>
> For security reasons, the signing secret is shown only once and can't be retrieved later. If you lose it, you can [regenerate the signing secret](#regenerate-the-signing-secret).

![Signing secret](https://doc.ibexa.co/projects/userguide/en/6.0/webhooks/img/webhook_signing_secret.png)

## Event types

You can select the following events:

| Group        | Event                        | Sent when                                                                           |
| ------------ | ---------------------------- | ----------------------------------------------------------------------------------- |
| Content      | **Content published**        | a content item or its new version is published                                      |
|              | **Content created**          | a new content item is created                                                       |
|              | **Content deleted**          | a content item is deleted                                                           |
|              | **Content hidden**           | a content item is hidden                                                            |
|              | **Content revealed**         | a hidden content item is revealed                                                   |
|              | **Content copied**           | a content item is copied                                                            |
|              | **Content metadata updated** | content details, such as the owner, main language, or publication date, are changed |
| Trash        | **Trashed**                  | a content item or location is sent to trash                                         |
|              | **Recovered from trash**     | an item is restored from trash                                                      |
|              | **Trash emptied**            | the trash is emptied                                                                |
| Location     | **Location created**         | a new location is added to a content item                                           |
|              | **Location moved**           | a location is moved, together with its subtree                                      |
|              | **Location deleted**         | a location is deleted                                                               |
|              | **Location hidden**          | a location is hidden                                                                |
|              | **Location unhidden**        | a hidden location is revealed                                                       |
|              | **Location swapped**         | two locations are swapped                                                           |
| User         | **User created**             | a user account is created                                                           |
|              | **User updated**             | a user account is modified                                                          |
|              | **User deleted**             | a user account is deleted                                                           |
| Section      | **Section assigned**         | a content item is assigned to a section                                             |
| Object state | **Object state set**         | the object state of a content item is changed, for example, its lock status         |

Your organization's development team can add other events. If they did, these events are also displayed in the **Event types** section.

## Filter events

By default, a webhook reacts to every occurrence of the selected events, anywhere in the repository. In the **Filters** section, you can narrow this down:

- **Content types** - select content types, for example, "Article", to react only to events that concern content of these types
- **Sections** - select sections, for example, "Media", to react only to events that concern content assigned to these sections
- **Subtrees** - click **Select subtrees** and pick one or more locations in the content tree to react only to events that concern content located under them. To remove the selected subtrees, click **Clear**.

When you set more than one filter, an event must match all of them. For example, if you select the "Article" content type and the "Blog" subtree, the webhook reacts only to articles located under "Blog". Within a single filter, it's enough to match one of the selected values.

Leave a filter empty to match all events.

> **Note: Events that ignore filters**
>
> The **Location swapped** and **Trash emptied** events don't concern a single content item. If you select them, the webhook reacts to every occurrence of these events, regardless of the filters.

## Edit webhooks

1. Navigate to the Admin Panel and select **Webhooks**.
2. In the **Webhooks** list, click the **Edit** icon next to the name of the webhook that you want to modify.
3. Change the name, the payload URL, the status, the event types, or the filters of the webhook.
4. Click **Save and close** to apply the changes or **Discard** to discard them and close the window.

### Regenerate the signing secret

Regenerate the signing secret if you lost it, or if you suspect that it was disclosed to unauthorized people.

1. Open the webhook for editing.
2. At the bottom of the screen, click **Regenerate signing secret**.
3. Copy the new secret from the **Signing secret** panel and pass it to the team responsible for the external system.

> **Caution: Caution**
>
> The previous signing secret stops working immediately. Until the external system is updated with the new secret, it might reject notifications.

## Enable and disable webhooks

To temporarily stop a webhook from sending notifications, without removing it, navigate to the **Webhooks** list and click the **Disable** icon next to its name.

To resume sending notifications, click the **Enable** icon.

> **Note: Note**
>
> Events that occur while a webhook is disabled aren't sent later, after you enable it again. Notifications that were waiting to be sent when you disabled the webhook are marked as **Skipped**.

## Test webhooks

You can send a test notification to check whether the external system receives notifications and accepts their signature.

1. Navigate to the Admin Panel and select **Webhooks**.
2. In the **Webhooks** list, click the **Send test** icon next to the name of the webhook. Alternatively, click **Send test** on the **Deliveries** screen of the webhook.

The test notification uses the first event selected for the webhook, but it doesn't concern any specific content item. It's marked with the **Test** label in the [delivery log](#review-deliveries).

## Review deliveries

Every notification sent by a webhook is recorded as a delivery. To review the deliveries of a webhook:

1. Navigate to the Admin Panel and select **Webhooks**.
2. In the **Webhooks** list, click the **Deliveries** icon next to the name of the webhook. Alternatively, when you edit a webhook, click **View deliveries**.

![Webhook deliveries](https://doc.ibexa.co/projects/userguide/en/6.0/webhooks/img/webhook_deliveries.png)

The list displays the most recent deliveries first, with the following information:

- **Event type** - the event that caused the delivery. Test deliveries are marked with the **Test** label.
- **Status** - the result of the delivery:
  - **Pending** - the delivery is waiting to be sent
  - **Success** - the external system confirmed that it received the notification
  - **Failed** - the external system couldn't be reached, or it reported an error. Failed deliveries are retried automatically, so the status can still change.
  - **Skipped** - the delivery wasn't sent, because the webhook was disabled
- **Attempt** - the number of the attempt to send the notification
- **Response code** - the HTTP status code returned by the external system, for example, `200` when the notification was received, or `500` when the external system reported an error
- **Duration** - the time it took the external system to respond
- **Created** - the date and time when the delivery was created

To display only deliveries with a specific status, select the status from the **Status** drop-down list and click **Apply**.

### View the payload

To see the exact content of a notification, click the **View payload** icon next to the delivery. The **Request payload** window displays the data that was sent. If the delivery failed, the window also displays the error message.

### Re-send deliveries

If the external system missed some notifications, for example, because it was temporarily unavailable, you can send them again.

To do it, click the **Re-send** icon next to the delivery. A new delivery with the same content is created and added to the top of the list.

The delivery log is cleaned up automatically, so old deliveries are removed after some time, by default, after 30 days.

## Automatically disabled webhooks

If notifications sent by a webhook keep failing, the webhook is disabled automatically, so that it doesn't keep sending notifications that can't be received. By default, this happens after 10 consecutive failed attempts.

When this happens:

- the owner of the webhook receives a **Webhook disabled** [notification](../../getting_started/notifications/index.md), with a link to the webhook
- the webhook is marked as **Disabled** in the **Last status** column of the **Webhooks** list
- the **Deliveries** screen of the webhook displays the **Webhook automatically disabled** message with the reason and the date

To resume sending notifications, check the failed deliveries to find out the cause of the problem, and, after it's fixed, [enable the webhook](#enable-and-disable-webhooks). Then, [re-send](#re-send-deliveries) the deliveries that failed.

## Remove webhooks

1. Navigate to the Admin Panel and select **Webhooks**.
2. In the **Webhooks** list, click the **Remove** icon next to the name of the webhook that you want to remove.
3. Confirm the removal.

> **Caution: Caution**
>
> Removing a webhook also removes all its deliveries. This operation can't be undone. If you might need the webhook later, [disable it](#enable-and-disable-webhooks) instead.
