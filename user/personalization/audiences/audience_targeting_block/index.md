# Audience targeting block

Use the Audience targeting block to display content based on a visitor's audiences.

The Audience targeting block is a [Page Builder](../../../content_management/create_edit_pages/index.md#page-builder-interface) block that displays a content variant based on the [audiences](../audiences/index.md) a visitor belongs to.

[Audience targeting block](https://doc.ibexa.co/projects/userguide/en/6.0/personalization/img/audience_targeting_block.png)

## Multi-audience configuration

The Audience targeting block lets you assign multiple audiences to a single content item in one configuration.

Each variant in the block is configured with:

- one or more audiences
- the content item to display when a visitor matches

If a visitor belongs to multiple audiences, the first matching variant in the configured order is used. Each variant targets specific audiences. An audience group selected for one variant cannot be selected for another, so its rules aren't overwritten.

## Configure Audience targeting block

To configure an Audience targeting block:

1. In the **Properties** tab, under **Content matching priority rules**, click **Select content**, choose the content item or items, and confirm your selection. The selected content is listed with its name, type, and size. Hover over its name to see a preview.
2. Click **Select audience** next to the content. The selection window lists audience groups under **Results**, with the number of audiences in each group. ![Select audience](https://doc.ibexa.co/projects/userguide/en/6.0/personalization/img/select_audience.png)
3. Select one or more groups or individual audiences. The selection banner shows the selected groups or audiences. If more than one is selected, click the arrow next to the number to expand the list. Use **X** next to an item to remove it, or **Clear all** to clear the selection. ![Audience targeting block with selected audiences](https://doc.ibexa.co/projects/userguide/en/6.0/personalization/img/audience_targeting_selected.png)
4. Click **Add** to confirm.
5. To add more variants, click **Add** and repeat the previous steps.
6. Optionally, under **Fallback content**, click **Select content** to choose content for visitors who don't match a variant. Fallback content is then visible to all other audiences.
7. Click **Save and close**. ![Audience targeting block - selecting content and audience](https://doc.ibexa.co/projects/userguide/en/6.0/personalization/img/audience_targeting_block.png)

## Preview the page for an audience

To preview the page for a specific audience, click **Visibility** in the Page Builder top bar and select **Defined**. Choose an audience from the list, or use the search bar and **Group** filter to find one. To return to the default view, select **Anonymous user (Default)**. Click **Save and close** to apply the preview, or **Discard** to leave without applying it.

![Previewing a page for a given audience](https://doc.ibexa.co/projects/userguide/en/6.0/personalization/img/visibility_page_builder.png)

## Permissions

The block selects the first rule whose audiences match the visitor. It checks content permissions only after selecting the rule. If the visitor cannot access the selected content, the block renders empty. It does not try the next matching rule or show fallback content.

## Fallback content

Fallback content is rendered only if none of the rules match the visitor's audiences.

You can find the fallback selector at the bottom of the configuration screen.

![Fallback content settings](https://doc.ibexa.co/projects/userguide/en/6.0/personalization/img/fallback_content.png)

Fallback content is optional. If you don't select it, the block appears empty to visitors who don't match a variant.
