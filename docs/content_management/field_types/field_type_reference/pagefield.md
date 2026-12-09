# Landing Page field type

The Landing Page field type represents a page with a layout consisting of multiple zones.
Each zone can in turn contain blocks.

| Name         | Field type identifier |
|--------------|-----------------------|
| Landing Page | `ibexa_landing_page`  |

## Field value

The field value is an object holding the serialized page structure: the layout identifier, the zones of that layout, and the blocks placed in each zone.
Its exact shape depends on the layout and on the [page blocks](page_blocks.md) used.

Pages are normally built with Page Builder rather than assembled by hand.

!!! caution "Page Builder"

    If you create content type with both `ibexa_landing_page` and `ibexa_user` field types, you aren't redirected to Page Builder after selecting `Edit` or `Create`.
    This is caused by `ibexa_user` field type which requires separate handling.
    You're redirected to the standard back office edit or create mode.

## Headless rendering

The front-end has to fetch the page data and render the zones and blocks by itself.
The front-end can provide a URL that communicates with the Page Builder and displays a preview in it.
See [Headless front-end preview in Page Builder](headless_page_builder.md) for more information.
