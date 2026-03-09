<?php

namespace App\Exceptions\Store;

use App\Exceptions\BaseAPIException;
use App\Support\ErrorCodes;
use Illuminate\Http\Response;

class StoreNotFoundException extends BaseAPIException
{
    protected int $statusCode = Response::HTTP_NOT_FOUND;
    protected string $errorCode = ErrorCodes::STORE['NOT_FOUND'];
    protected string $defaultMessage = 'Store not found.';
}
