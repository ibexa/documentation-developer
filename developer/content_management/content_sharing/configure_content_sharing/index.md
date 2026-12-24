# Configure Content sharing

Configure the Content sharing feature.

Content sharing is part of Cohesivo, so you don't need to install it. To share drafts with external users or through a public link, and to adjust how sharing works, follow these instructions.

## Security configuration

To let external users and users with a public link access shared drafts, go to `config/packages/security.yaml` and make following changes:

- uncomment following lines with `shared` user provider under the `providers` key:

```yaml
security:
    providers:
        # ...
        shared:
            id: Ibexa\Collaboration\Security\User\ShareableLinkUserProvider
```

- uncomment following lines under the `ibexa_shareable_link` key:

```yaml
security:
    # ...
    firewalls:
        ibexa_shareable_link:
            request_matcher: Ibexa\Collaboration\Security\RequestMatcher\ShareableLinkRequestMatcher
            pattern: ^/
            provider: shared
            stateless: true
            user_checker: Ibexa\Core\MVC\Symfony\Security\UserChecker
            custom_authenticators:
                - Ibexa\Collaboration\Security\Authenticator\ShareableLinkAuthenticator
```

## Collaboration settings

You can configure Content sharing per [Repository](../../../administration/configuration/repository_configuration/index.md).

Under `ibexa.repositories.<repository_name>.collaboration` [configuration key](../../../administration/configuration/configuration/index.md#configuration-files), indicate the settings for collaboration:

```yaml
ibexa:
    repositories:
        <repository_name>:
            collaboration:
                participants:
                    allowed_types:
                        - internal
                        - external
                    auto_invite: <value>
                session:
                    public_link_enabled: <value>
```

The following settings are available:

- participants:
  - `allowed_types` - defines allowed user types, values: `internal`, `external`, you can set one or both of the values
  - `auto_invite` - determines whether invitations should be sent automatically when inviting someone to a session, default value: `true`, available values: `true`, `false`
- session:
  - `public_link_enabled` - determines whether the public link is available, default value: `false`, available values: `true`, `false`

## Shareable content types

To decide which content items can be shared, configure the `ibexa/share` package. Under `ibexa.system` [configuration key](../../../administration/configuration/configuration/index.md#configuration-files), indicate the settings:

```yaml
ibexa:
    system:
        admin_group:
            share:
                content_type_groups:
                    - 'Content'
                excluded_content_types:
                    - 'tag'
                    - 'landing_page'
                    - 'product_category_tag'
```

The following setting is available:

- `content_type_groups` – defines groups of content types for which the **Share** button is displayed (it can still be disabled for specific content types within these groups by using the `excluded_content_types` setting)

In the example configuration above, the **Share** button is displayed for any content that belongs to the `Content` group, except for `tag`, `landing_page`, and `product_category_tag` content types.

You can also control which user content types can use the feature through the `ibexa.share.permission_check_context.content.user_content_type_identifiers` container parameter. It accepts an array of content type identifiers and the default value is `['editor']`.

You can now restart your application and start [working with the Content sharing feature](../../../../user/content_management/content_sharing/index.md).
