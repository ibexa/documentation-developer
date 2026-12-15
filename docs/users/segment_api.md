---
description: You can use PHP API to get segment information, create and manage segments, and assign users to them.
---

# Segment API

Segments enable you to profile the content displayed to specific users.

To manage segments, use the `SegmentationService`.

!!! note

    Segments in the API are represented as **Audiences** in the back office.

## Getting segment information

To load a segment group, use `SegmentationService::loadSegmentGroupByIdentifier()`.
Get all segments assigned to the group with `SegmentationService::loadSegmentsAssignedToGroup()`:

``` php
[[= include_code('code_samples/api/public_php_api/src/Command/SegmentCommand.php', 52, 58, remove_indent=True) =]]
```

Similarly, you can load a segment by using `SegmentationService::loadSegmentByIdentifier()`:

``` php
[[= include_code('code_samples/api/public_php_api/src/Command/SegmentCommand.php', 60, 60, remove_indent=True) =]]
```

## Checking assignment

You can check whether a user is assigned to a segment with `SegmentationService::isUserAssignedToSegment()`:

``` php
[[= include_code('code_samples/api/public_php_api/src/Command/SegmentCommand.php', 64, 68, remove_indent=True) =]]
```

## Assigning users

To assign a user to a segment, use `SegmentationService::assignUserToSegment()`:

``` php
[[= include_code('code_samples/api/public_php_api/src/Command/SegmentCommand.php', 62, 62, remove_indent=True) =]]
```

## Creating segments

Each segment must be assigned to a segment group.

To create a segment group, use `SegmentationService::createSegmentGroup()` and provide it with a `SegmentGroupCreateStruct`:

``` php
[[= include_code('code_samples/api/public_php_api/src/Command/SegmentCommand.php', 36, 42, remove_indent=True) =]]
```

To add a segment, use `SegmentationService::createSegment()` and provide it with a `SegmentCreateStruct`, which takes an existing group as one of the parameters:

``` php
[[= include_code('code_samples/api/public_php_api/src/Command/SegmentCommand.php', 44, 50, remove_indent=True) =]]
```

## Updating segments

To update a segment or a segment group, use `SegmentationService::updateSegment()` or `SegmentationService::updateSegmentGroup()` and provide it with `SegmentUpdateStruct` or `SegmentGroupUpdateStruct`.

## Deleting segments

To delete a segment or a segment group, use `SegmentationService::removeSegment()` or `SegmentationService::removeSegmentGroup()`:

``` php
[[= include_code('code_samples/api/public_php_api/src/Command/SegmentCommand.php', 70, 70, remove_indent=True) =]]
```

## Finding segments

To search for segments, use `SegmentationService::findSegments()` and provide it with a `SegmentQuery`.
You can combine Search Criteria, such as segment groups or sources, with a search phrase and metadata filters:

``` php
use Ibexa\Contracts\Segmentation\Query\Criterion\SegmentGroupCriterion;
use Ibexa\Contracts\Segmentation\Query\SegmentQuery;

$result = $segmentationService->findSegments(
    new SegmentQuery(
        query: new SegmentGroupCriterion([1, 2]),
        searchPhrase: 'vip'
    )
);

foreach ($result->segments as $segment) {
    echo $segment->getName() . PHP_EOL;
}
```

For the list of available Search Criteria and query options, see [Segment Search Criteria reference](segment_criteria.md).
