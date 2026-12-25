<?php

namespace app\validation\Validators;

use app\validation\Core\ErrorBag;
use app\validation\Core\RedirectOnFailValidator;
use app\validation\Core\Validator;
use app\validation\Rules\DateRule;
use app\validation\Rules\MaxLengthRule;
use app\validation\Rules\RegexRule;
use app\validation\Rules\RequiredRule;

class PropertyValidator
{
    // Unlike CharRule allows "/", "+" and brackets: "Vojenova 2540/8", "Byt 2+kk"
    private const TEXT_PATTERN = '~^[a-zA-ZÁ-ž0-9 .,\-+/()]+$~u';
    private const AMOUNT_PATTERN = '~^[0-9]{1,9}$~';
    private const ID_PATTERN = '~^[1-9][0-9]{0,9}$~';

    public function __construct(private ErrorBag $errorBag)
    {}

    public function validate(array $data): ?array
    {
        $amount = new RegexRule(self::AMOUNT_PATTERN, ':attribute musí být celé nezáporné číslo.');
        $id = new RegexRule(self::ID_PATTERN, ':attribute není vybrán ze seznamu.');

        $rules = [
            'property_address' => [
                new RequiredRule(),
                new MaxLengthRule(150),
                new RegexRule(self::TEXT_PATTERN),
            ],
            'property_type' => [
                new RequiredRule(),
                new MaxLengthRule(100),
                new RegexRule(self::TEXT_PATTERN),
            ],
            'property_add_info' => [
                new MaxLengthRule(255),
                new RegexRule(self::TEXT_PATTERN),
            ],
            'property_landlord' => [$id],
            'property_tenant' => [$id],
            'property_admin' => [$id],
            'property_elsupplier' => [$id],
            'property_rent_payment' => [$amount],
            'property_services_payment' => [$amount],
            'property_electro_payment' => [$amount],
            'property_contract_till' => [new DateRule()],
        ];

        $attributeNames = [
            'property_address' => 'Adresa nemovitosti',
            'property_type' => 'Druh nemovitosti',
            'property_add_info' => 'Další informace',
            'property_landlord' => 'Pronajímatel',
            'property_tenant' => 'Nájemník',
            'property_admin' => 'Správce',
            'property_elsupplier' => 'Dodavatel elektřiny',
            'property_rent_payment' => 'Nájemné',
            'property_services_payment' => 'Záloha na služby',
            'property_electro_payment' => 'Záloha za elektřinu',
            'property_contract_till' => 'Nájemní smlouva do',
        ];

        $validator = new Validator($rules, $attributeNames);
        $decorator = new RedirectOnFailValidator($validator, $this->errorBag);

        return $decorator->validate($data);
    }
}
