<?php

namespace App\Exceptions;

use Exception;

class NotImplementedException extends Exception
{
    public function __construct($message = '')
    {
        $msg = 'not yet implemented';
        $this->message = strlen($message) == 0 ? $msg : $msg . ': ' . $message;
    }
}
