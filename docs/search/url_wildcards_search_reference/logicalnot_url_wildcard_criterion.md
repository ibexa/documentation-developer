---
description: URL wildcard LogicalNot Criterion
month_change: true
---

# URL wildcard LogicalNot Criterion

The [`LogicalNot` URL wildcard Criterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-Core-Repository-Values-Content-URLWildcard-Query-Criterion-LogicalNot.html) matches URL wildcards if the provided Criterion doesn't match.

## Arguments

- `criterion` - a URL wildcard Criterion

## Example

``` php
use Ibexa\Contracts\Core\Repository\Values\Content\URLWildcard\Query\Criterion;
use Ibexa\Contracts\Core\Repository\Values\Content\URLWildcard\URLWildcardQuery;

$query = new URLWildcardQuery();
$query->filter = new Criterion\LogicalNot(
    new Criterion\Type(true)
);
```
