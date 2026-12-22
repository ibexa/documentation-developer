# Commerce SDK

Use the Commerce SDK to let end-users place orders for products and perform actions related to payment and shipping.

Packages: Commerce SDK

The Commerce SDK extends Cohesivo with e-commerce capabilities. It doesn't come with Cohesivo out of the box: your administrator or development team must [install it separately](../../../developer/commerce/install_commerce_sdk/index.md). It consists of several components that you can use to create a unified and streamlined e-commerce platform. Components interact with each other, for example, to decrease stock following a sale, reduce prices when the cart reaches a certain value, or cancel shipments and payments when orders are cancelled.

The Commerce SDK complements functionalities provided by the [product catalog](../../product_catalog/products/index.md) offering, and allows you to sell products through the website. With the Commerce SDK, you can build your own storefront from a set of generic UI components, which you can then customize to cover all aspects of the e-commerce experience.

By default, the Commerce SDK is configured to follow a specific workflow and support a certain number of processing method types, for example, flat rate, free shipping methods, and offline payment methods. Contact your administrator or development team about customization options. For more information, see [Developer Documentation](../../../developer/commerce/commerce/index.md).

The following diagram includes statuses and actions that may occur on the order's way along the fulfilment path.

![Order processing workflow](https://doc.ibexa.co/projects/userguide/en/6.0/commerce/img/commerce_workflow.png "Order processing workflow")

From the end-user perspective, once it's properly configured to grant the right permissions to [user roles](../../permission_management/permissions_and_users/index.md), the Commerce SDK gives store managers control over the whole order fulfilment process, while allowing customers to monitor the progress of their transactions.

Once the order is placed, users can interact with it by working with the following back office pages:

- [Order management](../order_management/order_management/index.md): Order management module handles orders and allows managing orders in the system.
- [Payment management](../payment/payment_management/index.md): Payment management module handles payment methods and payments, and allows interacting with them in the system.
- [Shipping management](../shipping_management/shipping_management/index.md): Shipping management module handles shipping methods.
- [Discounts](../discounts/discounts/index.md): Increase conversion and attract customers by offering them products at discounted prices.
