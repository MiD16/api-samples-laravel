<?php

namespace App\Exceptions\JWT;

use App\Exceptions\BaseAPIException;
use Illuminate\Http\Response;

class JWTTokenMissingException extends BaseAPIException
{
    protected int $statusCode = Response::HTTP_UNAUTHORIZED;
    protected string $errorCode = 'JWT_TOKEN_MISSING';
    protected string $defaultMessage = 'Authentication token is required.';
}
