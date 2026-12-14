<?php declare(strict_types=1);

function prependV2(array &$openApi): void
{
    $v2Prefix = '/api/ibexa/v2';
    $updatedOpenApiPaths = [];
    foreach ($openApi['paths'] as $path => $pathMethods) {
        foreach ($pathMethods as $method => $methodDefinition) {
            if (array_key_exists('x-apiplatform-tag', $methodDefinition) && in_array('v3', $methodDefinition['x-apiplatform-tag'])) {
                $updatedOpenApiPaths[$path] = $pathMethods;
                continue 2;
            }
        }
        if (str_starts_with($path, $v2Prefix . '/')) {
            $updatedOpenApiPaths[$path] = $pathMethods;
        } else {
            $updatedOpenApiPaths[$v2Prefix . $path] = $pathMethods;
        }
    }
    unset($openApi['servers']);
    $openApi['paths'] = $updatedOpenApiPaths;
}

$openApi = yaml_parse_file('openapi.yaml');
prependV2($openApi);
yaml_emit_file('openapi.yaml', $openApi);

$openApiJson = json_decode(file_get_contents('openapi.json'), true);
prependV2($openApiJson);
file_put_contents('openapi.json', json_encode($openApiJson, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
