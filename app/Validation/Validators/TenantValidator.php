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

class TenantValidator
{
    public function __construct(private ErrorBag $errorBag)
    {}
    public function validate(array $data): ?array
    {
        $rules = [
            'tenant_name' => [
                new RequiredRule(),
                new MaxLengthRule(50),
                new MinLengthRule(3),
                new CharRule(),
            ],
            'tenant_address' => [
                new RequiredRule(),
                new MaxLengthRule(100),
                new MinLengthRule(5),
                new CharRule(),
            ],
            'tenant_email' => [
                new MaxLengthRule(50),
                new MinLengthRule(5),
                new EmailRule(),
            ],
            'tenant_phone_number' => [
                new PhoneRule(),
            ],

            'tenant_account' => [
                new AccountRule(),
            ],
        ];

        $attributeNames = [
            'tenant_name' => 'Jméno nájemníka',
            'tenant_email' => 'Email nájemníka',
            'tenant_phone_number' => 'Telefonní číslo nájemníka',
            'tenant_address' => 'Adresa nájemníka',
            'tenant_account' => 'Číslo účtu nájemníka',
        ];

        $validator = new Validator($rules, $attributeNames);
        $decorator = new RedirectOnFailValidator($validator, $this->errorBag);

        return $decorator->validate($data);


    }




}