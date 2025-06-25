<?php

namespace Sabbir\ResponseBuilder\Http\Helpers;

use Illuminate\Http\Request;
use Throwable;
use Illuminate\Http\JsonResponse;

class ExceptionHandlerHelper
{
    public static function render(Request $request, Throwable $ex): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $ex->getMessage(),
            'code' => $ex->getCode(),
        ], 500);
    }
}
