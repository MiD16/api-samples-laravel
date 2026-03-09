<?php

namespace App\Exceptions\Authentication;

use App\Exceptions\BaseAPIException;
use Illuminate\Http\Response;

class NotAuthenticatedException extends BaseAPIException
{
    protected int $statusCode = Response::HTTP_UNAUTHORIZED;
    protected string $errorCode = 'not_authenticated';
    protected string $defaultMessage = 'Authentication credentials were not provided.';
}
