<?php

namespace App\Exceptions\JWT;

use App\Exceptions\BaseAPIException;
use Illuminate\Http\Response;

class JWTTokenNotBeforeException extends BaseAPIException
{
    protected int $statusCode = Response::HTTP_UNAUTHORIZED;
    protected string $errorCode = 'JWT_TOKEN_NOT_BEFORE';
    protected string $defaultMessage = 'Authentication token cannot be used yet.';
}
