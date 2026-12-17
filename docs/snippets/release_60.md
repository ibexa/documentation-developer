[[% if version is not defined %]]
    [[% set version = '' %]]
[[% endif %]]

[[% if version != 'v6.0.0' %]]
    To update your application, see the [update instructions](https://doc.ibexa.co/en/6.0/update_and_migration/from_6.0/update_from_6.0/#[[= version_to_anchor(version) =]]).
[[% endif %]]
