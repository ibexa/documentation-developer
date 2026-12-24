---
description: Corporate Account ApplicationName Search Criterion
month_change: true
---

# ApplicationName Criterion

The [`ApplicationName` Search Criterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-CorporateAccount-Values-Query-Criterion-ApplicationName.html) searches for applications by the name of the company they're for.

## Arguments

- `operator` - one of the `Operator` constants: `EQ`, `IN`, `LIKE`, or `CONTAINS`
- `value` - string representing the company name, or array of strings with the `IN` operator

## Example

### PHP

``` php
use Ibexa\Contracts\Core\Repository\Values\Content\Query\Criterion\Operator;
use Ibexa\Contracts\CorporateAccount\Service\ApplicationService;
use Ibexa\Contracts\CorporateAccount\Values\Query\Criterion\ApplicationName;

/** @var ApplicationService $applicationService */
$applications = $applicationService->getApplications(
    new ApplicationName(Operator::LIKE, 'Acme*')
);
```
