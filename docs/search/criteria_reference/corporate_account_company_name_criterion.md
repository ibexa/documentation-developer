---
description: Corporate Account CompanyName Search Criterion
month_change: true
---

# CompanyName Criterion

The [`CompanyName` Search Criterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-CorporateAccount-Values-Query-Criterion-CompanyName.html) searches for companies by their name.

## Arguments

- `operator` - one of the `Operator` constants: `EQ`, `IN`, `LIKE`, or `CONTAINS`
- `value` - string representing the company name, or array of strings with the `IN` operator

## Example

### PHP

``` php
use Ibexa\Contracts\Core\Repository\Values\Content\Query\Criterion\Operator;
use Ibexa\Contracts\CorporateAccount\Service\CompanyService;
use Ibexa\Contracts\CorporateAccount\Values\Query\Criterion\CompanyName;

/** @var CompanyService $companyService */
$companies = $companyService->getCompanies(
    new CompanyName(Operator::LIKE, 'Acme*')
);
```
