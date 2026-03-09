<?php

namespace App\Exceptions\Business;

use App\Exceptions\BaseAPIException;
use Illuminate\Http\Response;

class RateLimitExceededException extends BaseAPIException
{
    protected int $statusCode = Response::HTTP_TOO_MANY_REQUESTS;
    protected string $errorCode = 'rate_limit_exceeded';
    protected string $defaultMessage = 'Request was throttled. Expected available in {wait} seconds.';

    public function __construct(int $wait, array $extraData = [])
    {
        $detail = str_replace('{wait}', (string)$wait, $this->defaultMessage);
        parent::__construct($detail, null, null, $extraData);
    }
}
