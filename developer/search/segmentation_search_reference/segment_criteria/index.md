# Segment Search Criteria reference

Search Criteria available for segment search

Segment Search Criteria are found in the `Ibexa\Contracts\Segmentation\Query\Criterion` namespace. Use them with [`SegmentationServiceInterface::findSegments()`](../../../../../../ibexa/segmentation/src/contracts/SegmentationServiceInterface.php) to search for segments. For more information about segments, see [Segment API](../../../users/segment_api/index.md).

> **Note: Note**
>
> Segments in the API are represented as **Audiences** in the back office.

## Segment Search Criteria

Segment Search Criteria are implementing the [`Ibexa\Contracts\Segmentation\Query\CriterionInterface`](../../../../../../ibexa/segmentation/src/contracts/Query/CriterionInterface.php) interface:

| Criterion                                                                                                                                                          | Description                                                                                                                                                                                                                                             |
| ------------------------------------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| [`Ibexa\Contracts\Segmentation\Query\Criterion\LogicalAnd`](../../../../../../ibexa/segmentation/src/contracts/Query/Criterion/LogicalAnd.php)                       | Composite criterion to group multiple criteria using the AND condition                                                                                                                                                                                  |
| [`Ibexa\Contracts\Segmentation\Query\Criterion\LogicalOr`](../../../../../../ibexa/segmentation/src/contracts/Query/Criterion/LogicalOr.php)                         | Composite criterion to group multiple criteria using the OR condition                                                                                                                                                                                   |
| [`Ibexa\Contracts\Segmentation\Query\Criterion\SegmentGroupCriterion`](../../../../../../ibexa/segmentation/src/contracts/Query/Criterion/SegmentGroupCriterion.php) | Find segments belonging to any of the given segment group IDs                                                                                                                                                                                           |
| [`Ibexa\Contracts\Segmentation\Query\Criterion\SourceCriterion`](../../../../../../ibexa/segmentation/src/contracts/Query/Criterion/SourceCriterion.php)             | Find segments coming from any of the given sources, for example, `cohesivo` (`Segment::SOURCE_COHESIVO`) for segments created in Cohesivo, or `raptor` (`Ibexa\Contracts\Cdp\Segmentation\SegmentSource::RAPTOR`) for segments imported from Raptor CDP |

## Segment query

A [`Ibexa\Contracts\Segmentation\Query\SegmentQuery`](../../../../../../ibexa/segmentation/src/contracts/Query/SegmentQuery.php) accepts the following optional arguments:

- `query` - a Segment Search Criterion
- `searchPhrase` - a case-insensitive string to look for in the segment name, the segment identifier, or the segment group name
- `metadataFilters` - a list of [`Ibexa\Contracts\Segmentation\Query\SegmentMetadataFilter`](../../../../../../ibexa/segmentation/src/contracts/Query/SegmentMetadataFilter.php) objects. Each filter matches segments having a metadata entry with the given `identifier`, one of the given `values`, and, if provided, the given `namespace`. A segment must match all the filters.

All arguments must match.

The result is a [`Ibexa\Contracts\Segmentation\Query\SegmentSearchResult`](../../../../../../ibexa/segmentation/src/contracts/Query/SegmentSearchResult.php) object, with a `segments` list and a `totalCount`, which is the number of returned segments. Segments are sorted by segment group name, then by segment name. Segments that the current user isn't allowed to read are excluded.

## Example

The following example finds segments created in Cohesivo, belonging to segment group 1 or 2, and having "vip" in their name, identifier, or group name:

```php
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
