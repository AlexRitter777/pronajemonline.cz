<?php

namespace app\Validation\Validators;

use app\Validation\Core\ErrorBag;
use app\Validation\Core\RedirectOnFailValidator;
use app\Validation\Core\Validator;
use app\Validation\Rules\CharRule;
use app\Validation\Rules\MaxLengthRule;
use app\Validation\Rules\RequiredRule;

class SettingsValidator
{

    public function __construct(private ErrorBag $errorBag)
    {}

    public function validate(array $data): ?array
    {
        $rules = [
            'user_name' => [
                new RequiredRule(),
                new MaxLengthRule(25),
                new CharRule(),
            ],
        ];

        $attributeNames = [
            'user_name' => 'Jméno uživatele',
        ];

        $validator = new Validator($rules, $attributeNames);
        $decorator = new RedirectOnFailValidator($validator, $this->errorBag);

        return $decorator->validate($data);
    }
}
