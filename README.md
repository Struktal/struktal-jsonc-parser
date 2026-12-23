# Struktal JSONC Parser

A PHP library that converts JSONC (JSON with comments) into valid JSON.

## Installation

```bash
composer require struktal/struktal-jsonc-parser
```

## Usage

```php
use struktal\JSONCParser\JSONCParser;

$json = (new JSONCParser())->parse("{
    // A single-line comment
    \"name\": \"Example\", /* A block comment */
    \"enabled\": true
}");
```

The parser removes single-line (`//`) and block (`/* ... */`) comments outside JSON strings, then validates the result as JSON without decoding it into a PHP value.
An invalid JSONC throws a `JsonException`. PHP 8.3 or newer is required.
Trailing commas are not supported.

## License

This software is licensed under the MIT license. See the [LICENSE](./LICENSE) file for more information.
