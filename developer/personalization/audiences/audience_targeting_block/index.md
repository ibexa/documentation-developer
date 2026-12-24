# Audience targeting block

Use the Audience targeting block to display content based on a visitor's audiences.

The Audience targeting block is a [Page Builder](../../../content_management/pages/page_builder_guide/index.md) block that displays a content variant based on the [audiences](../audiences/index.md) a visitor belongs to.

[Audience targeting block](https://doc.ibexa.co/en/6.0/personalization/audiences/img/audience_targeting_block.png)

## Multi-audience configuration

The Audience targeting block lets you assign multiple audiences to a single content item in one configuration pass.

Each variation in the block is configured with:

- one or more audiences
- the content item to display when a visitor matches

If a visitor belongs to multiple audiences, the first matching variant in the configured order is used. Each variant targets specific audiences. An audience group selected for one variant cannot be selected for another, so its rules aren't overwritten.

## Configure Audience targeting block

To configure an Audience targeting block:

1. In the **Properties** tab, under **Content matching priority rules**, click **Select content**, choose the content item or items, and confirm your selection. The selected content is listed with its name, type, and size. Hover over its name to see a preview.
2. Click **Select audience** next to the content. The selection window lists audience groups under **Results**, with the number of audiences in each group. ![Select audience](https://doc.ibexa.co/en/6.0/personalization/audiences/img/select_audience.png)
3. Select one or more groups or individual audiences. The selection banner shows the selected groups or audiences. If more than one is selected, click the arrow next to the number to expand the list. Use **X** next to an item to remove it, or **Clear all** to clear the selection.
4. Click **Add** to confirm.
5. To add more variants, click **Add** and repeat the previous steps.
6. Optionally, under **Fallback content**, click **Select content** to choose content for visitors who don't match a variant. Fallback content is then visible to all other audiences.
7. Click **Save and close**.

![Audience targeting block - selecting content and audience](https://doc.ibexa.co/en/6.0/personalization/audiences/img/audience_targeting_block.png)

## Permissions

Variant selection is based on audiences only. The system picks the first variant whose audiences match the visitor and doesn't evaluate the remaining variants.

Permissions are checked only after a variant is selected, when the system loads its content item. If the visitor cannot access that content:

- the block renders empty
- the next matching variant isn't tried
- the [fallback content](#fallback-content) isn't displayed

When you configure the block, make sure that all visitors who can match a variant's audiences have permission to read the content item assigned to that variant.

## Fallback content

Fallback content is rendered when the visitor doesn't belong to any of the configured audiences.

> **Caution: Caution**
>
> Fallback content isn't used when a visitor matches a variant but cannot access its content. In that case, the block renders empty.

You can find the fallback selector at the bottom of the configuration screen. If fallback content is not selected, as it's optional, the block appears empty to all other audiences.

![Audience targeting block - fallback content](https://doc.ibexa.co/en/6.0/personalization/audiences/img/fallback_content.png)
