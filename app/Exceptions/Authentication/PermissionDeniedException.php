<?php

namespace App\Exceptions\Authentication;

use App\Exceptions\BaseAPIException;
use Illuminate\Http\Response;

class PermissionDeniedException extends BaseAPIException
{
    protected int $statusCode = Response::HTTP_FORBIDDEN;
    protected string $errorCode = 'permission_denied';
    protected string $defaultMessage = 'You do not have permission to perform this action.';
}
