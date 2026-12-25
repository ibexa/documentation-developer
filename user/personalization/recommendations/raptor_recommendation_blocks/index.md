# Recommendation block reference

Recommendation Page Builder blocks - Raptor integration.

The [Raptor](https://raptorservices.com/en) integration add-on introduces a set of recommendation blocks. These blocks are available in [Page Builder](../../../content_management/create_edit_pages/index.md#page-builder-interface) and can be configured to control their behavior and output.

![Recommendation blocks](https://doc.ibexa.co/projects/userguide/en/6.0/personalization/img/recommendation_blocks.png)

Each recommendation block corresponds to a specific Raptor module. You can configure it in the [Raptor Control Panel](https://controlpanel.raptorsmartadvisor.com/) where parameters and settings can be modified.

![Raptor module](https://doc.ibexa.co/projects/userguide/en/6.0/personalization/img/raptor_module.png)

In Page Builder, only the required parameters for each block can be configured. Additional, optional settings are available through the **Go to advanced settings in Raptor** link. It redirects to the respective module configuration in the Raptor Control Panel, where these settings can be adjusted and saved.

![Advanced settings](https://doc.ibexa.co/projects/userguide/en/6.0/personalization/img/advanced_settings.png)

Raptor recommendations can be added to a landing page by using blocks that belong to the following categories:

## Recommended content

The following blocks can be used to present content recommendations:

| Block                                                                   | Description                                                                                                                                     |
| ----------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------- |
| [Content others also viewed](#content-others-also-viewed-block)         | Displays content viewed by other users with similar behavior.                                                                                   |
| [Popular content](#popular-content-block)                               | Highlights the most frequently viewed content.                                                                                                  |
| [Content for you](#content-for-you-block)                               | Provides personalized content recommendations based on user behavior and preferences.                                                           |
| [Personalized content feed](#personalized-content-feed-block)           | Sorts merchandising content by personal preferences and popularity.                                                                             |
| [Recently viewed content](#recently-viewed-content-block)               | Compiles either a chronological list of content users recently interacted with or a list of the content they interact with most while browsing. |
| [Content for a product category](#content-for-a-product-category-block) | Displays content frequently viewed together with items from the same category.                                                                  |

### Content others also viewed block

Highlights content viewed by other users with similar behavior. It is usually used on a content page and returns content that is often viewed together with the current content. It increases customer engagement by helping users find related content.

This block uses the [GetSimilarContentWeb](https://controlpanel.raptorsmartadvisor.com/pc/customer/tnt/product/web/module/GetSimilarContentWeb) Raptor recommendation strategy.

On the **Properties** tab, set values in the following fields:

- **Name** – Enter a name for the page block.
- **Name displayed on page (optional)** - Enter a name for the block to be displayed on the page.
- **Select content for recommendations** - Select content to be used for recommendations. This content is used as the basis for recommendations, allowing Raptor to suggest similar or related items.
- **Recommendations limit** - Set the number of recommendations to be displayed. Default = 4.

### Popular content block

Highlights the most trending or popular content that is most frequently viewed by users across the website. It helps identify popular and relevant content items.

This block uses the [GetPopularContentWeb](https://controlpanel.raptorsmartadvisor.com/pc/customer/tnt/product/web/module/GetPopularContentWeb) Raptor recommendation strategy.

On the **Properties** tab, set values in the following fields:

- **Name** – Enter a name for the page block.
- **Name displayed on page (optional)** - Enter a name for the block to be displayed on the page.
- **Recommendations limit** - Set the number of recommendations to be displayed. Default = 4.

### Content for you block

Generates complementary, personalized content tailored to each user based on their behavior and preferences. Increases relevance and engagement through personalized suggestions.

This block uses the [GetUserContentRecommendationsWeb](https://controlpanel.raptorsmartadvisor.com/pc/customer/tnt/product/web/module/GetUserContentRecommendationsWeb) Raptor recommendation strategy.

On the **Properties** tab, set values in the following fields:

- **Name** – Enter a name for the page block.
- **Name displayed on page (optional)** - Enter a name for the block to be displayed on the page.
- **Recommendations limit** - Set the number of recommendations to be displayed. Default = 4.

### Personalized content feed block

Uses merchandising content and sorts it by personal preferences and popularity. Gives better control over recommendations while keeping content relevant to each customer.

This block uses the [GetMerchandisingContentWeb](https://controlpanel.raptorsmartadvisor.com/pc/customer/tnt/product/web/module/GetMerchandisingContentWeb) Raptor recommendation strategy.

On the **Properties** tab, set values in the following fields:

- **Name** – Enter a name for the page block.
- **Name displayed on page (optional)** - Enter a name for the block to be displayed on the page.
- **FeedID** - Enter an identifier of the Feed.
- **Recommendations limit** - Set the number of recommendations to be displayed. Default = 4.

### Recently viewed content block

Compiles either a chronological list of content users recently interacted with or a list of the content they interact with most while browsing your site.

This block uses the [GetUserContentHistoryWeb](https://controlpanel.raptorsmartadvisor.com/pc/customer/tnt/product/web/module/GetUserContentHistoryWeb) Raptor recommendation strategy.

On the **Properties** tab, set values in the following fields:

- **Name** – Enter a name for the page block.
- **Name displayed on page (optional)** - Enter a name for the block to be displayed on the page.
- **Recommendations limit** - Set the number of recommendations to be displayed. Default = 4.

### Content for a product category block

Shows content that is often viewed together with items in the same category. Helps users discover related content.

This block uses the [GetContentBasedOnProductCategoryWeb](https://controlpanel.raptorsmartadvisor.com/pc/customer/tnt/product/web/module/GetContentBasedOnProductCategoryWeb) Raptor recommendation strategy.

On the **Properties** tab, set values in the following fields:

- **Name** – Enter a name for the page block.
- **Name displayed on page (optional)** - Enter a name for the block to be displayed on the page.
- **Product category** - Select a product category.
- **Recommendations limit** - Set the number of recommendations to be displayed. Default = 4.

## Recommended products

The following blocks can be used to display product suggestions based on visitors’ browsing history:

| Block                                                               | Description                                                                                                       |
| ------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------- |
| [Personalized product feed](#personalized-product-feed-block)       | Sorts Customized Feeds items using preferences, popularity, and trends.                                           |
| [Popular products in category](#popular-products-in-category-block) | Highlights products that are most popular in the category.                                                        |
| [Popular products](#popular-products-block)                         | Presents trending and highly popular products.                                                                    |
| [Products others also viewed](#products-others-also-viewed-block)   | Shows products also viewed by other customers.                                                                    |
| [Products related to content](#products-related-to-content-block)   | Generates a list of complementary and relevant products that customers often view alongside a given content item. |

### Personalized product feed block

Uses items from Customized Feeds and sorts them based on user preferences, popularity, and current trends. Helps customers discover more relevant content and enhances the overall customer experience.

This block uses the [GetMerchandisingItemsWeb](https://controlpanel.raptorsmartadvisor.com/pc/customer/tnt/product/web/module/GetMerchandisingItemsWeb) Raptor recommendation strategy.

On the **Properties** tab, set values in the following fields:

- **Name** – Enter a name for the page block.
- **Name displayed on page (optional)** - Enter a name for the block to be displayed on the page.
- **FeedID** - Enter an identifier of the Feed.
- **Recommendations limit** - Set the number of recommendations to be displayed. Default = 4.

### Popular products in category block

Displays the most popular products within a selected category. Its behavior is defined by the interaction type and aggregation period. Helps identify the most popular items within a specific category.

This block uses the [GetPopularItemsInCategoryWeb](https://controlpanel.raptorsmartadvisor.com/pc/customer/tnt/product/web/module/GetPopularItemsInCategoryWeb) Raptor recommendation strategy.

On the **Properties** tab, set values in the following fields:

- **Name** – Enter a name for the page block.
- **Name displayed on page (optional)** - Enter a name for the block to be displayed on the page.
- **Product category** - Select a product category.
- **Recommendations limit** - Set the number of recommendations to be displayed. Default = 4.

Toggle the **Show only available items** option on to display only products that are currently in stock.

### Popular products block

Presents products that are currently trending and widely popular among users. Its behavior is defined by the calculation type, interaction type, and aggregation period. Helps quickly identify top-performing and popular items.

This block uses the [GetPopularItemsWeb](https://controlpanel.raptorsmartadvisor.com/pc/customer/tnt/product/web/module/GetPopularItemsWeb) Raptor recommendation strategy.

On the **Properties** tab, set values in the following fields:

- **Name** – Enter a name for the page block.
- **Name displayed on page (optional)** - Enter a name for the block to be displayed on the page.
- **Recommendations limit** - Set the number of recommendations to be displayed. Default = 4.

Toggle the **Show only available items** option on to display only products that are currently in stock.

### Products others also viewed block

Shows products viewed by users with similar behavior. It is usually used on a product page and returns items that are often viewed together with the given product. It enhances the user experience by suggesting related products.

This block uses the [GetSimilarItemsWeb](https://controlpanel.raptorsmartadvisor.com/pc/customer/tnt/product/web/module/GetSimilarItemsWeb) Raptor recommendation strategy.

On the **Properties** tab, set values in the following fields:

- **Name** – Enter a name for the page block.
- **Name displayed on page (optional)** - Enter a name for the block to be displayed on the page.
- **Product code** - Enter a product code to be used as a base product or select the base product from the product catalog.
- **Recommendations limit** - Set the number of recommendations to be displayed. Default = 4.

Toggle the **Show only available items** option on to display only products that are currently in stock.

### Products related to content block

Generates a list of complementary, relevant products that customers often view alongside a given content item. This can increase product views and the average order value.

This block uses the GetItemsBasedOnContentWeb Raptor recommendation strategy.

On the Properties tab, set values in the following fields:

- **Name** – Enter a name for the page block.
- **Name displayed on page (optional)** - Enter a name for the block to be displayed on the page.
- **Select content for recommendations (optional)** - Choose the content item whose associated products you want to show. Leave this field empty to use the current page's content.
- **Recommendations limit** - Set the number of recommendations to be displayed. Default = 4.

## Purchase-based recommendations

The following blocks can be used to show recommendations based on visitors' purchase history (buy and basket events):

| Block                                                           | Description                                                                         |
| --------------------------------------------------------------- | ----------------------------------------------------------------------------------- |
| [Frequently bought together](#frequently-bought-together-block) | Displays items purchased by other customers who bought the same product.            |
| [Products for you](#products-for-you-block)                     | Assists users by suggesting relevant products in real time based on their activity. |
| [Recently viewed products](#recently-viewed-products-block)     | Displays the user’s item history or current basket, sorted by recent or top items.  |
| [Complementary products](#complementary-products-block)         | Encourages additional purchases by suggesting complementary items.                  |
| [Similar alternatives](#similar-alternatives-block)             | Helps users discover better product matches through recommendations.                |

### Frequently bought together block

Suggests products commonly bought together. Helps users find related products to encourage additional purchases.

This block uses the [GetPIMRelatedItemsWeb](https://controlpanel.raptorsmartadvisor.com/pc/customer/tnt/product/web/module/GetPIMRelatedItemsWeb) Raptor recommendation strategy.

On the **Properties** tab, set values in the following fields:

- **Name** – Enter a name for the page block.
- **Name displayed on page (optional)** - Enter a name for the block to be displayed on the page.
- **Product code** - Enter a product code to be used as a base product or select the base product from the product catalog.
- **Recommendations limit** - Set the number of recommendations to be displayed. Default = 4.

Toggle the **Show only available items** option on to display only products that are currently in stock.

### Products for you block

Provides real-time product recommendations based on user behavior. The web personal shopping assistant recommends items at each step of the customer journey, with a short-term focus. It helps users discover relevant items while browsing by providing personalized recommendations based on their current behavior.

This block uses the [GetUserItemRecommendationsWeb](https://controlpanel.raptorsmartadvisor.com/pc/customer/tnt/product/web/module/GetUserItemRecommendationsWeb) Raptor recommendation strategy.

On the **Properties** tab, set values in the following fields:

- **Name** – Enter a name for the page block.
- **Name displayed on page (optional)** - Enter a name for the block to be displayed on the page.
- **Product (optional)** - Add or select a base product.
- **Recommendations limit** - Set the number of recommendations to be displayed. Default = 4.

Toggle the **Show only available items** option on to display only products that are currently in stock.

### Recently viewed products block

Shows the user’s past or current basket items, sorted by recent activity or top items. Makes it easier to find and review previously viewed or added products. This module can be configured to return recently viewed items, most interacted items, or items currently in the basket.

This block uses the [GetUserItemHistoryWeb](https://controlpanel.raptorsmartadvisor.com/pc/customer/tnt/product/web/module/GetUserItemHistoryWeb) Raptor recommendation strategy.

On the **Properties** tab, set values in the following fields:

- **Name** – Enter a name for the page block.
- **Name displayed on page (optional)** - Enter a name for the block to be displayed on the page.
- **Recommendations limit** - Set the number of recommendations to be displayed. Default = 4.

Toggle the **Show only available items** option on to display only products that are currently in stock.

> **Tip: Tip**
>
> For a list of all blocks available in Page Builder, see [Block reference](../../../content_management/block_reference/index.md).

### Complementary products block

Encourages users to purchase additional products. It offers complementary cross-selling at every stage of the customer journey, increasing the overall value of the sale.

This block uses the [GetUserCrossSellingItemsWeb](https://controlpanel.raptorsmartadvisor.com/pc/customer/tnt/product/web/module/GetUserCrossSellingItemsWeb) Raptor recommendation strategy.

On the **Properties** tab, set values in the following fields:

- **Name** – Enter a name for the page block.
- **Name displayed on page (optional)** - Enter a name for the block to be displayed on the page.
- **Recommendations limit** - Set the number of recommendations to be displayed. Default = 4.

Toggle the **Show only available items** option on to display only products that are currently in stock.

### Similar alternatives block

Guides users to the right product using similar product recommendations. This module suggests items based on user actions, helping them explore the product assortment and discover alternatives. It improves product fit and engagement.

This block uses the [GetUserLookAlikeItemsWeb](https://controlpanel.raptorsmartadvisor.com/pc/customer/tnt/product/web/module/GetUserLookAlikeItemsWeb) Raptor recommendation strategy.

On the **Properties** tab, set values in the following fields:

- **Name** – Enter a name for the page block.
- **Name displayed on page (optional)** - Enter a name for the block to be displayed on the page.
- **Recommendations limit** - Set the number of recommendations to be displayed. Default = 4.

Toggle the **Show only available items** option on to display only products that are currently in stock.
