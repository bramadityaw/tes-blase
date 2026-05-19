<?php

namespace App\Exceptions;

use Exception;

/**
 * Should be thrown when a match expression is supposed to be exhaustive, in the last alternative.
 */
class UnreachableException extends Exception
{
    public function __construct($offender)
    {
        parent::__construct(message: "Unhandled case: $offender");
    }
}
