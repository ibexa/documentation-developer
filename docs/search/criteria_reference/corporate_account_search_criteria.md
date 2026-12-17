---
description: Corporate Account Search Criteria
month_change: true
---

# Corporate Account Search Criteria reference

In Corporate Account, companies, members, and applications are content items.
They're searched with [`SearchService`](search_api.md#searchservice), so you can filter them with any [Search Criterion](search_criteria_reference.md) and sort them with any [Sort Clause](sort_clause_reference.md).

The following methods accept a criterion as `filter` argument, and sort clauses, limit, and offset:

- [`CompanyService::getCompanies()`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-CorporateAccount-Service-CompanyService.html#method_getCompanies) searches for companies
- [`ApplicationService::getApplications()`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-CorporateAccount-Service-ApplicationService.html#method_getApplications) searches for applications
- [`MemberService::getCompanyMembers()`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-CorporateAccount-Service-MemberService.html#method_getCompanyMembers) searches for the members of a company

Each method combines your criterion with a criterion on the content type, so it returns only companies, applications, or members of the given company.

The following Criteria are specific to companies and applications.
Members have no specific Criteria.

## Company Search Criteria

|Search Criterion|Search based on|
|-----|-----|
|[CompanyName](corporate_account_company_name_criterion.md)|Company name|
|[CompanyStatus](corporate_account_company_status_criterion.md)|Whether the company is active|

## Application Search Criteria

|Search Criterion|Search based on|
|-----|-----|
|[ApplicationEmail](corporate_account_application_email_criterion.md)|Email address of the applicant|
|[ApplicationName](corporate_account_application_name_criterion.md)|Name of the company in the application|
|[ApplicationState](corporate_account_application_state_criterion.md)|State of the application|
