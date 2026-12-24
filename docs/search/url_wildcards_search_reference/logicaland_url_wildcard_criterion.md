---
description: URL wildcard LogicalAnd Criterion
month_change: true
---

# URL wildcard LogicalAnd Criterion

The [`LogicalAnd` URL wildcard Criterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-Core-Repository-Values-Content-URLWildcard-Query-Criterion-LogicalAnd.html) matches URL wildcards if all the provided Criteria match.

## Arguments

- `criteria` - array of URL wildcard Criteria

## Example

``` php
use Ibexa\Contracts\Core\Repository\Values\Content\URLWildcard\Query\Criterion;
use Ibexa\Contracts\Core\Repository\Values\Content\URLWildcard\URLWildcardQuery;

$query = new URLWildcardQuery();
$query->filter = new Criterion\LogicalAnd([
    new Criterion\SourceUrl('pictures/'),
    new Criterion\Type(true),
]);
```
