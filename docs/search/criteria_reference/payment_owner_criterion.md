---
description: Payment Owner Search Criterion
month_change: true
---

# Payment Owner Criterion

The [`Owner` Search Criterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-Payment-Payment-Query-Criterion-Owner.html) searches for payments based on the user reference.

## Arguments

- `value` - `UserReference` object or array of `UserReference` objects representing the owner(s) of the payment

## Example

### PHP

``` php
use Ibexa\Contracts\Payment\Payment\PaymentQuery;
use Ibexa\Contracts\Payment\Payment\Query\Criterion\Owner;
use Ibexa\Core\Repository\Values\User\UserReference;

$query = new PaymentQuery(
    new Owner(
        new UserReference(14)
    )
);
```

`Owner` Criterion accepts also multiple values:

``` php
use Ibexa\Contracts\Core\Repository\UserService;
use Ibexa\Contracts\Payment\Payment\PaymentQuery;
use Ibexa\Contracts\Payment\Payment\Query\Criterion\Owner;

/** @var UserService $userService */
$user1 = $userService->loadUser(12345);
$user2 = $userService->loadUserByLogin('user');

$query = new PaymentQuery(
    new Owner(
        [
            $user1,
            $user2,
        ]
    )
);
```
