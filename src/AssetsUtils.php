<?php

namespace DerSpiegel\WoodWingAssetsClient;

use DerSpiegel\WoodWingAssetsClient\Exception\AssetsException;
use Twig\Environment;
use Twig\Extension\EscaperExtension;
use Twig\Extension\SandboxExtension;
use Twig\Loader\ArrayLoader;
use Twig\Runtime\EscaperRuntime;
use Twig\Sandbox\SecurityPolicy;
use Twig\TemplateWrapper;
use Uri\Rfc3986\Uri;


/**
 * Class AssetsUtils
 * @package DerSpiegel\WoodWingAssetsClient
 */
class AssetsUtils
{
    /**
     * Parse JSON response string into array, throw exception on error response
     *
     * @see https://helpcenter.woodwing.com/hc/en-us/articles/360041851272-Assets-Server-REST-API-error-handling
     * @return array<string, mixed>
     */
    public static function parseJsonResponse(string $jsonString): array
    {
        $json = json_decode($jsonString, true, 512, JSON_THROW_ON_ERROR);

        if (!is_array($json)) {
            throw new AssetsException(sprintf('%s: JSON response is not an object', __METHOD__));
        }

        if (isset($json['errorcode'], $json['message']) && is_scalar($json['message']) && is_scalar($json['errorcode'])) {
            throw AssetsException::createFromCode(strval($json['message']), intval($json['errorcode']));
        }

        return self::toJsonObject($json);
    }


    /**
     * Narrow a decoded JSON value to a JSON object (string-keyed array), or an empty array if it is not an array
     *
     * @return array<string, mixed>
     */
    public static function toJsonObject(mixed $value): array
    {
        if (!is_array($value)) {
            return [];
        }

        /** @var array<string, mixed> $value */
        return $value;
    }


    /**
     * @param array<string, mixed> $data
     */
    public static function buildGetUrl(Uri $url, array $data = []): Uri
    {
        // Keep existing query string if present

        $dataFromUrl = [];
        $urlQuery = $url->getQuery();

        if (!empty($urlQuery)) {
            parse_str($urlQuery, $dataFromUrl);
        }

        return $url->withQuery(http_build_query(array_merge($dataFromUrl, $data)));
    }


    /**
     * @param array<string, mixed> $updateMetadata
     * @param array<string, mixed> $currentMetadata
     */
    public static function cleanUpUnchangedMetadataFields(array &$updateMetadata, array $currentMetadata): void
    {
        foreach ($updateMetadata as $key => $newValue) {
            $currentField = $currentMetadata[$key] ?? null;

            if (is_array($currentField) && isset($currentField['value'])) {
                // case of dates, sizes, and any formatted metadata fields
                $oldValue = $currentField['value'];
            } elseif (isset($currentMetadata[$key])) {
                // all other cases
                $oldValue = $currentMetadata[$key];
            } else {
                // is not defined at all yet
                $oldValue = null;
            }

            $isArray = is_array($oldValue) || is_array($newValue);

            if ($isArray) {
                // Special handling for arrays of values: We don't care about the order of values

                $oldValues = self::metadataValueToStringList($oldValue);
                $newValues = self::metadataValueToStringList($newValue);

                if ((count($oldValues) === count($newValues)) && empty(array_diff($oldValues, $newValues))) {
                    unset($updateMetadata[$key]);
                }
            } else {
                // String representations should be good to compare (?)

                if (self::metadataValueToString($oldValue) === self::metadataValueToString($newValue)) {
                    unset($updateMetadata[$key]);
                }
            }
        }
    }


    /**
     * Unique string representations of a metadata value; an empty scalar value results in an empty list
     *
     * @return string[]
     */
    private static function metadataValueToStringList(mixed $value): array
    {
        if (is_array($value)) {
            return array_unique(array_map(self::metadataValueToString(...), $value));
        }

        $string = self::metadataValueToString($value);

        return ($string === '') ? [] : [$string];
    }


    private static function metadataValueToString(mixed $value): string
    {
        if (is_scalar($value) || $value === null || $value instanceof \Stringable) {
            return (string)$value;
        }

        return json_encode($value, JSON_THROW_ON_ERROR);
    }


    /**
     * Escape a query term for use with Elasticsearch
     *
     * @see https://stackoverflow.com/questions/33845230/escape-elasticsearch-special-characters-in-php
     * @see https://www.elastic.co/guide/en/elasticsearch/reference/5.5/query-dsl-query-string-query.html#_reserved_characters
     */
    public static function escapeForElasticsearch(string $queryTerm): string
    {
        /** @var list<string> $keys */
        static $keys = [];
        /** @var list<string> $values */
        static $values = [];

        if (empty($keys)) {
            $replacements = [
                ">" => "", // cannot be safely encoded
                "<" => "", // cannot be safely encoded
                "\\" => "\\\\", // must be done first to not double encode later backslashes!
                "+" => "\\+",
                "-" => "\\-",
                "=" => "\\=",
                "&" => "\\&",
                "|" => "\\|",
                "!" => "\\!",
                "(" => "\\(",
                ")" => "\\)",
                "{" => "\\{",
                "}" => "\\}",
                "[" => "\\[",
                "]" => "\\]",
                "^" => "\\^",
                "\"" => "\\\"",
                "~" => "\\~",
                "*" => "\\*",
                "?" => "\\?",
                ":" => "\\:",
                "/" => "\\/",
            ];

            $keys = array_keys($replacements);
            $values = array_values($replacements);
        }

        return str_replace($keys, $values, $queryTerm);
    }


    /**
     * Invalid file name characters in Assets Server
     * @see https://helpcenter.woodwing.com/hc/en-us/articles/360042269611-Invalid-file-name-characters-in-Assets-Server
     * @return string[]
     */
    public static function getInvalidFilenameCharacters(): array
    {
        return ['\\', '/', ':', '*', '?', '"', '<', '>', '|', '#', ';'];
    }


    public static function replaceInvalidFilenameCharacters(string $subject, string $replace): string
    {
        return str_replace(self::getInvalidFilenameCharacters(), $replace, $subject);
    }


    /**
     * Get a Twig template for building an Assets query
     *
     * Call render($templateVariables) on the returned object to get the query string.
     *
     * @param string[] $allowedTags
     * @param string[] $allowedFilters
     */
    public static function getQueryTemplate(
        string $templateString,
        array $allowedTags = [],
        array $allowedFilters = []
    ): TemplateWrapper {
        // Assuming that always recreating the Twig environment and template does not leak memory

        $twig = new Environment(
            new ArrayLoader(),
            ['cache' => false]
        );

        // Whitelist "safe" tags and filters

        $twig->addExtension(
            new SandboxExtension(
                new SecurityPolicy(
                    array_merge(['if'], $allowedTags),
                    array_merge(['escape', 'raw'], $allowedFilters)
                ),
                true
            )
        );

        // Add Elasticsearch escape filter, and make it the default

        $escaper = $twig->getRuntime(EscaperRuntime::class);
        // Twig passes non-string values (e.g. null) through to custom escapers, despite its PHPDoc saying string
        $escaper->setEscaper('query', function (?string $string, string $charset): string {
            return AssetsUtils::escapeForElasticsearch($string ?? '');
        });

        $escaperExtension = $twig->getExtension(EscaperExtension::class);
        $escaperExtension->setDefaultStrategy('query');

        return $twig->createTemplate($templateString);
    }
}
