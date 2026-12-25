# Symbol attribute type

Create a symbol attribute type that enables for the efficient representation of string-based values while enforcing their format in product specifications.

In product specifications, the symbol attribute type enables the efficient representation of string-based data and enforces their format.

This feature allows you to store standard product identifiers (such as EAN or ISBN) in the [product catalog](../../product_catalog_guide/index.md).

## Build-in symbol attribute formats

The built-in symbol attribute formats in `ibexa/product-catalog-symbol-attribute` are listed below:

| Name                                   | Description                                                                               | Example           |
| -------------------------------------- | ----------------------------------------------------------------------------------------- | ----------------- |
| Generic                                | Accepts any string value                                                                  | #FR1.2            |
| Generic (alphabetic characters only)   | Accepts any string value that contains only letters                                       | ABCD              |
| Generic (digits only)                  | Accepts any string value that contains only digits                                        | 123456            |
| Generic (alphanumeric characters only) | Accepts any string value that contains only letters or digits                             | 2N6405G           |
| Generic (hexadecimal digits only)      | Accepts any string value that contains only hexadecimal digits (digits or A-F characters) | DEADBEEF          |
| EAN-8                                  | European Article Number (8 characters)                                                    | 96385074          |
| EAN-13                                 | European Article Number (13 characters)                                                   | 5023920187205     |
| EAN-14                                 | European Article Number (14 characters)                                                   | 12345678901231    |
| ISBN-10                                | International Standard Book Number (10 characters)                                        | 0-19-852663-6     |
| ISBN-13                                | International Standard Book Number (13 characters)                                        | 978-1-86197-876-9 |

> **Caution: Caution**
>
> Maximum length of the symbol value is 160 characters.

## Create custom symbol attribute format

Under the `ibexa_product_catalog_symbol_attribute.formats` key, you can use configuration to create your own symbol format.

See the example below:

```yaml
ibexa_product_catalog_symbol_attribute:
    formats:
        manufacturer_part_number:
            name: 'Manufacturer Part Number'
            pattern: '/^[A-Z]{3}-\d{5}$/'
            examples:
                - 'RPI-14645'
                - 'MSS-24827'
                - 'SEE-15444'
```

This following example specifies the format for a "Manufacturer Part Number", defined with the `manufacturer_part_number` identifier.

The pattern is specified using a regular expression. According to the pattern option, the attribute value:

- must be a string
- begins with three capital letters (A-Z), followed by a hyphen ("-")
- ends with five digits (0-9), with no other characters before or after

Certain formats, such as the International Standard Book Number (ISBN-10) and the European Article Number (EAN-13), contain checksum digits and are self-validating.

To validate checksum of symbol:

1. Create a class implementing the [`\Ibexa\Contracts\ProductCatalogSymbolAttribute\Value\ChecksumInterface`](../../../../../../ibexa/product-catalog-symbol-attribute/src/contracts/Value/ChecksumInterface.php) interface.

2. Register the class as a service using the `ibexa.product_catalog.attribute.symbol.checksum` tag and specify the format identifier using the `format` attribute.

See below the example implementation of checksum validation using Luhn formula:

```php
<?php

declare(strict_types=1);

namespace App\PIM\Symbol\Format\Checksum;

use Ibexa\Contracts\ProductCatalog\Values\AttributeDefinitionInterface;
use Ibexa\Contracts\ProductCatalogSymbolAttribute\Value\ChecksumInterface;

final class LuhnChecksum implements ChecksumInterface
{
    public function validate(
        AttributeDefinitionInterface $attributeDefinition,
        string $value
    ): bool {
        $digits = $this->getDigits($value);

        $count = count($digits);
        $total = 0;
        for ($i = $count - 2; $i >= 0; $i -= 2) {
            $digit = $digits[$i];
            if ($i % 2 === 0) {
                $digit *= 2;
            }

            $total += $digit > 9 ? $digit - 9 : $digit;
        }

        $checksum = $digits[$count - 1];

        return $total + $checksum === 0;
    }

    /**
     * Returns an array of digits from the given value (skipping any formatting characters).
     *
     * @return int[]
     */
    private function getDigits(string $value): array
    {
        $chars = array_filter(
            str_split($value),
            static fn (string $char): bool => $char !== '-'
        );

        return array_map(intval(...), array_values($chars));
    }
}
```

Example service definition:

```yaml
services:
    App\PIM\Symbol\Format\Checksum\LuhnChecksum:
        tags:
            -   name: ibexa.product_catalog.attribute.symbol.checksum
                format: my_format
```

The format attribute (`my_format`) is the identifier used under the `ibexa_product_catalog_symbol_attribute.formats` key.

## Search for products with given symbol attribute

You can use `SymbolAttribute` Search Criterion to find products by symbol attribute:

For more information, see [SymbolAttribute Criterion](../../../search/criteria_reference/symbolattribute_criterion/index.md).
