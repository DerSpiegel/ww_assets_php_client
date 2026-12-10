<?php

namespace DerSpiegel\WoodWingAssetsClient;

use DateTimeImmutable;
use Psr\Http\Message\ResponseInterface;
use ReflectionClass;
use ReflectionNamedType;


abstract class Response
{
    /**
     * @param array<string, mixed> $json
     * @return array<string, mixed>
     */
    protected static function applyJsonMapping(array $json): array
    {
        $mapping = self::getJsonMapping();
        $result = [];

        foreach ($mapping as $mapFromJson) {
            // Always set by getJsonMapping(), only null when PHP instantiates the attribute itself
            if ($mapFromJson->parameter === null) {
                continue;
            }

            $parameterName = $mapFromJson->parameter->getName();
            $reflectionType = $mapFromJson->parameter->getType();
            $parameterType = ($reflectionType instanceof ReflectionNamedType) ? $reflectionType->getName() : '';
            $nameInJson = $mapFromJson->name;

            if (!isset($json[$nameInJson])) {
                continue;
            }

            $value = $json[$nameInJson];

            if (!empty($mapFromJson->conversion)) {
                if ($mapFromJson->conversion === MapFromJson::INT_TO_DATETIME) {
                    if (!is_numeric($value)) {
                        continue;
                    }

                    // Assets represents DateTime as Unix timestamp in milliseconds: 1675181108436
                    // Convert to 1675181108.436 and then to a DateTimeImmutable
                    $milliseconds = intval($value);
                    $value = DateTimeImmutable::createFromFormat(
                        'U.v',
                        sprintf('%d.%03d', intdiv($milliseconds, 1000), $milliseconds % 1000)
                    );
                } elseif ($mapFromJson->conversion === MapFromJson::STRING_TO_ACTION) {
                    $value = (is_string($value) ? AssetsAction::tryFrom($value) : null) ?? AssetsAction::Other;
                } elseif ($mapFromJson->conversion === MapFromJson::STRING_TO_ID) {
                    if (!is_string($value)) {
                        continue;
                    }

                    $value = new AssetId($value);
                }
            }

            if ($parameterType === 'array') {
                if (!is_array($value)) {
                    if (!empty($value)) {
                        $value = [$value];
                    } else {
                        continue;
                    }
                }
            } elseif ($parameterType === 'bool') {
                $value = boolval($value);
            } elseif ($parameterType === 'int') {
                if (!is_scalar($value)) {
                    continue;
                }

                $value = intval($value);
            } elseif ($parameterType === 'string') {
                if (!is_scalar($value)) {
                    continue;
                }

                $value = trim(strval($value));
            }

            $result[$parameterName] = $value;
        }

        return $result;
    }


    /**
     * Read this object's constructor parameter MapFromJson attributes
     *
     * A simple MapFromJson attribute uses the parameter name as JSON key.
     * If the JSON key differs, specify MapFromJson(name: 'JSON key').
     * If a conversion routine is to be applied, specify it like this: MapFromJson(conversion: 'intToDateTime').
     *
     * @return MapFromJson[]
     */
    protected static function getJsonMapping(): array
    {
        $mapping = [];

        $constructor = new ReflectionClass(static::class)->getConstructor();

        if ($constructor === null) {
            return $mapping;
        }

        foreach ($constructor->getParameters() as $parameter) {
            foreach ($parameter->getAttributes(MapFromJson::class) as $attribute) {
                $arguments = $attribute->getArguments();
                $name = $arguments['name'] ?? $parameter->getName();
                $conversion = $arguments['conversion'] ?? null;

                if (!is_string($name)) {
                    throw new \LogicException(sprintf('%s: MapFromJson name for parameter "%s" must be a string', static::class, $parameter->getName()));
                }

                if ($conversion !== null && !is_string($conversion)) {
                    throw new \LogicException(sprintf('%s: MapFromJson conversion for parameter "%s" must be a string', static::class, $parameter->getName()));
                }

                $mapping[] = new MapFromJson($name, $parameter, $conversion);
                break;
            }
        }

        return $mapping;
    }


    /**
     * @param array<string, mixed> $json
     */
    public static function createFromJson(array $json, ?ResponseInterface $httpResponse = null): static
    {
        $args = static::applyJsonMapping($json);

        if ($httpResponse !== null) {
            $args['httpResponse'] = $httpResponse;
        }

        return new ReflectionClass(static::class)->newInstanceArgs($args);
    }


    /**
     * Create a list of responses from a decoded JSON array of objects; non-object items are skipped
     *
     * @return list<static>
     */
    public static function createListFromJson(mixed $json): array
    {
        if (!is_array($json)) {
            return [];
        }

        $list = [];

        foreach ($json as $item) {
            if (is_array($item)) {
                $list[] = static::createFromJson(AssetsUtils::toJsonObject($item));
            }
        }

        return $list;
    }


    public static function createFromHttpResponse(ResponseInterface $httpResponse): static
    {
        return static::createFromJson(AssetsUtils::parseJsonResponse($httpResponse->getBody()), $httpResponse);
    }
}
