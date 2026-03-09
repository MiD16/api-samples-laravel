<?php

namespace App\Exceptions\JWT;

use App\Exceptions\BaseAPIException;
use Illuminate\Http\Response;

class JWTTokenExpiredException extends BaseAPIException
{
    protected int $statusCode = Response::HTTP_UNAUTHORIZED;
    protected string $errorCode = 'JWT_TOKEN_EXPIRED';
    protected string $defaultMessage = 'Authentication token has expired.';
}
