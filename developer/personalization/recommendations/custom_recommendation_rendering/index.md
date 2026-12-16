# Render recommendations

Use existing controllers to render recommendations outside the Page Builder.

You can use existing controllers to render [recommendations](../recommendation_blocks/index.md) outside the Page Builder. The controllers responsible for rendering block recommendations on the front-end are independent and can be used to render recommendations for specific strategies.

Each controller can be used to retrieve and display recommendations within a Twig template as follows:

```html+twig
{{ render(controller('<Controller name>', {
    'limit': limit,
    'template': '@ibexadesign/<your_template_path>.html.twig',
    '<another_parameter>': parameter_value
})) }}
```

The controllers are placed in the `Ibexa\Bundle\ConnectorRaptor\Controller\Block` namespace.

Each controller always requires these two parameters:

- **limit** – the number of recommendations to render
- **template** – the path to the template

Any other required parameters are specific to each controller and are detailed in the **Parameters** column of the table below:

| Block name                                                                                                                                                                             | Controller                                                      | Parameters                                                                              | Recommendation item type |
| -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------- | --------------------------------------------------------------------------------------- | ------------------------ |
| [Complementary products](https://doc.ibexa.co/projects/userguide/en/6.0/personalization/raptor_integration/raptor_recommendation_blocks/#complementary-products-block)                 | `UserCrossSellingBlockController` `::showAction()`              | `showInStock` (boolean), `limit` (integer), `template` (string)                         | Product                  |
| [Content for a product category](https://doc.ibexa.co/projects/userguide/en/6.0/personalization/raptor_integration/raptor_recommendation_blocks/#content-for-a-product-category-block) | `ContentBasedOnProductCategoryBlockController` `::showAction()` | `categoryId` (integer), `limit` (integer), `template` (string)                          | Content                  |
| [Content for you](https://doc.ibexa.co/projects/userguide/en/6.0/personalization/raptor_integration/raptor_recommendation_blocks/#content-for-you-block)                               | `UserContentRecommendationsBlockController` `::showAction()`    | `limit` (integer), `template` (string)                                                  | Content                  |
| [Content others also viewed](https://doc.ibexa.co/projects/userguide/en/6.0/personalization/raptor_integration/raptor_recommendation_blocks/#content-others-also-viewed-block)         | `SimilarContentBlockController` `::showAction()`                | `contentId` (integer), `limit` (integer), `template` (string)                           | Content                  |
| [Frequently bought together](https://doc.ibexa.co/projects/userguide/en/6.0/personalization/raptor_integration/raptor_recommendation_blocks/#frequently-bought-together-block)         | `OtherCustomersAlsoPurchasedBlockController` `::showAction()`   | `productCode` (string), `limit` (integer), `template` (string)                          | Product                  |
| [Personalized content feed](https://doc.ibexa.co/projects/userguide/en/6.0/personalization/raptor_integration/raptor_recommendation_blocks/#personalized-content-feed-block)           | `MerchandisingContentBlockController` `::showAction()`          | `merchandisingCampaignId` (string), `limit` (integer), `template` (string)              | Content                  |
| [Personalized product feed](https://doc.ibexa.co/projects/userguide/en/6.0/personalization/raptor_integration/raptor_recommendation_blocks/#personalized-product-feed-block)           | `MerchandisingItemsBlockController` `::showAction()`            | `merchandisingCampaignId` (string), `limit` (integer), `template` (string)              | Product                  |
| [Popular content](https://doc.ibexa.co/projects/userguide/en/6.0/personalization/raptor_integration/raptor_recommendation_blocks/#popular-content-block)                               | `PopularContentBlockController` `::showAction()`                | `limit` (integer), `template` (string)                                                  | Content                  |
| [Popular products](https://doc.ibexa.co/projects/userguide/en/6.0/personalization/raptor_integration/raptor_recommendation_blocks/#popular-products-block)                             | `PopularItemsBlockController` `::showAction()`                  | `showInStock` (boolean), `limit` (integer), `template` (string)                         | Product                  |
| [Popular products in category](https://doc.ibexa.co/projects/userguide/en/6.0/personalization/raptor_integration/raptor_recommendation_blocks/#popular-products-in-category-block)     | `PopularItemsInCategoryBlockController` `::showAction()`        | `categoryId` (integer), `showInStock` (boolean), `limit` (integer), `template` (string) | Product                  |
| [Products for you](https://doc.ibexa.co/projects/userguide/en/6.0/personalization/raptor_integration/raptor_recommendation_blocks/#products-for-you-block)                             | `UserItemRecommendationsBlockController` `::showAction()`       | `productCode` (string), `showInStock` (boolean), `limit` (integer), `template` (string) | Product                  |
| [Products others also viewed](https://doc.ibexa.co/projects/userguide/en/6.0/personalization/raptor_integration/raptor_recommendation_blocks/#products-others-also-viewed-block)       | `SimilarItemsBlockController` `::showAction()`                  | `productCode` (string), `showInStock` (boolean), `limit` (integer), `template` (string) | Product                  |
| [Products related to content](https://doc.ibexa.co/projects/userguide/en/6.0/personalization/raptor_integration/raptor_recommendation_blocks/#products-related-to-content-block)       | `ItemsBasedOnContentBlockController` `::showAction()`           | `contentId` (integer), `limit` (integer), `template` (string)                           | Product                  |
| [Recently viewed content](https://doc.ibexa.co/projects/userguide/en/6.0/personalization/raptor_integration/raptor_recommendation_blocks/#recently-viewed-content-block)               | `UserItemHistoryBlockController` `::showAction()`               | `showInStock` (boolean), `limit` (integer), `template` (string)                         | Content                  |
| [Recently viewed product](https://doc.ibexa.co/projects/userguide/en/6.0/personalization/raptor_integration/raptor_recommendation_blocks/#recently-viewed-product-block)               | `UserItemHistoryBlockController` `::showAction()`               | `showInStock` (boolean), `limit` (integer), `template` (string)                         | Product                  |
| [Similar alternatives](https://doc.ibexa.co/projects/userguide/en/6.0/personalization/raptor_integration/raptor_recommendation_blocks/#similar-alternatives-block)                     | `UserCrossSellingBlockController` `::showAction()`              | `showInStock` (boolean), `limit` (integer), `template` (string)                         | Product                  |

Each template receives a `recommendations` Twig variable, which is a list with either [`Ibexa\Contracts\ProductCatalog\Values\ProductInterface`](../../../../../../ibexa/product-catalog/src/contracts/Values/ProductInterface.php) instances for product recommendations or [`Ibexa\Contracts\Core\Repository\Values\Content\Content`](../../../../../../ibexa/core/src/contracts/Repository/Values/Content/Content.php) instances for content recommendations.

Two generic templates are provided and can be used in `./templates/themes/<theme>` directory:

- `@ibexadesign/ibexa/recommendations/_content_list.html.twig` for content items:

```html+twig
{% if recommendations is not empty %}
    {% for content in recommendations %}
        {% set location = content.contentInfo.mainLocation %}
        {% if location %}
            <p><a href="{{ ibexa_path(location) }}">{{ ibexa_content_name(content) }}</a></p>
        {% else %}
            <p>{{ ibexa_content_name(content) }}</p>
        {% endif %}
    {% endfor %}
{% endif %}
```

- `@ibexadesign/ibexa/recommendations/_product_list.html.twig` for products:

```html+twig
{% if recommendations is not empty %}
    <ul>
        {% for product in recommendations %}
            <li><a href="{{ ibexa_path(product) }}">{{ product.name }}</a></li>
        {% endfor %}
    </ul>
{% endif %}
```

To fetch recommendations for the remaining modules, you need to [create a custom controller](../../../templating/queries_and_controllers/controllers/index.md) and use a method from [`Ibexa\Contracts\ConnectorRaptor\Recommendations\RecommendationsServiceInterface`](../../../../../../ibexa/connector-raptor/src/contracts/Recommendations/RecommendationsServiceInterface.php).

Use this method to display recommendations on any page, for example, on a specific product page, as shown below:

![Custom rendering](https://doc.ibexa.co/en/6.0/personalization/raptor_integration/img/custom_rendering.png)
