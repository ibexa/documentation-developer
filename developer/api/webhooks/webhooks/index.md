# Webhooks

Webhooks push repository events to external systems as signed HTTP requests.

Webhooks let Cohesivo notify external systems about changes in the repository as soon as they happen. When an editor publishes, moves, hides, or deletes content, Cohesivo sends an HTTP `POST` request with a signed JSON payload to every webhook subscribed to that event.

Administrators manage webhooks in the back office or through the REST API. For each webhook, they select the events to subscribe to and can narrow them down to specific content types, sections, or subtrees.

Deliveries are processed asynchronously, retried on failure, and recorded in a delivery log, so that you can inspect, test, and re-send them at any time.

## Getting started

- [Webhooks product guide](../webhooks_guide/index.md): The Webhooks product guide provides a full description of the features and benefits that this module brings to the clients.
- [Configure webhooks](../configure_webhooks/index.md): Install and configure webhooks, including the signing secret encryption key, the delivery transport, retries, and delivery log retention.
- [Policies](../../../permissions/policies/index.md#webhooks): Learn about the available Webhook policies
- [Work with webhooks](../../../../user/webhooks/work_with_webhooks/index.md): Learn how to manage webhooks in the back office.

## Development

- [Webhook payload reference](../webhook_payload_reference/index.md): Structure of webhook requests, available event types, and how to verify webhook signatures in the receiving application.
- [Webhooks API](../webhooks_api/index.md): Manage webhooks and their delivery log with the PHP API and the REST API.
- [REST API Reference](https://doc.ibexa.co/en/6.0/api/rest_api/rest_api_reference/rest_api_reference.html#tag/Webhooks): See the available endpoints for Webhooks
- [Extend webhooks](../extend_webhooks/index.md): Add custom webhook event types and control the data included in webhook payloads.
