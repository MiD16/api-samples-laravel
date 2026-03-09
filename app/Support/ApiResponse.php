<?php

namespace App\Support;

use App\Exceptions\BaseAPIException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response as HttpStatus;
use Throwable;

/**
 * API response utility for consistent API responses across the application.
 *
 * This class provides a unified way to create API responses
 * with handling for success, errors, and exceptions.
 *
 * Usage:
 * // Success response with data
 * return ApiResponse::success(data: $myData)->toResponse();
 *
 * // Error response using error code
 * return ApiResponse::error(
 *     errorCode: 'NOT_FOUND',
 *     errorMessage: 'The requested resource was not found'
 * )->toResponse(status: HttpStatus::HTTP_NOT_FOUND);
 */
class ApiResponse
{
    /**
     * Whether the operation was successful
     */
    public bool $success;

    /**
     * Response data (for successful responses)
     */
    public array $data;

    /**
     * Error code (for error responses)
     */
    public ?string $errorCode;

    /**
     * Error message or validation errors (for error responses)
     */
    public string|array|null $errorMessage;

    /**
     * Additional metadata
     */
    public array $meta;

    /**
     * HTTP status code for the response
     */
    public int $statusCode;

    /**
     * Initialize an API response.
     *
     * @param bool $success Whether the operation was successful
     * @param array $data Response data (for successful responses)
     * @param string|null $errorCode Error code (for error responses)
     * @param string|array|null $errorMessage Error message or validation errors (for error responses)
     * @param array $meta Additional metadata
     * @param int|null $statusCode HTTP status code (automatically determined if not provided)
     */
    public function __construct(
        bool $success = true,
        array $data = [],
        ?string $errorCode = null,
        string|array|null $errorMessage = null,
        array $meta = [],
        ?int $statusCode = null
    ) {
        $this->success = $success;
        $this->data = $data;
        $this->errorCode = $errorCode;
        $this->errorMessage = $errorMessage;
        $this->meta = $meta;

        // Automatically determine status code if not provided
        if ($statusCode === null) {
            $this->statusCode = $this->success
                ? HttpStatus::HTTP_OK
                : HttpStatus::HTTP_BAD_REQUEST;
        } else {
            $this->statusCode = $statusCode;
        }
    }

    /**
     * Create a success response.
     *
     * @param array|null $data Response data
     * @param string|null $message Success message
     * @param array|null $meta Additional metadata
     * @return static Success response instance
     */
    public static function success(
        ?array $data = null,
        ?string $message = null,
        ?array $meta = null
    ): static {
        $response = new static(
            success: true,
            data: $data ?? [],
            statusCode: HttpStatus::HTTP_OK
        );

        if ($message !== null) {
            $response->meta['message'] = $message;
        }

        if ($meta !== null) {
            $response->meta = array_merge($response->meta, $meta);
        }

        return $response;
    }

    /**
     * Create an error response.
     *
     * @param string $errorCode Error code
     * @param string|array|null $errorMessage Error message or validation errors
     * @param array|null $data Additional response data
     * @param array|null $meta Additional metadata
     * @return static Error response instance
     */
    public static function error(
        string $errorCode,
        string|array|null $errorMessage = null,
        ?array $data = null,
        ?array $meta = null,
        ?int $statusCode = null,
    ): static {
        return new static(
            success: false,
            data: $data ?? [],
            errorCode: $errorCode,
            errorMessage: $errorMessage,
            meta: $meta ?? [],
            statusCode: $statusCode,
        );
    }

    /**
     * Create an error response from an exception.
     *
     * @param Throwable $exception The exception that occurred
     * @param string|null $errorCode Error code (overrides exception error code if provided)
     * @param string|null $errorMessage Error message (overrides exception message if provided)
     * @param array|null $data Additional response data
     * @return static Error response instance
     */
    public static function fromException(
        Throwable $exception,
        ?string $errorCode = null,
        ?string $errorMessage = null,
        ?array $data = null
    ): static {
        // Handle validation exceptions specially
        if ($exception instanceof ValidationException) {
            return static::error(
                errorCode: $errorCode ?? 'VALIDATION_ERROR',
                errorMessage: $exception->errors(),
                data: $data
            );
        }

        // Handle custom API exceptions if present
        if ($exception instanceof BaseAPIException) {
            return static::error(
                errorCode: $errorCode ?? $exception->getErrorCode(),
                errorMessage: $errorMessage ?? $exception->getMessage(),
                data: $data,
                statusCode: $exception->getStatusCode(),
            );
        }

        // Handle general exceptions
        return static::error(
            errorCode: $errorCode ?? 'INTERNAL_ERROR',
            errorMessage: $errorMessage ?? $exception->getMessage(),
            data: $data
        );
    }

