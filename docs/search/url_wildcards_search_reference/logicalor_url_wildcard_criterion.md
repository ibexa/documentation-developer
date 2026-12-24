---
description: URL wildcard LogicalOr Criterion
month_change: true
---

# URL wildcard LogicalOr Criterion

The [`LogicalOr` URL wildcard Criterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-Core-Repository-Values-Content-URLWildcard-Query-Criterion-LogicalOr.html) matches URL wildcards if at least one of the provided Criteria matches.

## Arguments

- `criteria` - array of URL wildcard Criteria

## Example

``` php
use Ibexa\Contracts\Core\Repository\Values\Content\URLWildcard\Query\Criterion;
use Ibexa\Contracts\Core\Repository\Values\Content\URLWildcard\URLWildcardQuery;

$query = new URLWildcardQuery();
$query->filter = new Criterion\LogicalOr([
    new Criterion\SourceUrl('pictures/'),
    new Criterion\DestinationUrl('media/images/'),
]);
```
