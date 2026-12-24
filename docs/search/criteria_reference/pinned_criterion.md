---
description: Pinned Search Criterion
month_change: true
---

# Pinned Criterion

The [`Pinned` Search Criterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-Elasticsearch-Repository-Values-Content-Query-Pinned.html) promotes selected content items or locations to the top of the search results,
above the results matching another criterion, called the organic criterion.

## Arguments

- `value` - array of ints representing the IDs of the items to pin, in the order in which they should appear: content IDs for content search, location IDs for location search
- `organicCriteria` - `Criterion` object matching the results that follow the pinned items

## Limitations

The `Pinned` Criterion is available only with the [Elasticsearch](elasticsearch_overview.md) search engine.
It isn't available in [Repository filtering](search_api.md#repository-filtering).

Pinning relies on the relevance score of the results:

- set the `Pinned` Criterion as the `query` of the search query, not as the `filter`, which doesn't compute any score
- don't set any Sort Clause, as Sort Clauses order the results regardless of their score

## Example

### PHP

``` php
use Ibexa\Contracts\Core\Repository\Values\Content\Query;
use Ibexa\Contracts\Core\Repository\Values\Content\Query\Criterion;
use Ibexa\Contracts\Elasticsearch\Repository\Values\Content\Query\Pinned;

$query = new Query();
$query->query = new Pinned(
    [57, 42],
    new Criterion\FullText('cohesivo')
);
$query->filter = new Criterion\ContentTypeIdentifier('article');
```

``` php
use Ibexa\Contracts\Core\Repository\Values\Content\LocationQuery;
use Ibexa\Contracts\Core\Repository\Values\Content\Query\Criterion;
use Ibexa\Contracts\Elasticsearch\Repository\Values\Content\Query\Pinned;

$query = new LocationQuery();
$query->query = new Pinned(
    [2, 60],
    new Criterion\ParentLocationId(2)
);
```
