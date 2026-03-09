<?php

namespace App\Exceptions\Authentication;

use App\Exceptions\BaseAPIException;
use Illuminate\Http\Response;

class MethodNotAllowedException extends BaseAPIException
{
    protected int $statusCode = Response::HTTP_METHOD_NOT_ALLOWED;
    protected string $errorCode = 'method_not_allowed';
    protected string $defaultMessage = 'Method "{method}" not allowed.';

    public function __construct(string $method, array $extraData = [])
    {
        $detail = str_replace('{method}', $method, $this->defaultMessage);
        parent::__construct($detail, null, null, $extraData);
    }
}
