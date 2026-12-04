# Ibexa DXP v4.3

Ibexa DXP v4.3 adds the improvements to the Customer Portal, product catalog and SEO.

**Version number**: v4.3

**Release date**: November 10, 2022

**Release type**: [Fast Track](https://support.ibexa.co/Public/service-life)

**Update**: [v4.2.x to v4.3](https://doc.ibexa.co/en/4.3/update_and_migration/from_4.2/update_from_4.2/)

## Notable changes

### Customer Portal (Experience, Commerce)

#### Company self-registration

Now, a prospective buyer can apply to [create a company account](https://doc.ibexa.co/projects/userguide/en/4.3/shop_administration/company_self_registration/) on a seller's website.

The application goes through an approval process where admin specifies the customer group and sales representative for the new company account. Finally, the invitation link is sent back to the applicant to finish the registration process and give them access to the Customer Portal.

For more information, see [Customer Portal applications documentation](../../customer_management/cp_applications/index.md).

![Company self-registration](https://doc.ibexa.co/en/6.0/release_notes/img/4.3_self_registration.png)

#### Customization of approval process

You can now [customize the approval process](../../customer_management/cp_applications/index.md#customization-of-an-approval-process) for company self-registration. By adding additional steps and options, you can build a process that perfectly meets your business needs.

### SEO configuration exposed

SEO configuration gains a more prominent place on the content type editing screen. For example, to enable SEO, you now have to edit the content type that you want to modify, scroll down to the SEO section and switch the **Enable SEO for this content type** toggle.

For more information, see [Work with SEO](https://doc.ibexa.co/projects/userguide/en/4.3/search_engine_optimization/work_with_seo/).

> **Note: Note**
>
> This change is also implemented in v4.2.

## Other changes

### Product catalog improvements

#### Price Sort Clauses

When querying for products, you can now use one of two price-related Sort Clauses:

- [`BasePrice` Sort Clause](https://doc.ibexa.co/en/5.0/search/sort_clause_reference/baseprice_sort_clause/) sorts results by the products' base prices
- [`CustomPrice` Sort Clause](https://doc.ibexa.co/en/5.0/search/sort_clause_reference/customprice_sort_clause/) enables sorting by the custom price configured for the provided customer group.

#### Usability improvements

This release also includes a number of usability improvements in the product catalog, such as full information about available attribute values or improved display of Selection attributes.

You can now move assets between collections by using drag and drop.

![Moving assets between collection with drag and drop](https://doc.ibexa.co/en/6.0/release_notes/img/4.3_collection_dnd.png)

From product's **Completeness** tab you can now jump directly to editing the product prices in all configured currencies.

![Editing product price from Completeness tab](https://doc.ibexa.co/en/6.0/release_notes/img/4.3_edit_product_price.png)

#### Catalog filters

In catalogs, you can now [configure default filters](https://doc.ibexa.co/en/4.3/pim/pim_configuration/#catalog-filters) that are always added to a catalog, define filter order, and group custom filters. Built-in filters are also divided into groups now for easier browsing.

Filtering by the Color attribute is now possible.

#### Integration with recommendation engine

Now, during product creation, edition, or deletion, information about the selected product categories (Taxonomies) is sent to the recommendation engine as an attribute and can be used for recommendation engine filtering.

### Users

#### New User content type

This release brings you a new content type for private customers registering from the front page. We also prepared a migration command for already existing users to ease your upgrade process.

For more information, refer to upgrade documentation.

### API improvements

The catalogs functionality in the product catalog is now covered in REST API, including:

- [Getting catalog list](https://doc.ibexa.co/en/4.3/api/rest_api/rest_api_reference/rest_api_reference.html#product-catalog-filter-catalogs)
- [Creating, modifying, copying and deleting catalogs](https://doc.ibexa.co/en/4.3/api/rest_api/rest_api_reference/rest_api_reference.html#product-catalog-create-catalog)
- [Changing catalog status](https://doc.ibexa.co/en/4.3/api/rest_api/rest_api_reference/rest_api_reference.html#product-catalog-update-catalog)
- [Getting catalog filters and sorting options](https://doc.ibexa.co/en/4.3/api/rest_api/rest_api_reference/rest_api_reference.html#product-catalog-load-catalog-filters)

### Personalization improvements

Now, as a Personalization admin, after editing a model in the back office, you can build this model, use the **Trigger model build** button to build this model with your modifications.

### Taxonomy improvements

Objects of `Ibexa\Contracts\Taxonomy\Value\TaxonomyEntry` type, which are returned by `TaxonomyService`, now contain the information about nesting level in the tree.

The `TaxonomyEntryId` Search Criterion isn't available in Legacy search Engine.

### Other improvements

- You can now [customize Elasticsearch index structure](https://doc.ibexa.co/en/5.0/search/extensibility/customize_elasticsearch_index_structure/) to manage how documents in the index are grouped.
- A new [`ibexa_seo_is_empty()` Twig function](https://doc.ibexa.co/en/5.0/templating/twig_function_reference/content_twig_functions/#ibexa_content_name) checks whether SEO data is available for a content item.

## Full changelog

| Ibexa Content                                                              | Ibexa Experience                                                                 | Ibexa Commerce                                                               |
| -------------------------------------------------------------------------- | -------------------------------------------------------------------------------- | ---------------------------------------------------------------------------- |
| [Ibexa Content v4.3](https://github.com/ibexa/content/releases/tag/v4.3.0) | [Ibexa Experience v4.3](https://github.com/ibexa/experience/releases/tag/v4.3.0) | [Ibexa Commerce v4.3](https://github.com/ibexa/commerce/releases/tag/v4.3.0) |

## v4.3.1

### New REST API endpoints

You can now use new REST API routes that confirm whether the User is logged in, without invoking any other route:

- GET `/user/current` - redirects to current User API load.
- GET `/user/sessions/current` - returns a current User Session object.

You can retrieve, add and remove users from a Segment with:

- GET `/user/users/{userId}/segments` - retrieves Segments for a given User.
- POST `/user/users/{userId}/segments` - assigns User to one or more Segments.
- DELETE `/user/users/{userId}/segments/{segmentIdentifier}` - unassigns User from a Segment.

You can retrieve the defined languages with:

- GET `/languages`- returns a defined language list.
- GET `/languages/{languageCode}` - returns a single language.

### New service for token-based authentication

The new release adds `Ibexa\Contracts\Rest\Security\AuthorizationHeaderRESTRequestMatcher` service that can be used instead of `Ibexa\AdminUi\REST\Security\NonAdminRESTRequestMatcher`. It allows REST API endpoints to work with cookie-based authentication.

### Product catalog improvements

#### HTTP cache support for product-related responses

Customer group is now part of user context, which enables HTTP cache to support product-related responses.

#### Ability to retrieve a customer group

You can now retrieve customer group by implementing the `Ibexa\Contracts\ProductCatalog\CustomerGroupResolverInterface` interface and tagging it with `ibexa.product_catalog.customer_group.resolver`.

## v4.3.5

- When `UserService::updateUserPassword` method throws `ContentFieldValidationException`, it now uses the format accessible via `ContentFieldValidationException::getFieldErrors`:

```text
array<<int fieldId>, array<<string language code>, array<\Ibexa\Contracts\Core\FieldType\ValidationError>>>
```
