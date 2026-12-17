---
description: URL wildcard Search Criteria help define and fine-tune search queries for URL wildcards.
month_change: true
---

# URL wildcard Search Criteria reference

URL wildcard Search Criteria are only supported by [URL wildcard search (`URLWildcardService::findUrlWildcards`)](url_management.md#find-url-wildcards).

Set a Criterion as the `filter` of a [`URLWildcardQuery`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-Core-Repository-Values-Content-URLWildcard-URLWildcardQuery.html).
The `filter` is required: to get all URL wildcards, use [MatchAll](matchall_url_wildcard_criterion.md).

|URL wildcard Criterion|Search based on|
|-----|-----|
|[DestinationUrl](destinationurl_url_wildcard_criterion.md)|Destination URL contains a string|
|[LogicalAnd](logicaland_url_wildcard_criterion.md)|Matches if all the provided Criteria match|
|[LogicalNot](logicalnot_url_wildcard_criterion.md)|Matches if the provided Criterion doesn't match|
|[LogicalOr](logicalor_url_wildcard_criterion.md)|Matches if at least one of the provided Criteria matches|
|[MatchAll](matchall_url_wildcard_criterion.md)|Matches all URL wildcards|
|[MatchNone](matchnone_url_wildcard_criterion.md)|Matches no URL wildcards|
|[SourceUrl](sourceurl_url_wildcard_criterion.md)|Source URL (wildcard pattern) contains a string|
|[Type](type_url_wildcard_criterion.md)|Type: Forward or Direct|

For the sorting options, see [URL wildcard Sort Clauses](url_wildcard_search_sort_clauses.md).
