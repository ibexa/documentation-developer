---
description: TODO.
month_change: true
---

# DIL MCP server

The Data Intelligence Layer come with a built-in MCP server helping AI agents to fetch metrics and use them to provide content improvement suggestions or take actions.

## MCP server configuration

You can check the service existence with the following command:

```bash
php bin/console debug:container ibexa.mcp.server.default.data_intelligence_layer
```

You can check the route existence with the following command:

```bash
php bin/console debug:router ibexa.mcp.data_intelligence_layer
```

This MCP server need to be associated to some SiteAccesses and allowed to be accessed from some hosts.
For details, see [Data Intelligence Layer configuration](dil_config.md#mcp-server-configuration).

## MCP server test

You can use the MCP server from an agent CLI command.
Like in the [Work with MCP servers example](mcp_usage.md#add-mcp-server-to-agent-cli), you can use an installer script to ease JWT token acquisition.

```bash hl_lines="7 11 25"
[[= include_code('code_samples/mcp/mcp-ibexa-dil-installer.sh') =]]
```

Notice the `admin` in MCP server URL as default [`URIElement: 1` SiteAccess matching](siteaccess_matching.md#urielement) is used in this local test example

### Prompt examples

> How the French translation is covered?
> Pick me one random Article that need translation into French.

Chat sample:

```text
❯ How fresh is the content?

  Called data-intelligence

⏺ Your content is fresh: every tracked item scores about 0.92 out of 1 (1 = fresh, 0 = stale), so nothing needs editorial review yet.

┌──────────────────────────┬────────────────────────────────────────────┐
│ Items with a freshness   │ 120                                        │
│ score                    │                                            │
├──────────────────────────┼────────────────────────────────────────────┤
│ Score range              │ 0.92017 – 0.92508 (practically identical)  │
├──────────────────────────┼────────────────────────────────────────────┤
│ Items below 0.5          │ none                                       │
└──────────────────────────┴────────────────────────────────────────────┘

❯ And about completeness?

  Called data-intelligence

⏺ 11 of the 120 tracked items are 40% complete or less.

┌──────────────────────┬────────────────────────────────────┬─────────────────────┬────────────────────────────────────────────┐
│     Content type     │               Items                │    Completeness     │               Missing fields               │
├──────────────────────┼────────────────────────────────────┼─────────────────────┼────────────────────────────────────────────┤
```
