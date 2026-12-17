---
description: URL wildcard SourceUrl Criterion
month_change: true
---

# URL wildcard SourceUrl Criterion

The [`SourceUrl` URL wildcard Criterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-Core-Repository-Values-Content-URLWildcard-Query-Criterion-SourceUrl.html) matches URL wildcards whose source URL, the wildcard pattern, contains the provided string.

## Arguments

- `sourceUrl` - string that the source URL must contain

## Example

``` php
use Ibexa\Contracts\Core\Repository\Values\Content\URLWildcard\Query\Criterion;
use Ibexa\Contracts\Core\Repository\Values\Content\URLWildcard\URLWildcardQuery;

$query = new URLWildcardQuery();
$query->filter = new Criterion\SourceUrl('pictures/');
```
