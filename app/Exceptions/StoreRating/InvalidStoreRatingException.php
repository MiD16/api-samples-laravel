<?php

namespace App\Exceptions\StoreRating;

use App\Exceptions\BaseAPIException;
use App\Support\ErrorCodes;
use Illuminate\Http\Response;

class InvalidStoreRatingException extends BaseAPIException
{
    protected int $statusCode = Response::HTTP_BAD_REQUEST;
    protected string $errorCode = ErrorCodes::STORE_RATING['INVALID_RATING'];
    protected string $defaultMessage = 'Invalid store rating.';
}
