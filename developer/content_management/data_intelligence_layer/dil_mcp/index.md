# DIL MCP server

Use the Data Intelligence Layer MCP server to let AI agents read content metrics and reports, such as freshness, field completeness, and translation coverage.

The Data Intelligence Layer comes with a built-in MCP server helping AI agents to fetch metrics and use them to provide content improvement suggestions or take actions.

## MCP server configuration

You can check the service existence with the following command:

```bash
php bin/console debug:container ibexa.mcp.server.default.data_intelligence_layer
```

You can check the route existence with the following command:

```bash
php bin/console debug:router ibexa.mcp.data_intelligence_layer
```

This MCP server needs to be associated to some SiteAccesses and allowed to be accessed from some hosts. For details, see [Data Intelligence Layer configuration](../dil_config/index.md#mcp-server-configuration).

You can list its tools and SiteAccesses with the following command:

```bash
php bin/console ibexa:debug:mcp-tools --server=data_intelligence_layer
```

## MCP server test

You can use the MCP server from an agent CLI command. Like in the [Work with MCP servers example](../../../ai/mcp/mcp_usage/index.md#add-mcp-server-to-agent-cli), you can use an installer script to ease JWT token acquisition:

```bash
#!/bin/bash
set -e

# Adapt to your test case
baseUrl='http://localhost'
serverUrl="$baseUrl/admin/mcp/data-intelligence"
serverName='data-intelligence'
username='ibexa-example'
password='Ibexa-3xample'
agentCli='copilot'
#agentCli='claude'

jwtToken=$(curl -s -X 'POST' \
  "$baseUrl/api/ibexa/v2/user/token/jwt" \
  -H 'Content-Type: application/vnd.ibexa.api.JWTInput+json' \
  -H 'Accept: application/vnd.ibexa.api.JWT+json' \
  -d "{
        \"JWTInput\": {
          \"_media-type\": \"application/vnd.ibexa.api.JWTInput+json\",
          \"username\": \"$username\",
          \"password\": \"$password\"
        }
      }" | jq -r .JWT.token)

if [[ -n $($agentCli mcp list | grep -E "(^| )$serverName\W") ]]
then
  $agentCli mcp remove "$serverName"
fi

$agentCli mcp add --transport http \
  "$serverName" "$serverUrl" \
  --header "Authorization: Bearer $jwtToken"
```

Notice the `admin` in the MCP server URL: this local test example uses the default [`URIElement: 1` SiteAccess matching](../../../multisite/siteaccess/siteaccess_matching/index.md#urielement).

### Prompt examples

The following chat sample shows the kind of questions an agent can answer with the MCP server:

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

❯ And what about English completeness?

  Called data-intelligence

⏺ 6 of the 120 tracked items are incomplete.

  ┌──────────────────────┬──────────────────┬─────────────────────┬──────────────────────────────────────┐
  │     Content type     │      Items       │    Completeness     │            Missing fields            │
  ├──────────────────────┼──────────────────┼─────────────────────┼──────────────────────────────────────┤
  │ my_1st_content_type  │ 123, 135, 147    │ 25% (1 of 4 fields) │ Short name, Short description, Image │
  ├──────────────────────┼──────────────────┼─────────────────────┼──────────────────────────────────────┤
  │ my_2nd_content_type  │ 234, 246, 258    │ 50% (2 of 4 fields) │ Intro, Outro                         │
  └──────────────────────┴──────────────────┴─────────────────────┴──────────────────────────────────────┘

  I can draft suggestions for the missing text fields such as Short name, Short description, Intro, and Outro.

❯ How is the French translation covered?

  Called data-intelligence

⏺ French has 90% coverage: 108 tracked items have a French translation.
  12 tracked items have no French translation yet.

  ┌──────────────────────┬────────┐
  │                      │ fre-FR │
  ├──────────────────────┼────────┤
  │ Items needing French │ 120    │
  ├──────────────────────┼────────┤
  │ Translated           │ 108    │
  ├──────────────────────┼────────┤
  │ Out of date          │   0    │
  ├──────────────────────┼────────┤
  │ Missing              │  12    │
  ├──────────────────────┼────────┤
  │ Backlog rows         │  12    │
  ├──────────────────────┼────────┤
  │ Coverage ratio       │ 0.9    │
  └──────────────────────┴────────┘

  - Items needing French counts all content that should exist in French, meaning every item whose main language is something else.
  - Translated is the part of that which already has a French version.
  - Out of date is a subset of Translated: items whose French version exists, but whose source has been edited since.
  - Missing is the rest.

❯ Pick me one random item with missing French translation, prioritizing an article.
```

The format of the agent's answers may vary a lot, even in the same session, depending on context.

"I can draft suggestions for" can actually be done by editing the content item with the right MCP tools, like `create_content_draft`, on another MCP server. See [Built-in tools](../../../ai/mcp/mcp_config/index.md#built-in-tools) for details.
