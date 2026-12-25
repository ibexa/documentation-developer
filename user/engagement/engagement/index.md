# Qualifio integration

Use Qualifio to engage audiences and collect valuable data.

[Qualifio](https://qualifio.com/en) is a data collection tool. It gives you the ability to use multiple tools to engage your audiences. You can use interactive content to build relationships and collect important data, for example, a list of recent orders, or personal information about customers.

## Request Qualifio

To use Qualifio, you must make arrangements with Cohesivo to define the initial configuration. Ibexa team creates and provides user account. An invitation link is sent during the setup process.

## Welcome page

When you click **Engagement** in the main menu, the welcome page opens and displays the current activation state and options for managing your campaigns.

The welcome page displays:

- information about campaign tools available with Qualifio, like [Campaign block](#campaign-block) or [Campaign custom tag](#campaign-custom-tag)
- **Manage campaigns** button with a direct link to [Qualifio login page and panel](https://app.qualifio.com/s/)
- **Visit Qualifio** button with a link to [Qualifio official product page](https://qualifio.com/en)
- **Go to User Guide** button with a link to [Qualifio support page](https://support.qualifio.com/hc/en-us)

![Engagement - welcome page](https://doc.ibexa.co/projects/userguide/en/6.0/engagement/img/engagement_welcome_page.png "Engagement - welcome page")

The welcome page shows the activation state of Engagement:

- **Activated** - Engagement is active and ready to use
- **Non active** - Engagement is not currently active

Click **Manage campaigns in Qualifio** to open a Qualifio page, where you can create and manage campaigns.

![Qualifio Manager](https://doc.ibexa.co/projects/userguide/en/6.0/engagement/img/qualifio_manager.png "Qualifio Manager - campaign list")

For more information about creating and managing campaigns, see [Qualifio documentation](https://support.qualifio.com/hc/en-us).

## Campaign

A campaign is a set of different concepts, grouped into steps, and open to configuration. You can use a campaign to interact with viewers, boost ad impressions, or gather cookies from targeted audiences.

Campaign can contain elements like a welcome screen, a form step, an interaction element, or an exit screen.

You can use Qualifio's existing templates and interactive elements, such as quizzes, pools, and forms, to create visually appealing, customized campaigns. You can also configure the backgrounds, themes, or designs, and set up a specific time frame for each campaign.

Each campaign comes with a unique ID - string of numbers, that the platform automatically defines during the creation of campaign. Campaign ID is a reference to the campaign in the applications, services and data connections.

There are two types of campaigns:

- **Anonymous** - engages with the audience, increases the advertising impressions, or collects cookies of personalized audiences.
- **Identified** - gathers information about the user who fills out an identification form.

## Publication channel

Every campaign includes at least one publication channel, which you can choose from the three options the platform offers:

- **Widget/iframe** - uses a JavaScript code or an HTML iframe from Qualifio. Additionally, you can use oEmbed, Facebook Instant articles, and AMP technologies to publish iframes. You need to manually paste the code into your website or CMS.
- **Minisite** - uses a unique URL from Qualifio that hosts the campaign. This URL points to your subdomain.
- **Mobile** - uses a link from Qualifio to integrate a campaign that is optimized for mobile usage.

> **Note: Note**
>
> By default, every type of publication channel is responsive and compatible with all mobile devices.

## Work with campaigns

You can create, configure, and manage campaigns with [Qualifio](https://developers.qualifio.com/docs/campaigns/). To access the Qualifio Manager page and create or manage campaigns, in the main menu, go to **Engagement** and click **Manage campaigns**.

To display your campaign on the website, use one of the following options:

- [Campaign block](#campaign-block) - add campaigns to pages in Page Builder
- [Campaign custom tag](#campaign-custom-tag) - embed campaigns in Rich Text fields

For more information about creating and managing campaigns, see [Qualifio Campaigns documentation](https://support.qualifio.com/hc/en-us/categories/202280638-Campaigns).

### Campaign block

To promote your campaign, you can add a [Campaign block](../../content_management/block_reference/index.md#campaign-block) to a page in Page Builder. In the block's settings, you can select a campaign that you want to display from a drop-down list. This list includes all campaigns available on user's Qualifio account which are active or scheduled to launch in the future.

You can set the dimensions of the field in which the campaign is displayed. To do it, insert width and height values in the proper fields. If size fields are blank, the system sets default template values. It's recommended to adjust them for better results.

![Campaign block](https://doc.ibexa.co/projects/userguide/en/6.0/engagement/img/campaign_block.png "Campaign block")

### Campaign custom tag

You can embed a campaign within the [Rich Text field](../../content_management/create_edit_content_items/index.md#edit-rich-text-fields) by using a Campaign custom tag. To do it, insert **Campaign** content item in the Rich Text Field and choose campaign from the drop-down list. This list includes all campaigns available on user's Qualifio account which are active or scheduled to launch in the future.

You can set the dimensions of the field in which the campaign is displayed. To do it, select units, and provide width and height values in the proper fields. If size fields are blank, the system sets default template values. It's recommended to adjust them for better results.

![Campaign custom tag](https://doc.ibexa.co/projects/userguide/en/6.0/engagement/img/campaign_custom_tag.png "Campaign custom tag")
