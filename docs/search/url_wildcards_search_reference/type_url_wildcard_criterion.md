---
description: URL wildcard Type Criterion
month_change: true
---

# URL wildcard Type Criterion

The [`Type` URL wildcard Criterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-Core-Repository-Values-Content-URLWildcard-Query-Criterion-Type.html) matches URL wildcards by their type, Forward or Direct.

## Arguments

- `forward` - boolean, `true` for Forward URL wildcards, which redirect to the destination URL, `false` for Direct ones, which display the destination at the wildcard URL

## Example

``` php
use Ibexa\Contracts\Core\Repository\Values\Content\URLWildcard\Query\Criterion;
use Ibexa\Contracts\Core\Repository\Values\Content\URLWildcard\URLWildcardQuery;

$query = new URLWildcardQuery();
$query->filter = new Criterion\Type(true);
```
