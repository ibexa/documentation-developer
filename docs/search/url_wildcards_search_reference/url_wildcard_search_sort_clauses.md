---
description: URL wildcard Sort Clauses
month_change: true
---

# URL wildcard Sort Clauses

URL wildcard Sort Clauses are the sorting options for URL wildcards.
They're only supported by [URL wildcard search (`URLWildcardService::findUrlWildcards`)](url_management.md#find-url-wildcards).

All URL wildcard Sort Clauses can take the following optional argument:

- `sortDirection` - the direction of the sorting, either `SortClause::SORT_ASC` (default) or `SortClause::SORT_DESC`

|Sort Clause|Sorting based on|
|-----|-----|
|[DestinationUrl](destinationurl_url_wildcard_sort_clause.md)|Destination URL of the URL wildcard|
|[Id](id_url_wildcard_sort_clause.md)|ID of the URL wildcard|

Without Sort Clauses, the order of the results isn't defined.
