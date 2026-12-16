# Brand context API

Use PHP API to manage brand contexts, assign websites to them, and get the AI guidelines of a brand.

You can manage [brand contexts](../brand_context_guide/index.md) with the following PHP API services:

- [`Ibexa\Contracts\SiteContext\BrandContextServiceInterface`](../../../../../../ibexa/site-context/src/contracts/BrandContextServiceInterface.php) - create, find, update, and delete brand contexts
- [`Ibexa\Contracts\SiteContext\BrandContextAssignmentServiceInterface`](../../../../../../ibexa/site-context/src/contracts/BrandContextAssignmentServiceInterface.php) - assign websites to brand contexts
- [`Ibexa\Contracts\SiteContext\AttributeGroupServiceInterface`](../../../../../../ibexa/site-context/src/contracts/AttributeGroupServiceInterface.php) and [`Ibexa\Contracts\SiteContext\AttributeDefinitionServiceInterface`](../../../../../../ibexa/site-context/src/contracts/AttributeDefinitionServiceInterface.php) - manage attribute groups and attribute definitions
- [`Ibexa\Contracts\SiteContext\BrandContextAiContextResolverInterface`](../../../../../../ibexa/site-context/src/contracts/BrandContextAiContextResolverInterface.php) - get the AI guidelines of a brand context
- [`Ibexa\Contracts\SiteContext\SiteContextServiceInterface`](../../../../../../ibexa/site-context/src/contracts/SiteContextServiceInterface.php) - get the website selected in the back office, or run code as if a specific website was selected

