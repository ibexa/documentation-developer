# Configure MCP Servers

Configure an MCP server that exposes built-in and custom tools, prompts, and resources.

With Cohesivo's MCP Servers feature, you can expose [MCP servers](../mcp_guide/index.md) to external AI agents.

MCP Servers feature comes with [built-in tools](#built-in-tools) but doesn't come with a default configuration. You have to create your own MCP servers by providing [their configuration](#mcp-server-configuration) and [enable JWT authentication for them](#jwt-mcp-firewall).

## Configure authentication

### JWT MCP firewall

AI agents use JWT authentication against Cohesivo's MCP servers.

In `config/packages/lexik_jwt_authentication.yaml`, [enable the `authorization_header` token extractor](../../../infrastructure_and_maintenance/security/development_security/index.md#jwt-authentication) to allow the use of JWT token bearer in `Authorization` header.

In `config/packages/security.yaml`, make the following changes:

- Uncomment the `ibexa_jwt_rest` firewall to enable requesting JWT tokens and to use them through REST.
- Optionally uncomment the `ibexa_jwt_graphql` firewall to enable requesting JWT tokens through [GraphQL](../../../api/graphql/graphql/index.md).
- Add the `ibexa_jwt_mcp` firewall to allow the use of JWT authentication against MCP servers.

```yaml
security:
    firewalls:
        # …
        ibexa_jwt_mcp:
            request_matcher: Ibexa\Mcp\Security\McpRequestMatcher
            user_checker: Ibexa\Core\MVC\Symfony\Security\UserChecker
            provider: ibexa
            stateless: true
            jwt: ~
```

> **Note: Authentication for the APIs**
>
> You don't need to activate JWT authentication for the REST or GraphQL API.
>
> For sample JWT token requests, see [REST JWT authentication](../../../api/rest_api/rest_api_authentication/index.md#jwt-authentication), [GraphQL JWT authentication](../../../api/graphql/graphql/index.md#jwt-authentication) and [cURL test of MCP server](../mcp_usage/index.md#perform-curl-test).

### Repository user

The AI agents authenticate against the MCP server with a JWT token generated for a specific repository user account.

This repository user can be:

- an individual user account (for example, of an editor or administrator)
- a dedicated account created specifically for AI integrations

The repository user can generate a JWT token with their own account, or a secondary dedicated account, and pass the token to the MCP client. A gateway could use a dedicated shared repository user to generate a JWT token and establish the connection.

## MCP server configuration

You define MCP servers within a repository configuration and then assign those servers to specific SiteAccess scopes.

```yaml
ibexa:
    repositories:
        <repository_identifier>:
            mcp:
                <server_identifier>:
                    path: <server_route_path>
                    enabled: true
                    # Server options…
                    discovery_cache: <cache_pool_service>
                    session:
                        type: <psr16|file>
                        # Session options…
                    allowed_hosts:
                        - '<domain_name>'
    system:
        <siteaccess_scope>:
            mcp:
                servers:
                    - <server_identifier>
```

Servers are automatically registered as services with an ID following the pattern `ibexa.mcp.server.<repository_identifier>.<server_identifier>`. You can list all defined servers by running the following command:

```bash
php bin/console debug:container ibexa.mcp.server
```

Routes are built automatically from MCP server `path` configs. Those routes are identified as `ibexa.mcp.<server_identifier>`. You can list them by running the following command:

```bash
php bin/console debug:router --siteaccess=<siteaccess> ibexa.mcp`
```

### Built-in MCP servers

Some MCP servers are already defined on default installation.

- `data_intelligence_layer` (`/mcp/data-intelligence`) - The [Data Intelligence Layer](../../../content_management/data_intelligence_layer/data_intelligence_layer/index.md) MCP server is bundled with tool sets from `Ibexa\Bundle\DataIntelligenceLayer\Mcp\` namespace and expose metrics about content to AI agent. It's enabled by default but not assigned to any SiteAccess and not allowing other hosts than local. For more information, see [DIL MCP server configuration](../../../content_management/data_intelligence_layer/dil_config/index.md#mcp-server-configuration).

### MCP server options

| Option                                                                                                          | Type    | Required | Default                                         | Description                                                      |
| --------------------------------------------------------------------------------------------------------------- | ------- | -------- | ----------------------------------------------- | ---------------------------------------------------------------- |
| `path`                                                                                                          | string  | Yes      |                                                 | MCP server endpoint path (appended to SiteAccess-aware base URL) |
| `enabled`                                                                                                       | boolean | No       | `false`                                         | Server state: decides whether it is enabled or disabled          |
| `version`                                                                                                       | string  | No       | `1.0.0`                                         | MCP server version                                               |
| [`description`](https://modelcontextprotocol.io/specification/2025-11-25/schema#implementation-description)     | string  | No       | `null`                                          | Server implementation description                                |
| [`instructions`](https://modelcontextprotocol.io/specification/2025-11-25/schema#initializeresult-instructions) | string  | No       | `null`                                          | Prompt-like instructions provided to the AI agent                |
| [`tools`](#tool-configuration)                                                                                  | array   | No       | `[]`                                            | List of tool classes                                             |
| [`discovery_cache`](#discovery-cache)                                                                           | string  | Yes      |                                                 | PSR-6 or PSR-16 cache pool service identifier                    |
| [`session`](#session-storage)                                                                                   | object  | No       | `{ type: psr16,` `service: ibexa.cache_pool }`  | Session storage configuration                                    |
| [`allowed_hosts`](#allowed-hosts)                                                                               | array   | No       | `[` `'localhost',` `'127.0.0.1',` `'[::1]'` `]` | Accepted `Host` headers                                          |

> **Note: New servers are disabled by default**
>
> After you define a server, it remains disabled until you explicitly enable it.

### Tool configuration

The main capabilities of an MCP server are called [tools](https://modelcontextprotocol.io/specification/2025-11-25/server/tools). They are the actions that an AI agent can invoke on the system.

> **Note: MCP server design best practices**
>
> Avoid creating MCP servers with large tool sets. Too many tools make it more difficult for the AI agent to select the appropriate action. Instead, create multiple MCP servers with specific sets of tools dedicated to specific contexts or use cases. When designing MCP servers, focus on the needs and tasks of the human user who actually interacts with the AI agent rather than exploring every technical capability.

There are two ways to associate tools with a server:

- By listing PHP classes (FQCNs) in the server's configuration `tools`. All tools marked with the `McpTool` attribute in those classes are automatically associated with the server (for example, for [built-in](#built-in-tools) or third party tools).
- By using the `servers` argument in [`McpTool` attribute](../mcp_usage/index.md#tools) to explicitly associate a specific tool with MCP servers.

#### Built-in tools

MCP Servers feature comes with the following **experimental** built-in tools:

- `Ibexa\Mcp\Tool\Content\ContentTools`
  - `get_content_info` - gets version-independent metadata of a content item
  - `get_content_version_info` - gets metadata of a specific version of a content item (current by default)
  - `get_content` - gets a content item with its metadata, a version and the field values of that version
  - `create_content` - creates an unpublished draft
  - `create_content_draft` - creates a new draft from the published or archived version
  - `update_content` - sets field values on a draft, in the draft's initial language (unless `initialLanguageCode` is given)
  - `publish_version` - publishes a draft
- `Ibexa\Mcp\Tool\ContentType\ContentTypeGroupTools`
  - `list_content_type_groups` - lists content type groups
- `Ibexa\Mcp\Tool\ContentType\ContentTypeTools`
  - `get_content_type` - gets a published content type by its ID or identifier
  - `list_content_types` - lists published content types with their field definitions, paginated
  - `create_content_type` - creates a draft for a new content type
- `Ibexa\Mcp\Tool\ContentType\ContentTypeDraftTools`
  - `create_content_type_draft` - creates a draft for an existing content type
  - `get_content_type_draft` - gets a content type draft by content type ID
  - `publish_content_type_draft` - publishes a content type draft by content type ID and returns the published content type
- `Ibexa\Mcp\Tool\ContentType\FieldDefinitionTools`
  - `create_field_definition` - adds a field definition to a content type draft
  - `update_field_definition` - updates a field definition in a content type draft
  - `remove_field_definition` - removes a field definition from a content type draft
  - `list_field_types` - lists available field types with identifiers, empty value structure, settings, and validator configuration
- `Ibexa\Mcp\Tool\Language\LanguageTools`
  - `get_language` - gets a language by its language code, together with information whether it is enabled
  - `get_default_language_code` - gets the first configured language of the current SiteAccess
  - `list_languages` - lists all languages in the repository, with the current SiteAccess languages first, together with information whether each is enabled, paginated
  - `list_non_translated_content_ids` - lists IDs of content which have missing translations for a given language code
- `Ibexa\Mcp\Tool\Location\LocationTools`
  - `get_root_location` - gets the root location of the content tree of a SiteAccess (current if no SiteAccess name is given)
  - `list_locations` - lists direct children of a parent location, and/or locations that match a pattern, paginated
  - `add_location` - adds a new location to a content item, under a given parent location
  - `swap_locations` - swaps content items between two locations
- `Ibexa\Mcp\Tool\RichText\RichTextTools`
  - `convert_to_richtext_xml` - converts plain text, HTML fragments or complete DocBook / XHTML5 edit documents into the DocBook XML stored in RichText fields
- `Ibexa\Mcp\Tool\SeoTools`
  - `list_non_seo_content_ids` - lists IDs of content items of a given content type that have no SEO meta title, paginated. You can use it to identify content that needs SEO attention
- `Ibexa\Mcp\Tool\User\UserGroupTools`
  - `list_user_groups` - lists user groups, paginated
- `Ibexa\Mcp\Tool\User\UserTools`
  - `list_users` - lists user accounts, paginated
  - `get_user` - gets one user account by `id` or `login`

The following tools are included with their respective packages, [Brand context](../../../multisite/brand_context/brand_context_guide/index.md), [Data Intelligence Layer](../../../content_management/data_intelligence_layer/data_intelligence_layer/index.md), [Page Builder](../../../content_management/pages/pages/index.md), [Product Catalog](../../../product_catalog/product_catalog/index.md), [Taxonomy](../../../content_management/taxonomy/taxonomy/index.md), and [Workflow](../../../content_management/workflow/workflow/index.md):

- `Ibexa\SiteContext\Mcp\Tool\BrandContextTools`
  - `list_brand_contexts` - lists the brand contexts that the current user can view, with the SiteAccesses assigned to them, paginated and sorted by identifier
  - `get_brand_context` - gets a brand context with its SiteAccesses and attribute values
- `Ibexa\Bundle\DataIntelligenceLayer\Mcp\MetricDiscoveryTools`
  - `dil_discover_metrics` - lists the available content metrics, with what each one measures and the identifiers of its reports, and all the available reports with their parameter schemas
- `Ibexa\Bundle\DataIntelligenceLayer\Mcp\MetricReaderTools`
  - `dil_get_metric` - gets the pre-computed value of one metric for a content item (`null` if not computed yet)
  - `dil_list_entity_metrics` - lists all the pre-computed metric values of a content item
- `Ibexa\Bundle\DataIntelligenceLayer\Mcp\ReportTools`
  - `dil_run_report` - runs a report by its identifier (as listed by `dil_discover_metrics`), for example to filter or compare metrics across content items
- `Ibexa\PageBuilder\Tool\PageStructureTools`
  - `get_page_builder_structure` - lists the available layouts and block types
- `Ibexa\ProductCatalog\Mcp\Tool\Catalog\CatalogTools`
  - `list_catalogs` - lists the catalogs
  - `create_catalog` - creates a new catalog draft
  - `publish_catalog` - publishes a catalog
- `Ibexa\ProductCatalog\Mcp\Tool\Product\ProductTools`
  - `list_products` - lists base products and products without variants (variants aren't listed), can be filtered by categories
  - `get_product` - gets a product by code
  - `update_product` - updates a product
- `Ibexa\ProductCatalog\Mcp\Tool\Product\ProductAvailabilityTools`
  - `set_product_availability` - sets the availability and stock of products without variants and of variants
- `Ibexa\ProductCatalog\Mcp\Tool\ProductCategory\ProductCategoryTools`
  - `list_product_categories` - lists the product categories
- `Ibexa\ProductCatalog\Mcp\Tool\Product\ProductPriceTools`
  - `set_product_price` - creates or updates a price for a product
- `Ibexa\Taxonomy\Mcp\Tool\TaxonomyTools`
  - `list_taxonomies` - lists the taxonomies
  - `list_taxonomy_entries` - lists entries of a taxonomy, paginated and ordered by entry ID
  - `assign_to_taxonomy_entry` - assigns up to 100 content items to a taxonomy entry
  - `list_taxonomy_entry_content` - lists the content items assigned to a taxonomy entry
  - `unassign_from_taxonomy_entry` - removes the assignment of content items to a taxonomy entry
- `Ibexa\Workflow\Mcp\Tool\WorkflowTools`
  - `list_workflows` - lists the editorial workflows
  - `get_content_workflow_status` - gets the workflow status of a content version
  - `apply_workflow_transition` - applies a workflow transition to a content version

```yaml
            mcp:
                <server_identifier>:
                    path: <server_route_path>
                    enabled: true
                    tools:
                        - Ibexa\Mcp\Tool\TranslationTools
                        - Ibexa\Mcp\Tool\SeoTools
                        - Ibexa\Workflow\Mcp\Tool\WorkflowTools
                    # …
```

> **Caution: Experimental tools**
>
> The built-in tools are experimental and may change in future releases. They are provided as examples of how to implement tools and how to configure them in an MCP server. As-is, they may not cover all your needs or may not be practical to all AI agents. If you use them, be prepared to update your MCP server configuration and tool usage when upgrading to a new version of Cohesivo.
>
> See how to build your own tools in [Work with MCP servers](../mcp_usage/index.md).

### Discovery cache

Discovery is cached to avoid scanning for capabilities on every request. You must provide a PSR-6 or PSR-16 cache pool for this caching.

For example, you could set up a dedicated Redis/Valkey:

```yaml
                    discovery_cache: cache.redis.mcp
```

For a production cluster, it's recommended to use a Redis/Valkey cache pool so the cache can be shared by all nodes.

Clear the cache pool after making changes:

```bash
php bin/console cache:pool:clear cache.redis.mcp
```

> **Tip: Tip**
>
> Use `ibexa.cache_pool` as service identifier to have the default [cache service](../../../infrastructure_and_maintenance/cache/persistence_cache/index.md#cache-service).

It can be set to `null` to disable caching to ease development, which isn't recommended for production environment.

See another example of configuration in [Work with MCP servers](../mcp_usage/index.md#configure-mcp-server).

### Session storage

MCP servers store session data in their own way.

#### Options

| Option      | Type    | Default            | Description                                                    |
| ----------- | ------- | ------------------ | -------------------------------------------------------------- |
| `type`      | enum    | `psr16`            | Session store type: [`psr16`](#psr-16) or [`file`](#file)      |
| `service`   | string  | `ibexa.cache_pool` | PSR-16 or PSR-6 cache service ID for the `psr16` session store |
| `prefix`    | string  | `mcp_`             | Key prefix for the `psr16` session store                       |
| `directory` | string  | `null`             | Directory path for the `file` session store                    |
| `ttl`       | integer | `3600`             | Session TTL in seconds                                         |

In production, it’s recommended to use [`psr16`](#psr-16) with Redis/Valkey, like with [regular sessions](../../../infrastructure_and_maintenance/clustering/clustering/index.md#shared-sessions).

#### PSR-16

Sessions are stored with a PSR-16 or PSR-6 compatible cache implementation. It requires that a `service` option points to a valid cache service ID. Optionally, you could use a more specific `prefix` option than the default `mcp_` to avoid key collisions with other cache usages. Such setup is suitable for production environments.

```yaml
                    session:
                        type: psr16
                        service: cache.redis.mcp
                        prefix: 'mcp_<server_identifier>_'
services:
    cache.redis.mcp:
        public: true
        class: Symfony\Component\Cache\Adapter\RedisTagAwareAdapter
        parent: cache.adapter.redis
        tags:
            -   name: cache.pool
                clearer: cache.app_clearer
                provider: 'redis://mcp.redis:6379'
                namespace: 'mcp'
```

#### File

Sessions are stored on the filesystem. This requires that you configure a directory. Such setup is suitable for development environments.

In this example, sessions are stored in the `var/cache/<environment>/mcp/sessions/` directory (for example, `var/cache/dev/mcp/session/` for the `dev` environment, and `var/cache/prod/mcp/sessions/` for the `prod` environment):

```yaml
                    session:
                        type: file
                        directory: '%kernel.cache_dir%/mcp/sessions'
```

### Allowed hosts

This parameter lists the domains, the `Host` headers, accepted by the MCP server. The port is not part of the matching. There is no wildcard character, all cases must be listed. As item, you can use a hostname, an IP, or an IPv6. IPv6 addresses must be bracketed, for example `[::1]`.

In this example, only requests from `admin.example.com` domain, `my-ddev-project.ddev.site` domain, or from 127.0.0.1 IP are accepted:

```yaml
                    allowed_hosts:
                        - 'www.example.com'
                        - 'my-ddev-project.ddev.site'
                        - '127.0.0.1'
```
