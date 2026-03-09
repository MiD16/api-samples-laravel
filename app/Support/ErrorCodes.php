<?php

namespace App\Support;

/**
 * Centralized error codes for the application.
 *
 * This class defines all error codes used across the application to ensure consistency.
 * Each error code should be documented with its purpose and usage.
 */
class ErrorCodes
{
    // Authentication related errors (2xxx)
    public const AUTH = [
        // 20xx - Authentication errors
        'INVALID_CREDENTIALS' => '2001',
        'ACCOUNT_DISABLED' => '2002',
        'TOKEN_EXPIRED' => '2003',
        'TOKEN_INVALID' => '2004',
        'REFRESH_TOKEN_INVALID' => '2005',
        'AUTH_HEADER_MISSING' => '2006',
    ];

    // User related errors (3xxx)
    public const USER = [
        // 30xx - User errors
        'NOT_FOUND' => '3001',
        'ALREADY_EXISTS' => '3002',
        'INACTIVE' => '3003',
        'PASSWORD_MISMATCH' => '3004',
        'ACCOUNT_LOCKED' => '3005',
        'EMAIL_NOT_VERIFIED' => '3006',
    ];

    // Store related errors (35xx)
    public const STORE = [
        // 35xx - Store errors
        'NOT_FOUND' => '3501',
        'ALREADY_EXISTS' => '3502',
        'INACTIVE' => '3503',
        'NOT_VERIFIED' => '3504',
        'NOT_FEATURED' => '3505',
        'UPDATE_FAILED' => '3506',
        'DELETION_FAILED' => '3507',
        'VERIFICATION_FAILED' => '3508',
        'ACTIVATION_FAILED' => '3509',
    ];

    // Store rating related errors (39xx)
    public const STORE_RATING = [
        // 39xx - Store rating errors
        'NOT_FOUND' => '3901',
        'ALREADY_EXISTS' => '3902',
        'UPDATE_FAILED' => '3903',
        'DELETION_FAILED' => '3904',
        'INVALID_RATING' => '3905',
    ];

    // Validation errors (4xxx)
    public const VALIDATION = [
        // 40xx - Validation errors
        'INVALID_INPUT' => '4001',
        'MISSING_FIELD' => '4002',
        'INVALID_FORMAT' => '4003',
        'INVALID_EMAIL' => '4004',
        'INVALID_PHONE' => '4005',
        'FIELD_TOO_LONG' => '4006',
        'FIELD_TOO_SHORT' => '4007',
        'INVALID_OTP' => '4008',
        'INVALID_TOKEN' => '4009',
    ];

    // System errors (5xxx)
    public const SYSTEM = [
        // 50xx - System errors
        'INTERNAL_ERROR' => '5001',
        'SERVICE_UNAVAILABLE' => '5002',
        'MAINTENANCE_MODE' => '5003',
        'DATABASE_ERROR' => '5004',
        'EXTERNAL_SERVICE_ERROR' => '5005',
    ];

    // Permission errors (6xxx)
    public const PERMISSION = [
        // 60xx - Permission errors
        'DENIED' => '6001',
        'INSUFFICIENT_PRIVILEGES' => '6002',
        'UNAUTHORIZED_ACCESS' => '6003',
        'RESOURCE_OWNERSHIP_REQUIRED' => '6004',
        'IP_NOT_ALLOWED' => '6005',
    ];

    // API errors (7xxx)
    public const API = [
        // 70xx - API errors
        'RATE_LIMIT_EXCEEDED' => '7001',
        'INVALID_REQUEST' => '7002',
        'METHOD_NOT_ALLOWED' => '7003',
        'NOT_ACCEPTABLE' => '7004',
        'UNSUPPORTED_MEDIA_TYPE' => '7005',
        'TOO_MANY_REQUESTS' => '7006',
    ];

    // Business logic errors (8xxx)
    public const BUSINESS = [
        // 80xx - Business logic errors
        'RESOURCE_CONFLICT' => '8001',
        'OPERATION_NOT_ALLOWED' => '8002',
        'QUOTA_EXCEEDED' => '8003',
        'INVALID_STATE' => '8004',
        'BUSINESS_RULE_VIOLATION' => '8005',
    ];

