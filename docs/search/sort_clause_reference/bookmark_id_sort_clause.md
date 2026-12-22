---
description: Bookmark Id Sort Clause
month_change: true
---

# Bookmark Id Sort Clause

The [`Location\Bookmark\Id` Sort Clause](/api/php_api/php_api_reference/classes/Ibexa-Contracts-Core-Repository-Values-Content-Query-SortClause-Location-Bookmark-Id.html) sorts locations by the order in which the current user added them to their bookmarks (favourites).

Locations that the current user didn't bookmark have no bookmark ID.
To return bookmarked locations only, combine this Sort Clause with the [`IsBookmarked`](isbookmarked_criterion.md) Criterion.

## Arguments

[[= include_file('docs/snippets/sort_direction.md') =]]

## Limitations

The `Location\Bookmark\Id` Sort Clause is only available in [Repository filtering](search_api.md#repository-filtering) of locations.

## Example

The following example returns the current user's bookmarked locations, the most recently bookmarked first:

``` php
use Ibexa\Contracts\Core\Repository\LocationService;
use Ibexa\Contracts\Core\Repository\Values\Content\Query;
use Ibexa\Contracts\Core\Repository\Values\Content\Query\Criterion\Location\IsBookmarked;
use Ibexa\Contracts\Core\Repository\Values\Content\Query\SortClause\Location\Bookmark\Id;
use Ibexa\Contracts\Core\Repository\Values\Filter\Filter;

$filter = new Filter();
$filter
    ->withCriterion(new IsBookmarked())
    ->withSortClause(new Id(Query::SORT_DESC));

/** @var LocationService $locationService */
$locations = $locationService->find($filter);
```
