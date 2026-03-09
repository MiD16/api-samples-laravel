<?php

namespace App\Exceptions\StoreRating;

use App\Exceptions\BaseAPIException;
use App\Support\ErrorCodes;
use Illuminate\Http\Response;

class StoreRatingNotFoundException extends BaseAPIException
{
    protected int $statusCode = Response::HTTP_NOT_FOUND;
    protected string $errorCode = ErrorCodes::STORE_RATING['NOT_FOUND'];
    protected string $defaultMessage = 'Store Rating not found.';
}
