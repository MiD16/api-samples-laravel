<?php

namespace App\Exceptions;

use Illuminate\Http\Response;

/**
 * Base class for all API exceptions with custom error codes
 */
class BaseAPIException extends \Exception
{
    /**
     * HTTP status code
     */
    protected int $statusCode = Response::HTTP_BAD_REQUEST;

    /**
     * Machine-readable error code
     */
    protected string $errorCode = 'error';

    /**
     * Human-readable error description
     */
    protected string $defaultMessage = 'An error occurred.';

    /**
     * Additional error context
     */
    protected array $extraData = [];

    /**
     * Initialize the exception
     *
     * @param string|null $detail Human-readable error description
     * @param string|null $code Machine-readable error code
     * @param int|null $statusCode HTTP status code
     * @param array $extraData Additional error context
     */
    public function __construct(
        ?string $detail = null,
        ?string $code = null,
        ?int $statusCode = null,
        array $extraData = []
    ) {
        $this->defaultMessage = $detail ?? $this->defaultMessage;
        $this->errorCode = $code ?? $this->errorCode;
        $this->statusCode = $statusCode ?? $this->statusCode;
        $this->extraData = $extraData;

        parent::__construct($this->defaultMessage, $this->statusCode);
    }

    /**
     * Get the error code
     */
    public function getErrorCode(): string
    {
        return $this->errorCode;
    }

    /**
     * Get the HTTP status code
     */
    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    /**
     * Get the extra data
     */
    public function getExtraData(): array
    {
        return $this->extraData;
    }

    /**
     * Convert exception to dictionary for JSON response
     */
    public function toDict(): array
    {
        $errorDict = [
            'code' => $this->errorCode,
            'message' => $this->defaultMessage,
            ...$this->extraData
        ];

        // Include stack trace only in debug mode
        if (config('app.debug') && $this->getPrevious()) {
            $errorDict['stack_trace'] = $this->getTraceAsString();
        }

        return $errorDict;
    }

    /**
     * Render the exception as an HTTP response
     */
    public function render()
    {
        return response()->json([
            'success' => false,
            'error' => $this->toDict()
        ], $this->statusCode);
    }
}
