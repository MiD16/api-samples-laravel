<?php

namespace App\Exceptions\StoreRating;

use App\Exceptions\BaseAPIException;
use App\Support\ErrorCodes;
use Illuminate\Http\Response;

class StoreRatingAlreadyExistsException extends BaseAPIException
{
    protected int $statusCode = Response::HTTP_CONFLICT;
    protected string $errorCode = ErrorCodes::STORE_RATING['ALREADY_EXISTS'];
    protected string $defaultMessage = 'Store Rating already exists.';
}
