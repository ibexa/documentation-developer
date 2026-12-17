---
description: URL wildcard Id Sort Clause
month_change: true
---

# URL wildcard Id Sort Clause

The [`SortClause\Id` Sort Clause](/api/php_api/php_api_reference/classes/Ibexa-Contracts-Core-Repository-Values-Content-URLWildcard-Query-SortClause-Id.html) sorts URL wildcards by the ID of the URL wildcard.

## Arguments

- (optional) `sortDirection` - the direction of the sorting, either `SortClause::SORT_ASC` (default) or `SortClause::SORT_DESC`

## Example

``` php
use Ibexa\Contracts\Core\Repository\Values\Content\URLWildcard\Query\Criterion;
use Ibexa\Contracts\Core\Repository\Values\Content\URLWildcard\Query\SortClause;
use Ibexa\Contracts\Core\Repository\Values\Content\URLWildcard\URLWildcardQuery;

$query = new URLWildcardQuery();
$query->filter = new Criterion\MatchAll();
$query->sortClauses = [new SortClause\Id(SortClause::SORT_DESC)];
```
