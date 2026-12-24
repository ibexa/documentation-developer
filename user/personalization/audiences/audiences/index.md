# Audiences

You can use Audiences to display specific content to specific users.

An audience is a group of users who meet specified criteria.

## Audiences in Raptor

In Raptor, an audience is a dynamically updated group of customers who share specific behavioral, transactional, or demographic attributes.

You can unify data across various touchpoints (such as website tracking, mobile apps, CRM, and offline transactions). Audiences allow you to group users based on what they have done, what they have not done, or who they are, enabling targeted marketing, and personalized customer experiences.

![Examples of audiences](https://doc.ibexa.co/projects/userguide/en/6.0/personalization/img/audiences.png)

Core concepts:

- **Audiences** - dynamically updated groups of customers with shared behavioral, transactional, or demographic attributes. Audiences are organized into groups.
- **Audience Builder** - the visual workspace in the Raptor Control Panel used to create audiences through AI-generated templates or custom logical rules (*Did* / *Did not*), timeframes, and catalog filters.
- **Dynamic updates and scheduling** - automated background recalculations (for example, hourly, twice daily, or daily based on rule timeframes) that keep audience memberships continuously up to date, alongside on-demand local previews.
- **Audience Insights** - built-in analytics powered by Raptor’s Customer Lifetime Value (CLV) AI model that compares a specific audience against the total CDP population across metrics like order frequency, basket value, and repurchase probability.
- **Activations and Audience API** - the integration layer that syncs audiences to downstream marketing, advertising, and real-time personalization channels. The API uses the technical terms segment and segment group for audiences and audience groups.

For more details, step-by-step setup guides, and API endpoints, check the [Raptor Services Help Center](https://content.raptorservices.com/help-center).

## Audiences in Cohesivo

In Cohesivo, you can create an audience group and connect Raptor to unlock audience targeting. You can use the [Audience targeting block](../audience_targeting_block/index.md) in Page Builder to display different content to different audiences.

### Audiences view

Open the **Personalization** tab from the main menu. It contains two sections: **Overview** and **Audiences**. Select **Audiences** to open the **Audiences** view. The **Overview** section lets you review core concepts, such as Recommendations or Targeting, and quickly access Raptor Control Panel to manage personalization.

The **Audiences** view lists audiences in a searchable, sortable, and filterable table.

The table shows the following metadata:

- **Name** - the audience's name
- **Identifier** - the audience identifier
- **Authors and editors** - the users who created or modified the audience, with a **Created** or **Edited** timestamp
- **Action** - an icon for editing the audience

[Audiences view](https://doc.ibexa.co/projects/userguide/en/6.0/personalization/img/audiences_view.png)

Raptor audience metadata can also include the **Size** column showing the number of profiles in the audience and the **Tags** column.

You can use the search bar to find an audience or audience group. To filter by audience group, click the arrow next to **Group** to expand the filter and select groups. Once your system contains audiences with Raptor metadata, you can also filter by source and tags.

If Raptor isn't connected, the banner next to the search bar displays the message *Connect Raptor to unlock its audience targeting.* The banner reflects whether a Raptor connection is active.

### Create an audience group

In the **Audiences** view, click **Create** in the top-right corner and fill in the group's **Name** and **Identifier**. To add audiences to the group, click **Add** next to *Audiences under this group* and fill in the **Name** and **Identifier** for each audience. Click **Remove** to remove an audience from the list.

[Create audience group](https://doc.ibexa.co/projects/userguide/en/6.0/personalization/img/create_audience_group.png)
