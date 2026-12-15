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
