# Bookmark API

You can use the PHP API to view the favourites list, and add or remove content from it.

[`Ibexa\Contracts\Core\Repository\BookmarkService`](../../../../../../ibexa/core/src/contracts/Repository/BookmarkService.php) enables you to add and remove content from favourites, and read favourite assignments.

> **Tip: Bookmark REST API**
>
> To learn how to manage favourites using the REST API, see [REST API reference](https://doc.ibexa.co/en/6.0/api/rest_api/rest_api_reference/rest_api_reference.html#tag/Bookmark).

To view a list of all favourites, use [`BookmarkService::loadBookmarks`](../../../../../../ibexa/core/src/contracts/Repository/BookmarkService.php):

```php
$output->writeln('Added ' . $location->getContentInfo()->name . ' to Favourites.');

$bookmarkList = $this->bookmarkService->loadBookmarks();

$output->writeln('Total favourites: ' . $bookmarkList->totalCount);

foreach ($bookmarkList->items as $bookmark) {
```

You can mark a content item as favourite by providing its Location object to the [`BookmarkService::createBookmark`](../../../../../../ibexa/core/src/contracts/Repository/BookmarkService.php) method:

```php
): int {
    $locationId = (int) $input->getArgument('locationId');
    $location = $this->locationService->loadLocation($locationId);
```

You can remove a location from a list of favourites with [`BookmarkService::deleteBookmark`](../../../../../../ibexa/core/src/contracts/Repository/BookmarkService.php):

```php

```
