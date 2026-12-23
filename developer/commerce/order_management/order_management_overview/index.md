# Order management overview

The Order management component covers creating orders and managing their lifecycle.

Packages: Commerce SDK

The Order management component enables users to search for orders and filter search results. Depending on their role, users can also track the status of their orders, review order details, and cancel orders.

From the development perspective, the component enables customization of the order management workflow and integration with external systems to exchange order information.

The component exposes the following:

- [PHP API](../order_management_api/index.md) that allows for managing orders
- [REST API](https://doc.ibexa.co/en/6.0/api/rest_api/rest_api_reference/rest_api_reference.html#tag/Orders) that helps get order information over HTTP

## Order management service

The Order management package provides the `Ibexa\Contracts\OrderManagement\OrderServiceInterface` service, which is the entrypoint for calling the [backend API](../order_management_api/index.md).
