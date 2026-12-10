---
description: The Content sharing product guide provides a full description of the features and benefits that this LTS update brings to the clients.
page_type: landing_page
editions:
    - lts-update
month_change: false
---

# Content sharing product guide

## What is content sharing

Content sharing is an [LTS update](editions.md#lts-updates) that allows you to share content drafts with other users, so that they can preview and review them before publication.
By giving users access to preview the content before it's published, review and collaboration become much easier.
An additional option here is the ability to copy a link to the content item, which allows to share it through communication channels.
It improves collaboration with external users, such as third-party agencies.

## Availability

Content sharing is an opt-in available as an LTS update starting with the v4.6.24 in all [[= product_name =]] editions.
To start using Content sharing, you must first install the required packages and perform initial configuration.

## How does content sharing work

### Content preview

The basic option provided by Content sharing is the ability to preview content.
This allows the user to grant preview access to logged-in users, as well as share a public link with external users.

You can share a direct link to the collaboration session using the **Copy link** button.
Link is copied to the clipboard and you can share it with the users through various communication channels.

### Collaboration session

Content sharing works through a collaboration session. When you create a new draft of a content item, you can invite other users to preview it.
This action generates a unique session for that draft.
Collaboration session begins when the first invited user accepts the invitation and joins the session.

To create a new collaboration session, you either click the **Share** icon in the editing screen of a content item draft, or the **Share** button in the details screen of an existing content item. This creates a new draft and opens it in the editing screen. If the content item has more than one translation, you have to select the language first.

The owner of the draft can invite other users to join the session, both internal and external:

- **Internal** - by searching their name or email address.
- **External** - by providing their email address in the field.

Invited users, both internal and external, can only preview the draft.

Once the invitation is accepted, internal users can invite further users if their permissions allow for it.
To do so, they must be a part of an active collaboration session.
Gaining access to the draft through other methods, for example by [workflow](workflow.md), doesn't allow you to invite other users.

![Inviting external users](img/invite_external_user.png)

You can remove the users' access at any time.

After inviting users to a collaboration session, they receive a notification visible on the main dashboard or by email.

Users can also join a collaboration session using the **Join** button, available:

- in the **My shared drafts** and **Drafts shared with me** tabs of the **My content** block on the dashboard
- in the **Drafts** menu
- in the **Versions** tab of the content item

The **Join** button opens the preview of the draft.
The owner of the draft is taken to the editing screen instead.
If the draft has been published, moved to trash, or deleted in the meantime, the collaboration session ends.
Users are then taken to the published content item, or to the dashboard if the draft no longer exists.

### Editing shared drafts

Other users with access to the shared content item can edit the content item and create new drafts, share them with other users, or delete their draft, but they can't access or preview drafts that are associated with your collaboration session.

## Benefits

### Simplified content review process

With preview access to the content draft, reviewers can jump in, check the content, and approve it more quickly.
This streamlines the entire review cycle and minimizes delays caused by version confusion or slow feedback.
Review can be done even by external users without a need to set up an account in [[= product_name =]].

### Cross-functional collaboration

Content sharing allows teams to involve reviewers from across the organization and beyond.
Their feedback can be taken into account before the content is published, leading to more accurate and aligned content.

### Enhanced teamwork

All the users invited to the collaboration session work with the same draft, which makes it easier to share ideas and suggestions, and creates a stronger sense of team ownership.
