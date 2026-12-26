<?php

namespace app\Validation\Core;

interface RuleInterface
{
    public function validate(mixed $value) : bool;


    public function getError() : string;

}