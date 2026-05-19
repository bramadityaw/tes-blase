<?php

use App\Exceptions\NotImplementedException;

if (! function_exists('tbd')) {
    function tbd($message = "")
    {
        throw new NotImplementedException($message);
    }
}

if (! function_exists('trace')) {
    function trace($val)
    {
        if (config('app.debug', false)) var_dump($val);
        return $val;
    }
}
