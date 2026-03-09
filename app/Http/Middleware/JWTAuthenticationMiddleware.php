<?php

namespace App\Http\Middleware;

use App\Exceptions\JWT\JWTAuthenticationException;
use App\Exceptions\JWT\JWTTokenExpiredException;
use App\Exceptions\JWT\JWTTokenInvalidException;
use App\Exceptions\JWT\JWTTokenMalformedException;
use App\Exceptions\JWT\JWTTokenMissingException;
use App\Exceptions\JWT\JWTTokenNotBeforeException;
use App\Support\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class JWTAuthenticationMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        try {
            // Check if JWT bypass mode is enabled
            $bypassMode = config('jwt.bypass', false);

            if ($bypassMode) {
                // Log bypass mode usage for security monitoring
                Log::warning('JWT authentication bypassed', [
                    'ip' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'path' => $request->path(),
                    'method' => $request->method(),
                ]);

                // Continue with request - JWT guard will provide dummy user
                return $next($request);
            }

            // Attempt to authenticate user via JWT guard
            $user = auth('jwt')->user();

            if (!$user) {
                return ApiResponse::error(
                    'JWT_AUTHENTICATION_FAILED',
                    'Authentication required'
                )->toResponse();
            }

            // Store user in request for easy access
            $request->setUserResolver(function () use ($user) {
                return $user;
            });

            return $next($request);

        } catch (JWTTokenMissingException $e) {
            return ApiResponse::error(
                $e->getErrorCode(),
                $e->getMessage(),
                statusCode: $e->getStatusCode()
            )->toResponse();

        } catch (JWTTokenExpiredException $e) {
            return ApiResponse::error(
                $e->getErrorCode(),
                $e->getMessage(),
                statusCode: $e->getStatusCode()
            )->toResponse();

        } catch (JWTTokenInvalidException $e) {
            return ApiResponse::error(
                $e->getErrorCode(),
                $e->getMessage(),
                statusCode: $e->getStatusCode()
            )->toResponse();

        } catch (JWTTokenMalformedException $e) {
            return ApiResponse::error(
                $e->getErrorCode(),
                $e->getMessage(),
                statusCode: $e->getStatusCode()
            )->toResponse();

        } catch (JWTTokenNotBeforeException $e) {
            return ApiResponse::error(
                $e->getErrorCode(),
                $e->getMessage(),
                statusCode: $e->getStatusCode()
            )->toResponse();

        } catch (JWTAuthenticationException $e) {
            Log::warning('JWT authentication failed', [
                'error' => $e->getMessage(),
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return ApiResponse::error(
                $e->getErrorCode(),
                $e->getMessage(),
                statusCode: $e->getStatusCode()
            )->toResponse();

        } catch (\Exception $e) {
            Log::error('Unexpected authentication error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return ApiResponse::error(
                'JWT_AUTHENTICATION_FAILED',
                'Authentication failed'
            )->toResponse();
        }
    }
}
