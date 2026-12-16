[[% if version is not defined %]]
    [[% set version = '' %]]
[[% endif %]]

To learn more about all the included changes, see the full release change logs:

- [[[= product_name =]] [[= version =]]](https://github.com/ibexa/cohesivo/releases/tag/[[= version =]])
- [[[= product_name =]] Commerce SDK [[= version =]]](https://github.com/ibexa/cohesivo-commerce-sdk/releases/tag/[[= version =]])

[[% if version != 'v5.0.0' %]]
    To update your application, see the [update instructions](https://doc.ibexa.co/en/6.0/update_and_migration/from_6.0/update_from_6.0/#[[= version_to_anchor(version) =]]).
[[% endif %]]
