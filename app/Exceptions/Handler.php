<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Exceptions\JWTException;
use Throwable;

class Handler extends ExceptionHandler
{
    public function render($request, Throwable $exception)
    {
        
        if ($request->expectsJson()) {
            if ($exception instanceof TokenExpiredException) {
                return response()->json(['error' => 'Token expired'], 401);
            }
            if ($exception instanceof TokenInvalidException) {
                return response()->json(['error' => 'Token invalid'], 401);
            }
            if ($exception instanceof JWTException) {
                return response()->json(['error' => 'Token error'], 401);
            }
        }

        return parent::render($request, $exception);
    }
}