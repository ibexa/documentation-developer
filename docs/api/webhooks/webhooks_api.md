---
description: Manage webhooks and their delivery log with the REST API.
month_change: false
---

# Webhooks API

You can manage webhooks, browse their delivery log, send test deliveries, and re-send deliveries with the REST API.
The REST API checks the [`webhook` policies](policies.md#webhooks) of the current user.

The REST API exposes the following endpoints.
For details, including request and response schemas, see the [REST API reference](/api/rest_api/rest_api_reference/rest_api_reference.html#tag/Webhooks).

| Method | Endpoint | Description | Required policy |
|---|---|---|---|
| `GET` | `/webhooks` | List webhooks. Supports the `offset` and `limit` query parameters. | `webhook/read` |
| `POST` | `/webhooks` | Create a webhook. | `webhook/create` |
| `GET` | `/webhooks/{webhookId}` | Load a webhook. | `webhook/read` |
| `PATCH` | `/webhooks/{webhookId}` | Update a webhook. Only the properties included in the request are changed. | `webhook/update` |
| `DELETE` | `/webhooks/{webhookId}` | Delete a webhook together with its delivery log. | `webhook/delete` |
| `POST` | `/webhooks/{webhookId}/test` | Send a test delivery. Returns `202 Accepted`. | `webhook/test` |
| `GET` | `/webhooks/{webhookId}/deliveries` | List deliveries, newest first. Supports the `offset`, `limit`, and `status` query parameters. | `webhook/read` |
| `GET` | `/webhooks/{webhookId}/deliveries/{deliveryId}` | Load a delivery. | `webhook/read` |
| `POST` | `/webhooks/{webhookId}/deliveries/{deliveryId}/resend` | Re-send a delivery. Returns `202 Accepted`. | `webhook/update` |
| `GET` | `/webhook-event-types` | List the available event types, grouped. | `webhook/read` |

All endpoints are relative to the REST API prefix `/api/ibexa/v2`.
Authenticate the requests with an access token, as described in [REST API authentication](rest_api_authentication.md#use-authentication-token).

## Create webhook

To create a webhook, send a `POST` request with the `application/vnd.ibexa.api.WebhookCreate+json` content type:

``` bash
curl -X POST https://example.cohesivo.app/api/ibexa/v2/webhooks \
    -H 'Content-Type: application/vnd.ibexa.api.WebhookCreate+json' \
    -H 'Accept: application/vnd.ibexa.api.Webhook+json' \
    -H "Authorization: Bearer $ACCESS_TOKEN" \
    -d '{
        "WebhookCreate": {
            "name": "CRM integration",
            "url": "https://crm.example.com/hooks/ibexa",
            "enabled": true,
            "eventTypes": ["content.published", "content.deleted"],
            "filters": {
                "contentTypeIdentifiers": ["article"],
                "sectionIds": [1],
                "subtreePathStrings": ["/1/2/"]
            }
        }
    }'
```

`name` and `url` are required.
`enabled` defaults to `true`, and `filters` defaults to no filters.

The `201 Created` response contains the created webhook, including the plaintext signing secret in the `secret` property:

``` json
{
    "Webhook": {
        "_media-type": "application/vnd.ibexa.api.Webhook+json",
        "_href": "/api/ibexa/v2/webhooks/1",
        "id": 1,
        "name": "CRM integration",
        "url": "https://crm.example.com/hooks/ibexa",
        "secret": "4a486cdd6b0c3136f2305e3dc7fbaff06996dcc73c1f24eb7944890474731e17",
        "enabled": true,
        "eventTypes": ["content.published", "content.deleted"],
        "filters": {
            "contentTypeIdentifiers": ["article"],
            "sectionIds": [1],
            "subtreePathStrings": ["/1/2/"]
        },
        "ownerId": 14,
        "consecutiveFailures": 0,
        "disabledReason": null,
        "disabledAt": null,
        "createdAt": "2026-08-28T10:15:30+00:00",
        "modifiedAt": "2026-08-28T10:15:30+00:00"
    }
}
```

!!! caution "Store the signing secret"

    The signing secret is returned only in the response to the `POST /webhooks` request.
    No other endpoint returns it.
    If you lose it, regenerate it in the back office.

## Update webhook

To update a webhook, send a `PATCH` request with the `application/vnd.ibexa.api.WebhookUpdate+json` content type and only the properties that you want to change:

``` json
{
    "WebhookUpdate": {
        "name": "CRM integration (staging)",
        "enabled": false
    }
}
```

When you include `filters`, the whole filter set is replaced, and filter lists that you omit are cleared.
