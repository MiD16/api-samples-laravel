<?php

namespace App\Exceptions\Authentication;

use App\Exceptions\BaseAPIException;
use Illuminate\Http\Response;

class ValidationException extends BaseAPIException
{
    protected int $statusCode = Response::HTTP_BAD_REQUEST;
    protected string $errorCode = 'validation_error';
    protected string $defaultMessage = 'Invalid input.';

    protected array $errors = [];

    public function __construct(array $errors, array $extraData = [])
    {
        $this->errors = $errors;
        parent::__construct(null, null, null, $extraData);
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    public function toDict(): array
    {
        return [
            'code' => $this->errorCode,
            'message' => $this->defaultMessage,
            'errors' => $this->errors,
            ...$this->extraData
        ];
    }
}
