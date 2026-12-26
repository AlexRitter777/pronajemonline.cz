<?php

namespace app\Validation\Rules;

use app\Validation\Core\RuleInterface;

class RequiredRule implements RuleInterface
{

    public function validate(mixed $value): bool
    {
        return !empty($value);
    }

    public function getError(): string
    {
        return ':attribute je povinný údaj.';
    }
}