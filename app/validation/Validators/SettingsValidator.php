<?php

namespace app\validation\Validators;

use app\validation\Core\ErrorBag;
use app\validation\Core\RedirectOnFailValidator;
use app\validation\Core\Validator;
use app\validation\Rules\CharRule;
use app\validation\Rules\MaxLengthRule;
use app\validation\Rules\RequiredRule;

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
