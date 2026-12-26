<?php

namespace app\Validation\Validators;

use app\Validation\Core\ErrorBag;
use app\Validation\Core\RedirectOnFailValidator;
use app\Validation\Core\Validator;
use app\Validation\Rules\AccountRule;
use app\Validation\Rules\CharRule;
use app\Validation\Rules\EmailRule;
use app\Validation\Rules\MaxLengthRule;
use app\Validation\Rules\MinLengthRule;
use app\Validation\Rules\PhoneRule;
use app\Validation\Rules\RequiredRule;

class LandlordValidator
{

    public function __construct(private ErrorBag $errorBag)
    {}
    public function validate(array $data): ?array
    {
        $rules = [
            'landlord_name' => [
                new RequiredRule(),
                new MaxLengthRule(50),
                new MinLengthRule(3),
                new CharRule(),
            ],
            'landlord_address' => [
                new RequiredRule(),
                new MaxLengthRule(100),
                new MinLengthRule(5),
                new CharRule(),
            ],
            'landlord_email' => [
                new MaxLengthRule(50),
                new MinLengthRule(5),
                new EmailRule(),
            ],
            'landlord_phone_number' => [
                new PhoneRule(),
            ],

            'landlord_account' => [
                new AccountRule(),
            ],
        ];

        $attributeNames = [
            'landlord_name' => 'Jméno pronajímatele',
            'landlord_email' => 'Email pronajímatele',
            'landlord_phone_number' => 'Telefonní číslo pronajímatele',
            'landlord_address' => 'Adresa pronajímatele',
            'landlord_account' => 'Číslo účtu pronajímatele',
        ];

        $validator = new Validator($rules, $attributeNames);
        $decorator = new RedirectOnFailValidator($validator, $this->errorBag);

        return $decorator->validate($data);


    }
}