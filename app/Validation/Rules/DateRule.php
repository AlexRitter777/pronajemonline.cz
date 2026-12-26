<?php

namespace app\Validation\Rules;

use app\Validation\Core\RuleInterface;

/**
 * Accepts existing calendar dates in the format sent by <input type="date"> (YYYY-MM-DD).
 */
class DateRule implements RuleInterface
{
    public function validate(mixed $value): bool
    {
        if ($value === null || $value === '') {
            return true; // Consider empty values as valid
        }

        $date = \DateTime::createFromFormat('!Y-m-d', (string)$value);

        return $date !== false && $date->format('Y-m-d') === (string)$value;
    }

    public function getError(): string
    {
        return ':attribute není platné datum.';
    }
}
