---
description: Corporate Account CompanyStatus Search Criterion
month_change: true
---

# CompanyStatus Criterion

The [`CompanyStatus` Search Criterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-CorporateAccount-Values-Query-Criterion-CompanyStatus.html) searches for companies by their status, active or not.

## Arguments

- `operator` - one of the `Operator` constants: `EQ` or `IN`
- `value` - boolean, `true` for active companies and `false` for inactive ones

## Example

### PHP

``` php
use Ibexa\Contracts\Core\Repository\Values\Content\Query\Criterion\Operator;
use Ibexa\Contracts\CorporateAccount\Service\CompanyService;
use Ibexa\Contracts\CorporateAccount\Values\Query\Criterion\CompanyStatus;

/** @var CompanyService $companyService */
$companies = $companyService->getCompanies(
    new CompanyStatus(Operator::EQ, true)
);
```
