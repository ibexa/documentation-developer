---
description: Search Criteria available for segment search
month_change: true
---

# Segment Search Criteria reference

Segment Search Criteria are found in the `Ibexa\Contracts\Segmentation\Query\Criterion` namespace.
Use them with [`SegmentationServiceInterface::findSegments()`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-Segmentation-SegmentationServiceInterface.html#method_findSegments) to search for segments.
For more information about segments, see [Segment API](segment_api.md).

!!! note

    Segments in the API are represented as **Audiences** in the back office.

## Segment Search Criteria

Segment Search Criteria are implementing the [CriterionInterface](/api/php_api/php_api_reference/classes/Ibexa-Contracts-Segmentation-Query-CriterionInterface.html) interface:

| Criterion | Description |
|---|---|
| [LogicalAnd](/api/php_api/php_api_reference/classes/Ibexa-Contracts-Segmentation-Query-Criterion-LogicalAnd.html) | Composite criterion to group multiple criteria using the AND condition |
| [LogicalOr](/api/php_api/php_api_reference/classes/Ibexa-Contracts-Segmentation-Query-Criterion-LogicalOr.html) | Composite criterion to group multiple criteria using the OR condition |
| [SegmentGroupCriterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-Segmentation-Query-Criterion-SegmentGroupCriterion.html) | Find segments belonging to any of the given segment group IDs |
| [SourceCriterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-Segmentation-Query-Criterion-SourceCriterion.html) | Find segments coming from any of the given sources, for example, `cohesivo` (`Segment::SOURCE_COHESIVO`) for segments created in [[= product_name =]], or `raptor` (`Ibexa\Contracts\Cdp\Segmentation\SegmentSource::RAPTOR`) for segments imported from Raptor CDP |

## Segment query

A [`SegmentQuery`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-Segmentation-Query-SegmentQuery.html) accepts the following optional arguments:

- `query` - a Segment Search Criterion
- `searchPhrase` - a case-insensitive string to look for in the segment name, the segment identifier, or the segment group name
- `metadataFilters` - a list of [`SegmentMetadataFilter`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-Segmentation-Query-SegmentMetadataFilter.html) objects.
    Each filter matches segments having a metadata entry with the given `identifier`, one of the given `values`, and, if provided, the given `namespace`.
    A segment must match all the filters.

All arguments must match.

The result is a [`SegmentSearchResult`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-Segmentation-Query-SegmentSearchResult.html) object, with a `segments` list and a `totalCount`, which is the number of returned segments.
Segments are sorted by segment group name, then by segment name.
Segments that the current user isn't allowed to read are excluded.

## Example

The following example finds segments created in [[= product_name =]], belonging to segment group 1 or 2, and having "vip" in their name, identifier, or group name:

``` php
use Ibexa\Contracts\Segmentation\Query\Criterion\LogicalAnd;
use Ibexa\Contracts\Segmentation\Query\Criterion\SegmentGroupCriterion;
use Ibexa\Contracts\Segmentation\Query\Criterion\SourceCriterion;
use Ibexa\Contracts\Segmentation\Query\SegmentQuery;
use Ibexa\Contracts\Segmentation\SegmentationServiceInterface;
use Ibexa\Contracts\Segmentation\Value\Segment;

/** @var SegmentationServiceInterface $segmentationService */
$result = $segmentationService->findSegments(
    new SegmentQuery(
        query: new LogicalAnd(
            new SourceCriterion([Segment::SOURCE_COHESIVO]),
            new SegmentGroupCriterion([1, 2])
        ),
        searchPhrase: 'vip'
    )
);

foreach ($result->segments as $segment) {
    echo $segment->getSegmentGroup()->getName() . ': ' . $segment->getName() . PHP_EOL;
}
```
