---
description: Corporate Account ApplicationState Search Criterion
month_change: true
---

# ApplicationState Criterion

The [`ApplicationState` Search Criterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-CorporateAccount-Values-Query-Criterion-ApplicationState.html) searches for applications by their state.

## Arguments

- `operator` - one of the `Operator` constants: `EQ` or `IN`
- `value` - string representing the state: `new`, `accept`, `on_hold`, or `reject`, or array of strings with the `IN` operator

## Example

### PHP

``` php
use Ibexa\Contracts\Core\Repository\Values\Content\Query\Criterion\Operator;
use Ibexa\Contracts\CorporateAccount\Service\ApplicationService;
use Ibexa\Contracts\CorporateAccount\Values\Query\Criterion\ApplicationState;

/** @var ApplicationService $applicationService */
$applications = $applicationService->getApplications(
    new ApplicationState(Operator::IN, ['new', 'on_hold'])
);
```
