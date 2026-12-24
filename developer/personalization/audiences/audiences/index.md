# Audiences

You can use Audiences to display specific content to specific users.

An Audience is a group of users that meet the assumed conditions.

## Audiences in Raptor

In Raptor, audience is a dynamically updated segment of customers, who share specific behavioral, transactional, or demographic attributes.

You can unify data across various touchpoints (such as website tracking, mobile apps, CRM, and offline transactions). Audiences allow you to group users based on what they have done, what they have not done, or who they are, enabling targeted marketing and personalized customer experiences.

Core concepts:

- **Audiences** - dynamically updated segments of customers grouped by shared behavioral, transactional, or demographic attributes. Audiences are organized into groups.
- **Audience Builder** - the visual workspace in the Raptor Control Panel used to create segments either through AI-generated templates or custom logical rules (*Did* / *Did not*), timeframes, and catalog filters.
- **Dynamic updates and scheduling** - automated background recalculations (for example, hourly, twice daily, or daily based on rule timeframes) that keep audience memberships continuously up to date, alongside on-demand local previews.
- **Audience Insights** - built-in analytics powered by Raptor’s Customer Lifetime Value (CLV) AI model that compares a specific audience against the total CDP population across metrics like order frequency, basket value, and repurchase probability.
- **Activations and Audience API** - the integration layer that syncs audiences to downstream marketing, advertising, and real-time personalization channels. The API uses the technical terms segment and segment group for audiences and audience groups.

For more details, step-by-step setup guides, and API endpoints, check the [Raptor Services Help Center](https://content.raptorservices.com/help-center).

## Audiences in Cohesivo

In Cohesivo you can create new audience group and also connect Raptor to unlock its audience targeting. You can use the [Audience targeting block](../audience_targeting_block/index.md) in Page Builder to display different content to different audiences.

### Audiences view

To access the **Audiences** view, open the **Personalization** section in the main menu and select **Audiences**. The Personalization section also includes **Overview** page, where you can check core contepts, such as Recommendations or Tartgeting, and quickly access Raptor Control Panel to manage personalization.

The **Audiences** view lists audiences in a searchable, sortable, and filterable table.

The table shows the following metadata:

- **Name** - the audience's name
- **Identifier** - the audience identifier
- **Authors and editors** - the users who created or modified the audience, with a **Created** or **Edited** timestamp
- **Action** - an icon for editing the audience

[Audiences view](https://doc.ibexa.co/en/6.0/personalization/audiences/img/audiences_view.png)

Raptor audience metadata can also include the **Size** column showing the number of profiles inside the Audience and the **Tags** column.

For more information on how Raptor audience metadata is retrieved and kept up to date, see [Audience metadata](index.md#audience-metadata).

You can use the search bar to find an audience or audience group. To filter by audience group, click the arrow next to **Group** to expand the filter and select groups.

If Raptor isn't connected, the banner next to the search bar displays a *Connect Raptor to unlock its audience targeting.* message. The banner reflects whether a Raptor connection is active or not.

### Create an audience group

In the **Audiences**, click **Create** in the top-right corner and fill in the group's **Name** and **Identifier**. To add audiences to the group, click **Add** next to *Audiences under this group* and fill in the **Name** and **Identifier** for each audience. You can also use **Remove** to remove an audience from the list.

[Create audience group](https://doc.ibexa.co/en/6.0/personalization/audiences/img/create_audience_group.png)

You can also assign users to audiences [through the API](../../../users/segment_api/index.md#assigning-users).

### Audience preview in Page Builder

In [Page Builder](../../../content_management/pages/page_builder_guide/index.md) you can preview the page for each of the available audiences, so that you only see content selected to be visible for specific group of users.

To do it:

1. Click **Visibility** in the top bar of Page Builder to open the *Audiences* screen.
2. Select **Anonymous user (Default)** or **Defined** to choose defined audiences. Use the search bar or expand the **Group** filter to find audiences.
3. Select an audience to preview the page for it. Use **Clear** at the top to clear the selection.
4. Click **Save and close** to apply the preview, or **Discard** to return without applying the changes.

![Visibility](https://doc.ibexa.co/en/6.0/personalization/audiences/img/audiences_visibility_page_builder.png)

### Audience metadata

For each audience built in Raptor CDP, Cohesivo retrieves and stores the following metadata:

- number of profiles in the audience
- audience description
- audience tags
- last audience update timestamp

Audience metadata is synced from Raptor CDP and persisted on the Cohesivo side. It's exposed through APIs, rather than being fetched from Raptor CDP on every request.

This means that components, such as the [Audience targeting block](../audience_targeting_block/index.md), [audience preview](index.md#audience-preview-in-page-builder), and the [Audiences view](index.md#audiences-view), read metadata from Cohesivo directly, instead of making a runtime request to Raptor CDP. This makes setting up targeting rules and browsing audiences faster.

Metadata refreshes automatically, without editors having to manually trigger an update, but only after you configure the [synchronization schedule](../../raptor_cdp/raptor_cdp_activation/raptor_cdp_synchronization_schedule/index.md#synchronization-schedule) and set up the `ibexa:cron:run` command as a recurring cron job. Without a schedule, you must run the [`ibexa:cdp:sync-segment-metadata` command](../../raptor_cdp/raptor_cdp_activation/raptor_cdp_synchronization_schedule/index.md#synchronization-command) manually.

To retrieve audience metadata through the API, use the `SegmentMetadataServiceInterface`, as described in [Segment API](../../../users/segment_api/index.md#getting-segment-information).
