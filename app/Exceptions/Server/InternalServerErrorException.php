<?php

namespace App\Exceptions\Server;

use App\Exceptions\BaseAPIException;
use Illuminate\Http\Response;

class InternalServerErrorException extends BaseAPIException
{
    protected int $statusCode = Response::HTTP_INTERNAL_SERVER_ERROR;
    protected string $errorCode = 'internal_server_error';
    protected string $defaultMessage = 'An unexpected error occurred.';
}
