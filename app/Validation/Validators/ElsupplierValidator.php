<?php

namespace app\Validation\Validators;

use app\Validation\Core\ErrorBag;
use app\Validation\Core\RedirectOnFailValidator;
use app\Validation\Core\Validator;
use app\Validation\Rules\CharRule;
use app\Validation\Rules\MaxLengthRule;
use app\Validation\Rules\MinLengthRule;
use app\Validation\Rules\RequiredRule;

class ElsupplierValidator
{
    public function __construct(private ErrorBag $errorBag)
    {
    }

    public function validate(array $data): ?array
    {
        $rules = [
            'elsupplier_name' => [
                new RequiredRule(),
                new MaxLengthRule(70),
                new MinLengthRule(3),
                new CharRule(),
            ],
            'elsupplier_add_info' => [
                new MaxLengthRule(200),
                new CharRule(),
            ],
        ];

        $attributeNames = [
            'elsupplier_name' => 'Název dodavatele elektřiny',
            'elsupplier_add_info' => 'Informace',
        ];

        $validator = new Validator($rules, $attributeNames);
        $decorator = new RedirectOnFailValidator($validator, $this->errorBag);

        return $decorator->validate($data);
    }
}
