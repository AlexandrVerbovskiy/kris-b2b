<?php

namespace App\Helpers;

use App\Models\Option;

trait UtilsTrait{
    protected function getOption($key)
    {
        return Option::where("key", $key)->first()->value;
    }
}
