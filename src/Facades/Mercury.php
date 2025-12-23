<?php

namespace RcmStudio\Mercury\Facades;

use Illuminate\Support\Facades\Facade;

class Mercury extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'mercury';
    }
}