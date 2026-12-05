# Customize Raptor CDP data

Data customization in Raptor CDP.

Editions: Experience

You can customize user, content, and product data exported to CDP and you can control what field type information you want to export. By default, custom field types have basic export functionality. It casts their `Value` object to string, thanks to `\Stringable` implementation.

## Export additional user data

You can extend user data exported to CDP by attaching custom information, for example user content fields or user preferences. Use it for advanced customer segmentation and recommendations in marketing campaigns.

To add custom data to user exports, create a class that extends [`\Ibexa\Contracts\Cdp\Export\User\AbstractUserItemProcessor`](../../../../../ibexa/cdp/src/contracts/Export/User/AbstractUserItemProcessor.php) and implement the `doProcess()` method. The base class handles user field validation and provides helper methods for working with user content.

The following example adds a custom date of birth field to the exported data:

```php
<?php declare(strict_types=1);

namespace App\Export\User;

use Ibexa\Contracts\Cdp\Export\User\AbstractUserItemProcessor;
use Ibexa\Contracts\Core\Repository\Values\Content\Content;
use Ibexa\Core\FieldType\Date\Value as DateValue;
use InvalidArgumentException;

final class DateOfBirthUserItemProcessor extends AbstractUserItemProcessor
{
    public function __construct(
        private readonly string $dateOfBirthFieldIdentifier,
        string $userFieldTypeIdentifier
    ) {
        parent::__construct($userFieldTypeIdentifier);
    }

    protected function doProcess(
        array $processedItemData,
        Content $userContent
    ): array {
        $userField = $this->getUserField($userContent);

        if (null === $userField) {
            throw new InvalidArgumentException('Content does not contain user field');
        }

        $dateOfBirth = '';
        $dateOfBirthField = $userContent->getField($this->dateOfBirthFieldIdentifier);

        if ($dateOfBirthField !== null
            && $dateOfBirthField->value instanceof DateValue
            && $dateOfBirthField->value->date !== null
        ) {
            $dateOfBirth = $dateOfBirthField->value->date->format('Y-m-d');
        }

        return array_merge(
            $processedItemData,
            [
                'date_of_birth' => $dateOfBirth,
            ]
        );
    }
}
```

Register your processor as a Symfony service and tag it with `ibexa.cdp.export.user.item_processor`:

```yaml
services:

    App\Export\User\DateOfBirthUserItemProcessor:
        parent: Ibexa\Contracts\Cdp\Export\User\AbstractUserItemProcessor
        arguments:
            $dateOfBirthFieldIdentifier: 'date_of_birth'
        tags:
            - { name: 'ibexa.cdp.export.user.item_processor', priority: 100 }
```

The `priority` parameter controls the order of execution when multiple processors are registered. Higher priority values run first. Your custom processor can modify the data returned from the previous processors, for example by adding new entries or modifying the existing ones.

The exported user data includes your custom fields:

```json
{
    "date_of_birth": "2000-01-01",
    "id": 1,
    "login": "example",
    "email": "example@example.org",
    "name": "John Doe",
}
```

## Export field types

Field types are exported with metadata, for example, ID, field definition name, type, or value. You can also provide your own [`\Ibexa\Contracts\Cdp\Export\Content\FieldProcessorInterface`](../../../../../ibexa/cdp/src/contracts/Export/Content/FieldProcessorInterface.php) instance to extend metadata. The provided implementation has to be defined as a service and tagged with `ibexa.cdp.export.content.field_processor`. Additionally, you can specify `priority` to override the default behavior. All system Field Processors use `-100` priority, and any higher priority value overrides them.

The interface is plain and has two methods that you need to provide:

- **supports** - decides whether your `FieldProcessor` can work with the `Field` instance.
- **process** - takes `Field` instance and then returns a flat array of scalar values that are combined with the payload data. ​ A common field type is serialized to:

```json
{
    "field_measurement_simple_id": 1792,
    "field_measurement_simple_type": "ibexa_measurement",
    "field_measurement_simple_language_code": "eng-GB",
    "field_measurement_simple_value_measurement": "data transfer rate",
    "field_measurement_simple_value_unit_identifier": "megabyte per second",
    "field_measurement_simple_value_unit_symbol": "MB/s",
    "field_measurement_simple_value_unit_is_base": false,
    "field_measurement_simple_value_base_unit_identifier": "bit per second",
    "field_measurement_simple_value_base_unit_symbol": "bit/s",
    "field_measurement_simple_value_simple": 100,
    "field_measurement_simple_value_simple_base_unit": 800000000
}
```

Field identifier is a prefix that is automatically added to each key. You can only use scalar values.

### Built in Field Processors for custom field types

You can provide your own CDP export functionality by using one of the system Field Processors:

#### `\Ibexa\Cdp\Export\Content\FieldProcessor\SkippingFieldProcessor`

It results in the field type being excluded from the exported payload. To avoid adding the field type data to the payload, register a new service as follows: ​

```yaml
custom_fieldtype.cdp.export.field_processor:
    class: Ibexa\Cdp\Export\Content\FieldProcessor\SkippingFieldProcessor
    autoconfigure: false
    arguments:
        $fieldTypeIdentifier: custom_fieldtype
    tags:
        - { name: 'ibexa.cdp.export.content.field_processor', priority: 0 }
```

## Export field type values

To customize export of field type values, provide your own [`\Ibexa\Contracts\Cdp\Export\Content\FieldValueProcessorInterface`](../../../../../ibexa/cdp/src/contracts/Export/Content/FieldValueProcessorInterface.php) instance. New implementation has to be registered as a service manually or by using autoconfiguration. The service has to use the tag `ibexa.cdp.export.content.field_value_processor`. You can also provide `priority` property to override other Field Value Processors.

- `FieldValueProcessorInterface::process` - takes `Field` instance and returns an `array` with scalar values that are applied to export data payload. If the field type returns a single value, provides a `value` key in the array. You can return multiple values.
- `FieldValueProcessorInterface::supports` - decides whether `FieldValueProcessor` can work with the `Field`. ​

### Built in Field Value Processors for custom field types

Several system Field Value Processors either work by default or can be registered for custom field types:

#### `\Ibexa\Cdp\Export\Content\FieldValueProcessor\CastToStringFieldValueProcessor`

This Processor is a default one, as long as no other Processor with higher priority is registered. It makes `\Stringable` implementation of the field type `\Ibexa\Core\FieldType\Value` object to use it as a value in the final payload.

#### `\Ibexa\Cdp\Export\Content\FieldValueProcessor\JsonHashFieldValueProcessor`

This Processor generates JSON data from hash representation of the field type (it uses [`\Ibexa\Contracts\Core\FieldType\FieldType::toHash`](../../../../../ibexa/core/src/contracts/FieldType/FieldType.php) method).

> **Caution: Caution**
>
> CDP doesn't support column mapping, which allows you to match records on JSON data directly.

To use `JsonHashFieldValueProcessor`, you need to register a new service: ​

```yaml
custom_fieldtype.cdp.export.field_processor:
    class: Ibexa\Cdp\Export\Content\FieldValueProcessor\JsonHashFieldValueProcessor
    autoconfigure: false
    arguments:
        $fieldTypeIdentifier: custom_fieldtype
    tags:
        - { name: 'ibexa.cdp.export.content.field_value_processor', priority: 0 }
```
