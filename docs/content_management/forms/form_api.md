---
description: You can use PHP API to get, create and delete form submissions.
---

# Form API

## Form submissions

To manage form submissions created in the [Form Builder](form_builder_guide.md), use [`FormSubmissionServiceInterface`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-FormBuilder-FormSubmission-FormSubmissionServiceInterface.html).

!!! tip "Restricting access to form submissions"

    By default, back office users with access to the form content item can access the form submissions.
    
    If your form submissions require stricter access control than the form itself, you can introduce a [dedicated policy that manages access to submission data](custom_policies.md#restrict-access-to-form-submissions).

### Getting form submissions

To get existing form submissions, use [`FormSubmissionServiceInterface::loadByContent()`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-FormBuilder-FormSubmission-FormSubmissionServiceInterface.html#method_loadByContent) (which takes a [`ContentInfo`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-Core-Repository-Values-Content-ContentInfo.html) object as parameter), or [`FormSubmissionServiceInterface::loadById()`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-FormBuilder-FormSubmission-FormSubmissionServiceInterface.html#method_loadById).

``` php
[[= include_code('code_samples/api/public_php_api/src/Command/FormSubmissionCommand.php', 53, 53, remove_indent=True) =]]
```

Through this [`FormSubmissionList`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-FormBuilder-FieldType-Model-FormSubmissionList.html) object, you can get information about submissions, such as their total number, and submission contents.

``` php
[[= include_code('code_samples/api/public_php_api/src/Command/FormSubmissionCommand.php', 55, 63, remove_indent=True) =]]
```

### Creating form submissions

To create a form submission, use the [`FormSubmissionServiceInterface::create()`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-FormBuilder-FormSubmission-FormSubmissionServiceInterface.html#method_create) method.

This method takes:

- the `ContentInfo` object of the content item containing the form
- the language code
- the value of the field containing the form
- the array of form field values

``` php
[[= include_code('code_samples/api/public_php_api/src/Command/FormSubmissionCommand.php', 39, 51, remove_indent=True) =]]
```

### Deleting form submissions

You can delete a form submission by using the [`FormSubmissionServiceInterface::delete()`](/api/php_api/php_api_reference/classes/Ibexa-Contracts-FormBuilder-FormSubmission-FormSubmissionServiceInterface.html#method_delete) method.

``` php
[[= include_code('code_samples/api/public_php_api/src/Command/FormSubmissionCommand.php', 65, 66, remove_indent=True) =]]
```
