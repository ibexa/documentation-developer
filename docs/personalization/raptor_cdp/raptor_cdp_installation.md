---
description: Installation of standalone Raptor CDP package.
edition: experience
---

# Install [[= product_name_cdp =]]

There are three steps required to install [[= product_name_cdp =]].
First, you need to register your [[= product_name_cdp =]] account, then you can download a CDP package and update the configuration.

## Register in [[= product_name_cdp =]] dashboard

If you decide to acquire [[= product_name_cdp =]], contact your sales representative to receive a registration link to [[= product_name_cdp =]].
After registration, you get access to a separate instance where you can find data required for configuring, activating, and using this feature.

## Install package

[[= product_name_cdp =]] comes in an additional package that is opt-in and needs to be downloaded separately.

To download it run:

```bash
composer require ibexa/cdp
```

Symfony Flex installs and activates the package.
After an installation process is finished, go to `config/packages/security.yaml` and uncomment `ibexa_cdp` rule.

```yaml
security:
    firewalls:
        # ...
        ibexa_cdp:
            request_matcher: Ibexa\Cdp\Security\RequestMatcher
            custom_authenticators:
                - 'Ibexa\Cdp\Security\CdpRequestAuthenticator'
            stateless: true
```

Now, you can configure [[= product_name_cdp =]].
Go to [the activation documentation](raptor_cdp_activation/raptor_cdp_activation.md) and follow the steps.
