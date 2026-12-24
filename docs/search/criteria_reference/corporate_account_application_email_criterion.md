---
description: Corporate Account ApplicationEmail Search Criterion
month_change: true
---

# ApplicationEmail Criterion

The [`ApplicationEmail` Search Criterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-CorporateAccount-Values-Query-Criterion-ApplicationEmail.html) searches for applications by the email address of the applicant.

## Arguments

- `operator` - one of the `Operator` constants: `EQ`, `IN`, `LIKE`, or `CONTAINS`
- `value` - string representing the email address, or array of strings with the `IN` operator

## Example

### PHP

``` php
use Ibexa\Contracts\Core\Repository\Values\Content\Query\Criterion\Operator;
use Ibexa\Contracts\CorporateAccount\Service\ApplicationService;
use Ibexa\Contracts\CorporateAccount\Values\Query\Criterion\ApplicationEmail;

/** @var ApplicationService $applicationService */
$applications = $applicationService->getApplications(
    new ApplicationEmail(Operator::LIKE, '*@example.com')
);
```
