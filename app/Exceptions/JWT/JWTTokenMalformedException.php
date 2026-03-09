<?php

namespace App\Exceptions\JWT;

use App\Exceptions\BaseAPIException;
use Illuminate\Http\Response;

class JWTTokenMalformedException extends BaseAPIException
{
    protected int $statusCode = Response::HTTP_UNAUTHORIZED;
    protected string $errorCode = 'JWT_TOKEN_MALFORMED';
    protected string $defaultMessage = 'Malformed authentication token.';
}
