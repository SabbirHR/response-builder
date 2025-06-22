<?php

namespace Sabbir\ResponseBuilder\Facades;

use Illuminate\Support\Facades\Facade;

class ResponseBuilder extends Facade
{
    protected static function getFacadeAccessor()
    {
        return \Sabbir\ResponseBuilder\Services\ResourceControllerService::class;
    }
}
