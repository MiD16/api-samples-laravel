<?php

namespace App\Exceptions\Business;

use App\Exceptions\BaseAPIException;
use Illuminate\Http\Response;

class ResourceConflictException extends BaseAPIException
{
    protected int $statusCode = Response::HTTP_CONFLICT;
    protected string $errorCode = 'resource_conflict';
    protected string $defaultMessage = 'The request conflicts with current state of resource.';
}