    /**
     * Get human-readable error message for the specified error code.
     *
     * @param string $errorCode Error code to get message for
     * @return string Human-readable error message
     */
    public static function getErrorMessage(string $errorCode): string
    {
        $errorMessages = [
            // Authentication errors (20xx)
            self::AUTH['INVALID_CREDENTIALS'] => 'Invalid authentication credentials provided.',
            self::AUTH['ACCOUNT_DISABLED'] => 'User account is disabled.',
            self::AUTH['TOKEN_EXPIRED'] => 'Authentication token has expired.',
            self::AUTH['TOKEN_INVALID'] => 'Invalid authentication token.',
            self::AUTH['REFRESH_TOKEN_INVALID'] => 'Invalid refresh token.',
            self::AUTH['AUTH_HEADER_MISSING'] => 'Authentication header is missing.',

            // User errors (30xx)
            self::USER['NOT_FOUND'] => 'User not found.',
            self::USER['ALREADY_EXISTS'] => 'User with this identifier already exists.',
            self::USER['INACTIVE'] => 'User account is not active.',
            self::USER['PASSWORD_MISMATCH'] => 'Incorrect password provided.',
            self::USER['ACCOUNT_LOCKED'] => 'User account is locked due to too many failed login attempts.',
            self::USER['EMAIL_NOT_VERIFIED'] => 'Email address is not verified.',

            // Store errors (35xx)
            self::STORE['NOT_FOUND'] => 'Store not found.',
            self::STORE['ALREADY_EXISTS'] => 'Store with this identifier already exists.',
            self::STORE['INACTIVE'] => 'Store is not active.',
            self::STORE['NOT_VERIFIED'] => 'Store is not verified.',
            self::STORE['NOT_FEATURED'] => 'Store is not featured.',
            self::STORE['UPDATE_FAILED'] => 'Failed to update store.',
            self::STORE['DELETION_FAILED'] => 'Failed to delete store.',
            self::STORE['VERIFICATION_FAILED'] => 'Failed to verify store.',
            self::STORE['ACTIVATION_FAILED'] => 'Failed to activate store.',

            // Validation errors (40xx)
            self::VALIDATION['INVALID_INPUT'] => 'The provided input is invalid.',
            self::VALIDATION['MISSING_FIELD'] => 'A required field is missing.',
            self::VALIDATION['INVALID_FORMAT'] => 'The provided data format is invalid.',
            self::VALIDATION['INVALID_EMAIL'] => 'Please provide a valid email address.',
            self::VALIDATION['INVALID_PHONE'] => 'Please provide a valid phone number.',
            self::VALIDATION['FIELD_TOO_LONG'] => 'The provided value is too long.',
            self::VALIDATION['FIELD_TOO_SHORT'] => 'The provided value is too short.',
            self::VALIDATION['INVALID_OTP'] => 'The provided OTP is invalid or has expired.',
            self::VALIDATION['INVALID_TOKEN'] => 'The provided token is invalid or has expired.',

            // System errors (50xx)
            self::SYSTEM['INTERNAL_ERROR'] => 'An internal server error occurred. Please try again later.',
            self::SYSTEM['SERVICE_UNAVAILABLE'] => 'The service is currently unavailable. Please try again later.',
            self::SYSTEM['MAINTENANCE_MODE'] => 'The service is currently under maintenance. Please try again later.',
            self::SYSTEM['DATABASE_ERROR'] => 'A database error occurred. Please try again later.',
            self::SYSTEM['EXTERNAL_SERVICE_ERROR'] => 'An error occurred with an external service. Please try again later.',

            // Permission errors (60xx)
            self::PERMISSION['DENIED'] => 'You do not have permission to perform this action.',
            self::PERMISSION['INSUFFICIENT_PRIVILEGES'] => 'Your account does not have sufficient privileges for this action.',
            self::PERMISSION['UNAUTHORIZED_ACCESS'] => 'Unauthorized access attempt.',
            self::PERMISSION['RESOURCE_OWNERSHIP_REQUIRED'] => 'You must be the owner of this resource to perform this action.',
            self::PERMISSION['IP_NOT_ALLOWED'] => 'Access from your IP address is not allowed.',

            // API errors (70xx)
            self::API['RATE_LIMIT_EXCEEDED'] => 'Rate limit exceeded. Please try again later.',
            self::API['INVALID_REQUEST'] => 'The request is invalid or malformed.',
            self::API['METHOD_NOT_ALLOWED'] => 'The requested method is not allowed for this endpoint.',
            self::API['NOT_ACCEPTABLE'] => 'The requested content type is not supported.',
            self::API['UNSUPPORTED_MEDIA_TYPE'] => 'The request entity has a media type which is not supported.',
            self::API['TOO_MANY_REQUESTS'] => 'Too many requests. Please try again later.',

            // Business logic errors (80xx)
            self::BUSINESS['RESOURCE_CONFLICT'] => 'A resource with this identifier already exists.',
            self::BUSINESS['OPERATION_NOT_ALLOWED'] => 'This operation is not allowed in the current context.',
            self::BUSINESS['QUOTA_EXCEEDED'] => 'You have exceeded your quota for this resource.',
            self::BUSINESS['INVALID_STATE'] => 'The operation cannot be performed in the current state.',
            self::BUSINESS['BUSINESS_RULE_VIOLATION'] => 'This action violates a business rule.',
        ];

        return $errorMessages[$errorCode] ?? 'An unknown error occurred.';
    }

    /**
     * Get error code by category and name.
     *
     * @param string $category Error category (e.g., 'AUTH', 'USER')
     * @param string $name Error name (e.g., 'NOT_FOUND', 'INVALID_CREDENTIALS')
     * @return string|null Error code or null if not found
     */
    public static function getErrorCode(string $category, string $name): ?string
    {
        $categories = [
            'AUTH' => self::AUTH,
            'USER' => self::USER,
            'STORE' => self::STORE,
            'VALIDATION' => self::VALIDATION,
            'SYSTEM' => self::SYSTEM,
            'PERMISSION' => self::PERMISSION,
            'API' => self::API,
            'BUSINESS' => self::BUSINESS,
        ];

        return $categories[$category][$name] ?? null;
    }
}