    /**
     * Convert to Laravel JsonResponse.
     *
     * @param int|null $status HTTP status code (default based on success/error)
     * @return JsonResponse Laravel JsonResponse instance
     */
    public function toResponse(?int $status = null): JsonResponse
    {
        // Use response's own status code if not explicitly provided
        $status ??= $this->statusCode;

        $response = [
            'success' => $this->success,
        ];

        if ($this->success) {
            $response['data'] = $this->data;
        } else {
            $response['error'] = [
                'code' => $this->errorCode,
                'message' => $this->errorMessage,
            ];

            if (!empty($this->data)) {
                $response['data'] = $this->data;
            }
        }

        if (!empty($this->meta)) {
            $response['meta'] = $this->meta;
        }

        return response()->json($response, $status);
    }

    /**
     * Add metadata to the response.
     *
     * @param array $meta
     * @return static
     */
    public function withMeta(array $meta): static
    {
        $this->meta = array_merge($this->meta, $meta);
        return $this;
    }

    /**
     * Add a message to response metadata.
     *
     * @param string $message
     * @return static
     */
    public function withMessage(string $message): static
    {
        $this->meta['message'] = $message;
        return $this;
    }

    /**
     * Set HTTP status code for the response.
     *
     * @param int $status
     * @return JsonResponse
     */
    public function withStatus(int $status): JsonResponse
    {
        // Use the specified status code
        return $this->toResponse($status);
    }

    /**
     * Create a paginated response.
     *
     * @param $data
     * @param int $total
     * @param int $perPage
     * @param int $currentPage
     * @return static
     */
    public static function paginated(
        $data,
        int $total,
        int $perPage,
        int $currentPage,
        ?string $message = null
    ): static {
        $meta = [
            'pagination' => [
                'total' => $total,
                'per_page' => $perPage,
                'current_page' => $currentPage,
                'last_page' => ceil($total / $perPage),
                'from' => ($currentPage - 1) * $perPage + 1,
                'to' => min($currentPage * $perPage, $total),
            ]
        ];

        return static::success(
            data: $data,
            message: $message,
            meta: $meta
        );
    }

    /**
     * Create a response from Laravel paginator.
     *
     * @param $paginator
     * @param string|null $message
     * @return static
     */
    public static function fromPaginator($paginator, ?string $message = null): static
    {
        return static::paginated(
            data: $paginator->items(),
            total: $paginator->total(),
            perPage: $paginator->perPage(),
            currentPage: $paginator->currentPage(),
            message: $message
        );
    }

    /**
     * Create a created response (status 201).
     *
     * @param array|null $data Response data
     * @param string|null $message Success message
     * @return static Created response instance
     */
    public static function created(?array $data = null, ?string $message = null): static
    {
        return new static(
            success: true,
            data: $data ?? [],
            statusCode: HttpStatus::HTTP_CREATED
        );
    }

    /**
     * Create a no content response (status 204).
     *
     * @param string|null $message Success message
     * @return static No content response instance
     */
    public static function noContent(?string $message = null): static
    {
        return new static(
            success: true,
            data: [],
            statusCode: HttpStatus::HTTP_NO_CONTENT
        );
    }

    /**
     * Create a validation error response.
     *
     * @param array $errors Validation errors
     * @param string|null $message Error message
     * @return static Validation error response instance
     */
    public static function validationError(array $errors, ?string $message = null): static
    {
        return new static(
            success: false,
            data: [],
            errorCode: 'VALIDATION_ERROR',
            errorMessage: $message ?? 'Validation failed',
            meta: ['errors' => $errors],
            statusCode: HttpStatus::HTTP_UNPROCESSABLE_ENTITY,
        );
    }

    /**
     * Create an unauthorized response (status 401).
     *
     * @param string|null $message Error message
     * @return static Unauthorized response instance
     */
    public static function unauthorized(?string $message = null): static
    {
        return new static(
            success: false,
            data: [],
            errorCode: 'UNAUTHORIZED',
            errorMessage: $message ?? 'Authentication required',
            statusCode: HttpStatus::HTTP_UNAUTHORIZED
        );
    }

    /**
     * Create a forbidden response (status 403).
     *
     * @param string|null $message Error message
     * @return static Forbidden response instance
     */
    public static function forbidden(?string $message = null): static
    {
        return new static(
            success: false,
            data: [],
            errorCode: 'FORBIDDEN',
            errorMessage: $message ?? 'Access denied',
            statusCode: HttpStatus::HTTP_FORBIDDEN
        );
    }

    /**
     * Create a not found response (status 404).
     *
     * @param string|null $message Error message
     * @return static Not found response instance
     */
    public static function notFound(?string $message = null): static
    {
        return new static(
            success: false,
            data: [],
            errorCode: 'NOT_FOUND',
            errorMessage: $message ?? 'Resource not found',
            statusCode: HttpStatus::HTTP_NOT_FOUND
        );
    }

    /**
     * Create a server error response (status 500).
     *
     * @param string|null $message Error message
     * @return static Server error response instance
     */
    public static function serverError(?string $message = null): static
    {
        return new static(
            success: false,
            data: [],
            errorCode: 'SERVER_ERROR',
            errorMessage: $message ?? 'Internal server error',
            statusCode: HttpStatus::HTTP_INTERNAL_SERVER_ERROR
        );
    }
}
