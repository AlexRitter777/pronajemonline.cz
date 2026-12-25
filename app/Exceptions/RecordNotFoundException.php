<?php

namespace app\Exceptions;

class RecordNotFoundException extends \DomainException
{

    public function __construct($message = "Record not found.", $code = 404, ?\Throwable $previous = null) {
        parent::__construct($message, $code, $previous);
    }

}