The services check the [brand context policies](../../../permissions/policies/index.md#brand-context) of the current user.

## Create brand context

To create a brand context, get a [`Ibexa\Contracts\SiteContext\Values\BrandContext\BrandContextCreateStruct`](../../../../../../ibexa/site-context/src/contracts/Values/BrandContext/BrandContextCreateStruct.php) from `BrandContextServiceInterface::newBrandContextCreateStruct()`, and pass it to `BrandContextServiceInterface::createBrandContext()`:

```php
);

// Create a brand context
$createStruct = $this->brandContextService->newBrandContextCreateStruct('carotella');
$createStruct->setName('eng-GB', 'Carotella');
$createStruct->setDescription('eng-GB', 'Organic vegetable products for home cooks and professional kitchens');
$createStruct->setLogo('ezcontent://57');
$createStruct->setColor('#E8730C');
$createStruct->setRegion('Europe');
$createStruct->setAttributeValue('tagline', 'Fresh from the field', 'eng-GB');
$createStruct->setAttributeValue('persona_definition', 'A friendly farmer who knows good food', 'eng-GB');
```

The struct accepts the following values:

- name and description - in one or more languages. You must provide a name in at least one language.
- logo - a reference to an image content item, in the `ezcontent://<content ID>` format
- color - a hexadecimal color value, for example, `#E8730C`
- region - the market or region in which the brand operates
- attribute values - the identifier of the attribute definition, the value, and the language code for translatable attributes

## Assign websites to brand context

To assign websites to a brand context, pass the brand context ID and a list of [`Ibexa\Contracts\SiteContext\Values\BrandContext\Assignment\AssignmentCreateStruct`](../../../../../../ibexa/site-context/src/contracts/Values/BrandContext/Assignment/AssignmentCreateStruct.php) objects with SiteAccess names to `BrandContextAssignmentServiceInterface::setAssignments()`:

```php
$brandContext = $this->brandContextService->createBrandContext($createStruct);

// Assign websites to the brand context
$this->assignmentService->setAssignments($brandContext->getId(), [
    new AssignmentCreateStruct('carotella'),
```

`setAssignments()` replaces all existing assignments of the brand context. To remove a single website from a brand context, use `BrandContextAssignmentServiceInterface::removeAssignment()`.

To check which brand context a website belongs to, use `BrandContextAssignmentServiceInterface::resolveContextForSiteAccess()`:

```php
$output->writeln($brandContext->getAttributeValue('tagline', 'eng-GB')?->getValue());

// Get the brand context of a website
$assignment = $this->assignmentService->resolveContextForSiteAccess('carotella_pro');
if ($assignment !== null) {
```

## Update brand context

To update a brand context, get a [`Ibexa\Contracts\SiteContext\Values\BrandContext\BrandContextUpdateStruct`](../../../../../../ibexa/site-context/src/contracts/Values/BrandContext/BrandContextUpdateStruct.php) from `BrandContextServiceInterface::newBrandContextUpdateStruct()`, set the values that you want to change, and pass it to `BrandContextServiceInterface::updateBrandContext()`:

```php
]);

// Update the brand context
$updateStruct = $this->brandContextService->newBrandContextUpdateStruct($brandContext);
$updateStruct->setAttributeValue('tagline', 'Fresh from our fields', 'eng-GB');
```

To delete a brand context, use `BrandContextServiceInterface::deleteBrandContext()`. To delete one of its translations, use `BrandContextServiceInterface::deleteBrandContextTranslation()`.

## Get brand contexts

To get a single brand context by its identifier, use `BrandContextServiceInterface::getBrandContext()`. You can pass a list of prioritized languages to get the names, descriptions, and attribute values in a specific language:

```php
}

// Get a brand context and its attribute values
$brandContext = $this->brandContextService->getBrandContext('carotella', ['eng-GB']);
```

To find brand contexts, pass a [`Ibexa\Contracts\SiteContext\Values\BrandContext\BrandContextQuery`](../../../../../../ibexa/site-context/src/contracts/Values/BrandContext/BrandContextQuery.php) to `BrandContextServiceInterface::findBrandContexts()`:

```php
$brandContext = $this->brandContextService->updateBrandContext($brandContext, $updateStruct);

// Find brand contexts
$brandContexts = $this->brandContextService->findBrandContexts(
    new BrandContextQuery(new NameCriterion('Caro'), 0, 10)
);

foreach ($brandContexts as $foundBrandContext) {
```

The query takes a criterion, an offset, and a limit. The default limit is 25.

### Query criteria

Brand context, attribute group, and attribute definition queries use their own criteria. You can't use them in [content search](../../../search/search_api/index.md).

| Query                      | Criterion                                                                                                                                                                                                              | Matches                                                      |
| -------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------ |
| `BrandContextQuery`        | [`Ibexa\Contracts\SiteContext\Values\BrandContext\Query\Criterion\IdCriterion`](../../../../../../ibexa/site-context/src/contracts/Values/BrandContext/Query/Criterion/IdCriterion.php)                                                    | brand contexts with one of the given IDs                     |
|                            | [`Ibexa\Contracts\SiteContext\Values\BrandContext\Query\Criterion\IdentifierCriterion`](../../../../../../ibexa/site-context/src/contracts/Values/BrandContext/Query/Criterion/IdentifierCriterion.php)                                    | the brand context with the given identifier                  |
|                            | [`Ibexa\Contracts\SiteContext\Values\BrandContext\Query\Criterion\NameCriterion`](../../../../../../ibexa/site-context/src/contracts/Values/BrandContext/Query/Criterion/NameCriterion.php)                                                | brand contexts with names that start with the given text     |
|                            | [`Ibexa\Contracts\SiteContext\Values\BrandContext\Query\Criterion\LogicalAnd`](../../../../../../ibexa/site-context/src/contracts/Values/BrandContext/Query/Criterion/LogicalAnd.php)                                                      | brand contexts that match all the given criteria             |
| `AttributeGroupQuery`      | [`Ibexa\Contracts\SiteContext\Values\AttributeGroup\Query\Criterion\IdentifierCriterion`](../../../../../../ibexa/site-context/src/contracts/Values/AttributeGroup/Query/Criterion/IdentifierCriterion.php)                                  | the attribute group with the given identifier                |
|                            | [`Ibexa\Contracts\SiteContext\Values\AttributeGroup\Query\Criterion\LabelCriterion`](../../../../../../ibexa/site-context/src/contracts/Values/AttributeGroup/Query/Criterion/LabelCriterion.php)                                            | attribute groups with labels that start with the given text  |
|                            | [`Ibexa\Contracts\SiteContext\Values\AttributeGroup\Query\Criterion\LogicalAnd`](../../../../../../ibexa/site-context/src/contracts/Values/AttributeGroup/Query/Criterion/LogicalAnd.php)                                                    | attribute groups that match all the given criteria           |
| `AttributeDefinitionQuery` | [`Ibexa\Contracts\SiteContext\Values\AttributeDefinition\Query\Criterion\AttributeGroupIdentifierCriterion`](../../../../../../ibexa/site-context/src/contracts/Values/AttributeDefinition/Query/Criterion/AttributeGroupIdentifierCriterion.php) | attribute definitions from the given attribute group         |
|                            | [`Ibexa\Contracts\SiteContext\Values\AttributeDefinition\Query\Criterion\IdentifierCriterion`](../../../../../../ibexa/site-context/src/contracts/Values/AttributeDefinition/Query/Criterion/IdentifierCriterion.php)                             | the attribute definition with the given identifier           |
|                            | [`Ibexa\Contracts\SiteContext\Values\AttributeDefinition\Query\Criterion\TypeIdentifierCriterion`](../../../../../../ibexa/site-context/src/contracts/Values/AttributeDefinition/Query/Criterion/TypeIdentifierCriterion.php)                     | attribute definitions of the given type, for example, `text` |
|                            | [`Ibexa\Contracts\SiteContext\Values\AttributeDefinition\Query\Criterion\LogicalAnd`](../../../../../../ibexa/site-context/src/contracts/Values/AttributeDefinition/Query/Criterion/LogicalAnd.php)                                               | attribute definitions that match all the given criteria      |

## Get AI guidelines

Cohesivo adds the AI guidelines of a brand context to the prompts of [AI actions](../../../ai/ai_actions/ai_actions/index.md) automatically. It does this by listening to the `Ibexa\Contracts\ConnectorAi\Events\ResolveGuidelinesEvent` event, and adding the brand context's AI Context attributes as guidelines.

To use the same guidelines in your own AI integration, use `BrandContextAiContextResolverInterface`:

- `resolveForSiteAccess()` returns the guidelines of the brand context that a given website belongs to
- `resolveForCurrentSiteContext()` returns the guidelines of the brand context of the website selected in the back office

Both methods take an optional language code, and return a `BrandContextAiContext` object, or `null` if the website doesn't belong to any brand context or the brand context has no AI guidelines. Each entry of the AI context contains the attribute identifier, the attribute description, and the attribute value converted to text:

```php
    OutputInterface $output
): int {
    // Get the AI guidelines of the brand context that the carotella_pro website belongs to
    $aiContext = $this->aiContextResolver->resolveForSiteAccess('carotella_pro', 'eng-GB');

    foreach ($aiContext?->getEntries() ?? [] as $entry) {
```

## Run code in website context

Some features, for example, AI guidelines, depend on the website that the user selected in the back office top bar. To run code as if a specific website was selected, for example, in a CLI command or a background task, use `SiteContextServiceInterface::runInContext()`:

```php
}

// Run code as if the carotella_pro website was selected in the back office
$aiContext = $this->siteContextService->runInContext(
    'carotella_pro',
```

The method passes the return value of the callback, and restores the previous context when the callback finishes.

To get the website selected by the current user, use `SiteContextServiceInterface::getCurrentContext()`.
