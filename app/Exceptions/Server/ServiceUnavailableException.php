<?php

namespace App\Exceptions\Server;

use App\Exceptions\BaseAPIException;
use Illuminate\Http\Response;

class ServiceUnavailableException extends BaseAPIException
{
    protected int $statusCode = Response::HTTP_SERVICE_UNAVAILABLE;
    protected string $errorCode = 'service_unavailable';
    protected string $defaultMessage = 'Service temporarily unavailable, please try again later.';
}
