<?php

namespace App\Exceptions;

use App\Support\ApiResponse;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Request;
use Throwable;

/**
 * General exception handler focused on API response formatting
 *
 * This handler automatically uses ApiResponse::fromException() for JSON requests,
 * providing consistent API error responses across the application
 */
class Handler extends ExceptionHandler
{
    /**
     * A list of exception types that should not be reported
     */
    protected $dontReport = [
        // Add exceptions that should not be logged here
    ];

    /**
     * A list of inputs that are never flashed to the session on validation exceptions
     */
    protected $dontFlash = [
        'password',
        'password_confirmation',
        'current_password',
        'token',
    ];

    /**
     * Register exception handling callbacks for the application
     */
    public function register()
    {
        $this->reportable(function (Throwable $e) {
            // Custom exception reporting logic here
            // For example: send to external logging service
        });

        $this->renderable(function (Throwable $e, Request $request) {
            return $this->render($request, $e);
        });
    }

    /**
     * Render an exception as an HTTP response
     *
     * @param Request $request
     * @param Throwable $e
     * @return \Illuminate\Http\Response|\Symfony\Component\HttpFoundation\Response
     */
    public function render($request, Throwable $e)
    {
        // If the request expects JSON (API request), use ApiResponse::fromException()
        if ($request->expectsJson()) {
            return ApiResponse::fromException($e)->toResponse();
        }

        // For web requests (non-JSON), use Laravel's default exception handling
        return parent::render($request, $e);
    }

    /**
     * Determine if the exception handler response should be JSON
     *
     * This method provides additional flexibility to determine when to use
     * API responses vs traditional web responses
     *
     * @param Request $request
     * @return bool
     */
    protected function shouldReturnJson($request, Throwable $e)
    {
        // Check if request explicitly wants JSON
        if ($request->expectsJson()) {
            return true;
        }

        // Check if request is for API routes
        if ($request->is('api/*') || $request->is('v1/*')) {
            return true;
        }

        // Check if request has Accept header for JSON
        if ($request->wantsJson()) {
            return true;
        }

        // Check if request is AJAX
        if ($request->ajax()) {
            return true;
        }

        return false;
    }

    /**
     * Convert an authentication exception into a response
     *
     * @param Request $request
     * @param \Illuminate\Auth\AuthenticationException $exception
     * @return \Illuminate\Http\Response|\Symfony\Component\HttpFoundation\Response
     */
    protected function unauthenticated($request, \Illuminate\Auth\AuthenticationException $exception)
    {
        return ApiResponse::error(
            errorCode: 'AUTHENTICATION_FAILED',
            errorMessage: 'Unauthenticated. Please provide valid authentication credentials.'
        )->toResponse(status: 401);
    }

    /**
     * Create a response for a validation exception
     *
     * @param Request $request
     * @param \Illuminate\Validation\ValidationException $exception
     * @return \Illuminate\Http\Response|\Symfony\Component\HttpFoundation\Response
     */
    protected function convertValidationExceptionToResponse(\Illuminate\Validation\ValidationException $exception, $request)
    {
        // For API requests, use ApiResponse::fromException()
        if ($this->shouldReturnJson($request, $exception)) {
            return ApiResponse::fromException($exception)->toResponse();
        }

        // For web requests, use Laravel's default validation response
        return parent::convertValidationExceptionToResponse($exception, $request);
    }
}
