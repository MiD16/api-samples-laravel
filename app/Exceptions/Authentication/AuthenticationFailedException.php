<?php

namespace App\Exceptions\Authentication;

use App\Exceptions\BaseAPIException;
use Illuminate\Http\Response;

class AuthenticationFailedException extends BaseAPIException
{
    protected int $statusCode = Response::HTTP_UNAUTHORIZED;
    protected string $errorCode = 'authentication_failed';
    protected string $defaultMessage = 'Authentication credentials were not provided or are invalid.';
}
