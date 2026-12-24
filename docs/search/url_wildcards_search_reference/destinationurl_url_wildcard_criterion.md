---
description: URL wildcard DestinationUrl Criterion
month_change: true
---

# URL wildcard DestinationUrl Criterion

The [`DestinationUrl` URL wildcard Criterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-Core-Repository-Values-Content-URLWildcard-Query-Criterion-DestinationUrl.html) matches URL wildcards whose destination URL contains the provided string.

## Arguments

- `destinationUrl` - string that the destination URL must contain

## Example

``` php
use Ibexa\Contracts\Core\Repository\Values\Content\URLWildcard\Query\Criterion;
use Ibexa\Contracts\Core\Repository\Values\Content\URLWildcard\URLWildcardQuery;

$query = new URLWildcardQuery();
$query->filter = new Criterion\DestinationUrl('media/images/');
```
