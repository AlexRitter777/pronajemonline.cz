<?php

declare(strict_types=1);

namespace app\DTO\Concerns;

trait CastsScalars
{
    protected static function toFloat(mixed $value, float $default = 0.0): float
    {
        if ($value === null || $value === '') {
            return $default;
        }
        if (is_string($value)) {
            $value = str_replace([' ', "\u{00A0}", ','], ['', '', '.'], $value);
        }
        return (float) $value;
    }

    protected static function toInt(mixed $value, int $default = 0): int
    {
        if ($value === null || $value === '') {
            return $default;
        }
        return (int) $value;
    }

    /** @return float[] */
    protected static function toFloatArray(array $values): array
    {
        return array_map(static fn($v) => self::toFloat($v), $values);
    }

    /** ^-string -> string[] (meter types, meter numbers, expense types) */
    protected static function explodeField(string $value, string $delimiter = '^'): array
    {
        $value = trim($value, $delimiter);

        return $value === '' ? [] : explode($delimiter, $value);
    }

    /** ^-string -> string[] that keeps empty values in their positions */
    protected static function explodeSparse(string $value, string $delimiter = '^'): array
    {
        if ($value === '') {
            return [];
        }

        return explode($delimiter, str_starts_with($value, $delimiter) ? substr($value, strlen($delimiter)) : $value);
    }

    /** ^-string -> float[] (meter readings, prices, coefficients) */
    protected static function explodeFloats(string $value, string $delimiter = '^'): array
    {
        return array_map(self::toFloat(...), self::explodeField($value, $delimiter));
    }
}
