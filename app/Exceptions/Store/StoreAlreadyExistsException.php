<?php

namespace App\Exceptions\Store;

use App\Exceptions\BaseAPIException;
use App\Support\ErrorCodes;
use Illuminate\Http\Response;

class StoreAlreadyExistsException extends BaseAPIException
{
    protected int $statusCode = Response::HTTP_CONFLICT;
    protected string $errorCode = ErrorCodes::STORE['ALREADY_EXISTS'];
    protected string $defaultMessage = 'Store with this identifier already exists.';
}
