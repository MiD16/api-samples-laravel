<?php

namespace App\Exceptions\Authentication;

use App\Exceptions\BaseAPIException;
use Illuminate\Http\Response;

class NotFoundException extends BaseAPIException
{
    protected int $statusCode = Response::HTTP_NOT_FOUND;
    protected string $errorCode = 'not_found';
    protected string $defaultMessage = 'The requested resource was not found.';
}
