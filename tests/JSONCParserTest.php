<?php

use struktal\JSONCParser\JSONCParser;

test("Remove comments outside strings and return valid JSON", function() {
    $jsonc = "{
    // Line comment
    \"url\": \"https://example.com/*not a comment*/\",
    /* Block comment */
    \"text\": \"Test text \\\"// not a comment\\\"\"
}";

    $json = (new JSONCParser())->parse($jsonc);

    expect(json_decode($json, true, 512, JSON_THROW_ON_ERROR))->toBe([
        "url" => "https://example.com/*not a comment*/",
        "text" => "Test text \"// not a comment\"",
    ]);
});

test("Support comments between JSON tokens", function() {
    $json = (new JSONCParser())->parse("[1/* comment */, // comment" . PHP_EOL . "2]");

    expect(json_decode($json, true, 512, JSON_THROW_ON_ERROR))->toBe([1, 2]);
});

test("Reject unterminated block comments", function() {
    expect(fn() => (new JSONCParser())->parse("{\"value\": 1 /* unfinished"))
        ->toThrow(JsonException::class, "Unterminated block comment");
});

test("Reject invalid JSON and trailing commas", function(string $jsonc) {
    expect(fn() => (new JSONCParser())->parse($jsonc))->toThrow(JsonException::class);
})->with([
    "{\"value\": }",
    "[1, 2,]",
    "{\"value\": 1,}",
]);
