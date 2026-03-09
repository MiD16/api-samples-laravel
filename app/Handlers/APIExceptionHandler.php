<?php

//! Redundant:
//? Test before removing

// namespace App\Handlers;

// use App\Support\ApiResponse;
// use App\Support\ErrorCodes;
// use App\Exceptions\BaseAPIException;
// use Illuminate\Auth\AuthenticationException;
// use Illuminate\Database\Eloquent\ModelNotFoundException;
// use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
// use Illuminate\Http\Request;
// use Illuminate\Validation\ValidationException as LaravelValidationException;
// use Symfony\Component\HttpFoundation\Response as HttpStatus;
// use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
// use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
// use Throwable;

// /**
//  * Custom exception handler for Laravel that uses our custom exceptions.
//  */
// class APIExceptionHandler extends ExceptionHandler
// {
//     /**
//      * A list of the exception types that are not reported.
//      */
//     protected $dontReport = [
//         // Add exceptions that shouldn't be logged here
//     ];

//     /**
//      * A list of the inputs that are never flashed to the session on validation exceptions.
//      */
//     protected $dontFlash = [
//         'password',
//         'password_confirmation',
//     ];

//     /**
//      * Render an exception into an HTTP response.
//      *
//      * @param Request $request
//      * @param Throwable $exception
//      * @return \Illuminate\Http\Response
//      */
//     public function render($request, Throwable $exception)
//     {
//         // Handle Laravel's validation exceptions
//         if ($exception instanceof LaravelValidationException) {
//             return ApiResponse::error(
//                 errorCode: ErrorCodes::VALIDATION['INVALID_INPUT'],
//                 errorMessage: $exception->errors()
//             )->toResponse(status: HttpStatus::HTTP_UNPROCESSABLE_ENTITY);
//         }

//         // Handle authentication exceptions
//         if ($exception instanceof AuthenticationException) {
//             return ApiResponse::error(
//                 errorCode: ErrorCodes::AUTH['INVALID_CREDENTIALS'],
//                 errorMessage: ErrorCodes::getErrorMessage(ErrorCodes::AUTH['INVALID_CREDENTIALS'])
//             )->toResponse(status: HttpStatus::HTTP_UNAUTHORIZED);
//         }

//         // Handle model not found exceptions
//         if ($exception instanceof ModelNotFoundException) {
//             return ApiResponse::error(
//                 errorCode: ErrorCodes::STORE['NOT_FOUND'],
//                 errorMessage: ErrorCodes::getErrorMessage(ErrorCodes::STORE['NOT_FOUND'])
//             )->toResponse(status: HttpStatus::HTTP_NOT_FOUND);
//         }

//         // Handle method not allowed exceptions
//         if ($exception instanceof MethodNotAllowedHttpException) {
//             return ApiResponse::error(
//                 errorCode: ErrorCodes::API['METHOD_NOT_ALLOWED'],
//                 errorMessage: ErrorCodes::getErrorMessage(ErrorCodes::API['METHOD_NOT_ALLOWED'])
//             )->toResponse(status: HttpStatus::HTTP_METHOD_NOT_ALLOWED);
//         }

//         // Handle not found HTTP exceptions
//         if ($exception instanceof NotFoundHttpException) {
//             return ApiResponse::error(
//                 errorCode: ErrorCodes::STORE['NOT_FOUND'],
//                 errorMessage: ErrorCodes::getErrorMessage(ErrorCodes::STORE['NOT_FOUND'])
//             )->toResponse(status: HttpStatus::HTTP_NOT_FOUND);
//         }

//         // Handle custom API exceptions
//         if ($exception instanceof BaseAPIException) {
//             return ApiResponse::error(
//                 errorCode: $exception->getErrorCode(),
//                 errorMessage: $exception->getMessage(),
//                 data: $exception->getExtraData()
//             )->toResponse(status: $exception->getStatusCode());
//         }

//         // For unhandled exceptions, return a 500 error
//         if (config('app.debug')) {
//             // In debug mode, show the actual exception
//             return ApiResponse::error(
//                 errorCode: ErrorCodes::SYSTEM['INTERNAL_ERROR'],
//                 errorMessage: $exception->getMessage(),
//                 data: [
//                     'file' => $exception->getFile(),
//                     'line' => $exception->getLine(),
//                     'trace' => $exception->getTraceAsString()
//                 ]
//             )->toResponse(status: HttpStatus::HTTP_INTERNAL_SERVER_ERROR);
//         }

//         return ApiResponse::error(
//             errorCode: ErrorCodes::SYSTEM['INTERNAL_ERROR'],
//             errorMessage: ErrorCodes::getErrorMessage(ErrorCodes::SYSTEM['INTERNAL_ERROR'])
//         )->toResponse(status: HttpStatus::HTTP_INTERNAL_SERVER_ERROR);
//     }

//     /**
//      * Register the exception handling callbacks for the application.
//      *
//      * @return void
//      */
//     public function register()
//     {
//         $this->reportable(function (Throwable $e) {
//             // Log exceptions here if needed
//         });

//         $this->renderable(function (Throwable $e, Request $request) {
//             return $this->render($request, $e);
//         });
//     }
// }
