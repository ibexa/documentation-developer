# Object state API

You can manage object states via the PHP API, including creating object states and state groups and assigning them to content items.

[Object states](../../../administration/content_organization/object_states/index.md) enable you to set a custom state to any content. States are grouped into object state groups.

You can manage Object states by using the PHP API by using `ObjectStateService`.

> **Tip: Object state REST API**
>
> To learn how to manage object states using the REST API, see [REST API reference](https://doc.ibexa.co/en/6.0/api/rest_api/rest_api_reference/rest_api_reference.html#tag/Objects/operation/api_contentobjects_contentIdobjectstates_get).

## Getting object state information

You can use the [`Ibexa\Contracts\Core\Repository\ObjectStateService`](../../../../../../ibexa/core/src/contracts/Repository/ObjectStateService.php) to get information about object state groups or object states.

```php
$this->permissionResolver->setCurrentUserReference($user);

$objectStateGroup = $this->objectStateService->loadObjectStateGroupByIdentifier('ibexa_lock');
$objectState = $this->objectStateService->loadObjectStateByIdentifier($objectStateGroup, 'locked');
```

## Creating object states

To create an object state group and add object states to it, you need to make use of the [`Ibexa\Contracts\Core\Repository\ObjectStateService`](../../../../../../ibexa/core/src/contracts/Repository/ObjectStateService.php):

```php
$objectStateIdentifierList = explode(',', (string) $input->getArgument('objectStateIdentifier'));

$objectStateGroupStruct = $this->objectStateService->newObjectStateGroupCreateStruct($objectStateGroupIdentifier);
$objectStateGroupStruct->defaultLanguageCode = 'eng-GB';
```

[`ObjectStateService::createObjectStateGroup`](../../../../../../ibexa/core/src/contracts/Repository/ObjectStateService.php) takes as argument an [`Ibexa\Contracts\Core\Repository\Values\ObjectState\ObjectStateGroupCreateStruct`](../../../../../../ibexa/core/src/contracts/Repository/Values/ObjectState/ObjectStateGroupCreateStruct.php), in which you need to specify the identifier, default language and at least one name for the group.

To create an object state inside a group, use [`ObjectStateService::newObjectStateCreateStruct`](../../../../../../ibexa/core/src/contracts/Repository/ObjectStateService.php) and provide it with an `ObjectStateCreateStruct`:

```php
foreach ($objectStateIdentifierList as $objectStateIdentifier) {
    $stateStruct = $this->objectStateService->newObjectStateCreateStruct($objectStateIdentifier);
    $stateStruct->defaultLanguageCode = 'eng-GB';
```

## Assigning object state

To assign an object state to a content item, use [`ObjectStateService::setContentState`](../../../../../../ibexa/core/src/contracts/Repository/ObjectStateService.php). Provide it with a `ContentInfo` object of the content item, the object state group and the object state:

```php
$contentId = (int) $input->getArgument('contentID');
$objectStateToAssign = $objectStateIdentifierList[0];
$contentInfo = $this->contentService->loadContentInfo($contentId);
$objectStateGroup = $this->objectStateService->loadObjectStateGroupByIdentifier($objectStateGroupIdentifier);
$objectState = $this->objectStateService->loadObjectStateByIdentifier($objectStateGroup, $objectStateToAssign);
```
