---
description: Site Factory MatchLanguages Criterion
month_change: true
---

# Site Factory MatchLanguages Criterion

The [`MatchLanguages` Site Factory Criterion](/api/php_api/php_api_reference/classes/Ibexa-Contracts-SiteFactory-Values-Query-Criterion-MatchLanguages.html) matches sites that use at least one of the provided languages.

A Site Factory site matches if the configuration of one of its public accesses contains one of the languages.
A siteaccess from the `page_builder.siteaccess_list` configuration matches if its languages contain one of the languages.

Only `SiteServiceInterface::loadSites()` supports this Criterion.
`PublicAccessServiceInterface::loadPublicAccesses()` ignores it and returns all public accesses.

## Arguments

- `languages` - array of language codes, for example `['eng-GB', 'fre-FR']`

## Example

``` php
use Ibexa\Contracts\SiteFactory\Values\Query\Criterion;
use Ibexa\Contracts\SiteFactory\Values\Site\SiteQuery;

$query = new SiteQuery();
$query->criteria = new Criterion\MatchLanguages(['eng-GB', 'fre-FR']);
```
