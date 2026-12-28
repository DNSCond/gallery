<?php use function Helpers\normalize_newlines;

require_once "{$_SERVER['DOCUMENT_ROOT']}/require/helpers.php";
require_once "DT-APi.php";

function fetchThingOrNull(array $current, array $properties): mixed
{
    /** @noinspection DuplicatedCode */
    foreach ($properties as $property) {
        if (!is_array($current)) return null;
        elseif ((null) === ($property)) return null;
        if (!is_string($property)) return null;
        if (array_key_exists($property, $current)) {
            $current = $current[$property];
        } else return null;
    }
    return $current;
}

function parseSimpleChangelogTextFormat(string $string): array
{
    $result = array();
    $item = null;
    $string = normalize_newlines($string);
    if (str_ends_with($string, "\n"))
        $string = substr($string, 0, -1);
    $lines = explode("\n", $string);
    foreach ($lines as $line) {
        if (preg_match('/^--- *(\\d{4})-(\\d{2})-(\\d{2})T(\\d{2}):(\\d{2}):(\\d{2})Z ([a-z0-9A-Z\\-_]+)/',
            $line, $matches)) {
            if (is_array($item)) $result[] = $item;
            // mkdatetime is like gmmktime
            $datetime = mkdatetime(+$matches[4], +$matches[5], +$matches[6], +$matches[2] - 1, +$matches[3], +$matches[1]);
            $item = array('datetime' => $datetime, 'user' => "$matches[7]", 'body' => '');
        } elseif (is_array($item)) {
            $item['body'] .= ($item['body'] !== '' ? "\n" : '') . "$line";
        }
    }
    if (is_array($item)) $result[] = $item;
    return $result;
}
