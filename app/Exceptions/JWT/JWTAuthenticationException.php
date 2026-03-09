<?php

namespace App\Exceptions\JWT;

use App\Exceptions\BaseAPIException;
use Illuminate\Http\Response;

class JWTAuthenticationException extends BaseAPIException
{
    protected int $statusCode = Response::HTTP_UNAUTHORIZED;
    protected string $errorCode = 'JWT_AUTHENTICATION_FAILED';
    protected string $defaultMessage = 'Authentication failed.';
}
