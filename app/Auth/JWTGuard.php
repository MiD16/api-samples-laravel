<?php

namespace App\Auth;

use App\Exceptions\JWT\JWTAuthenticationException;
use App\Exceptions\JWT\JWTTokenExpiredException;
use App\Exceptions\JWT\JWTTokenInvalidException;
use App\Exceptions\JWT\JWTTokenMalformedException;
use App\Exceptions\JWT\JWTTokenMissingException;
use App\Exceptions\JWT\JWTTokenNotBeforeException;
use Illuminate\Auth\GuardHelpers;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\Guard;
use Illuminate\Contracts\Auth\UserProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * JWT Authentication Guard
 * Verifies and authenticates JWT tokens
 */
class JWTGuard implements Guard
{
    use GuardHelpers;

    /**
     * Request instance
     */
    protected Request $request;

    /**
     * JWT token
     */
    protected ?string $token = null;

    /**
     * Data extracted from JWT token
     */
    protected ?array $payload = null;

    /**
     * Public key for JWT token verification
     */
    protected string $publicKey;

    /**
     * Whether JWT bypass mode is enabled
     */
    protected bool $bypassMode;

    /**
     * Create a new JWT guard instance
     *
     * @param UserProvider $provider The user provider
     * @param Request $request The request instance
     * @param string|null $publicKey Public key for token verification
     */
    public function __construct(UserProvider $provider, Request $request, string $publicKey = null)
    {
        $this->provider = $provider;
        $this->request = $request;
        $this->publicKey = $publicKey ?? $this->getPublicKey();
        $this->bypassMode = config('jwt.bypass', false);
    }

    /**
     * Get the currently authenticated user
     */
    public function user(): ?JWTUser
    {
        if ($this->user !== null) {
            return $this->user;
        }

        // If bypass mode is enabled, return a dummy user
        if ($this->bypassMode) {
            return $this->user = $this->createDummyUser();
        }

        return $this->user = $this->authenticate();
    }

    /**
     * Validate user credentials
     * Not applicable for JWT authentication
     */
    public function validate(array $credentials = []): bool
    {
        return false;
    }

    /**
     * Determine if the current user is authenticated
     */
    public function check(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Determine if the current user is a guest
     */
    public function guest(): bool
    {
        return !$this->check();
    }

    /**
     * Get the ID of the currently authenticated user
     */
    public function id(): ?string
    {
        return $this->user()?->getAuthIdentifier();
    }

    /**
     * Set the current user
     */
    public function setUser(Authenticatable $user): void
    {
        if ($user instanceof JWTUser) {
            $this->user = $user;
        } else {
            $this->user = null;
        }
    }

    /**
     * Authenticate user based on JWT token
     */
    protected function authenticate(): ?JWTUser
    {
        try {
            $this->token = $this->getTokenFromRequest();

            if (!$this->token) {
                throw new JWTTokenMissingException();
            }

            $this->payload = $this->decodeToken($this->token);

            // Check if token is stored as invalid
            $cacheKey = 'jwt_invalid:' . md5($this->token);
            if (Cache::has($cacheKey)) {
                throw new JWTTokenInvalidException();
            }

            return new JWTUser($this->payload);

        } catch (JWTTokenMissingException $e) {
            throw $e;
        } catch (\Exception $e) {
            Log::warning('JWT authentication failed', [
                'error' => $e->getMessage(),
                'token' => substr($this->token ?? '', 0, 20) . '...'
            ]);

            // Store invalid token to prevent repeated decode attempts
            if ($this->token) {
                $cacheKey = 'jwt_invalid:' . md5($this->token);
                Cache::put($cacheKey, true, now()->addMinutes(5));
            }

            throw $this->mapJwtException($e);
        }
    }

    /**
     * Extract JWT token from request
     */
    protected function getTokenFromRequest(): ?string
    {
        $authorization = $this->request->header('Authorization');

        if (!$authorization) {
            return null;
        }

        // Remove "Bearer " prefix
        if (str_starts_with($authorization, 'Bearer ')) {
            return substr($authorization, 7);
        }

        return null;
    }

    /**
     * Decode and verify JWT token
     */
    protected function decodeToken(string $token): array
    {
        try {
            // Split token into parts
            $parts = explode('.', $token);

            if (count($parts) !== 3) {
                throw new JWTTokenMalformedException();
            }

            // Decode header and payload
            $header = json_decode(base64_decode($parts[0]), true);
            $payload = json_decode(base64_decode($parts[1]), true);

            if (!$header || !$payload) {
                throw new JWTTokenMalformedException();
            }

            // Verify signature
            if (!$this->verifySignature($parts[0], $parts[1], $parts[2])) {
                throw new JWTTokenInvalidException();
            }

            // Check token expiration
            if (isset($payload['exp']) && $payload['exp'] < time()) {
                throw new JWTTokenExpiredException();
            }

            // Check not before condition
            if (isset($payload['nbf']) && $payload['nbf'] > time()) {
                throw new JWTTokenNotBeforeException();
            }

            // Validate required claims
            $this->validateRequiredClaims($payload);

            return $payload;

        } catch (\JsonException $e) {
            throw new JWTTokenMalformedException();
        }
    }

    /**
     * Verify JWT signature using public key
     */
    protected function verifySignature(string $header, string $payload, string $signature): bool
    {
        $data = $header . '.' . $payload;
        $expectedSignature = hash_hmac('sha256', $data, $this->publicKey, true);
        $expectedSignatureBase64 = base64_encode($expectedSignature);

        return hash_equals($expectedSignatureBase64, $signature);
    }

    /**
     * Validate required JWT claims
     */
    protected function validateRequiredClaims(array $payload): void
    {
        $requiredClaims = ['id', 'iat']; // ID and issued at time

        foreach ($requiredClaims as $claim) {
            if (!isset($payload[$claim])) {
                throw new JWTTokenInvalidException("Missing required claim: {$claim}");
            }
        }
    }

    /**
     * Map JWT exceptions to custom exceptions
     */
    protected function mapJwtException(\Exception $e): \Exception
    {
        $message = strtolower($e->getMessage());

        if (str_contains($message, 'expired')) {
            return new JWTTokenExpiredException($e->getMessage());
        }

        if (str_contains($message, 'malformed') || str_contains($message, 'invalid json')) {
            return new JWTTokenMalformedException($e->getMessage());
        }

        if (str_contains($message, 'signature') || str_contains($message, 'invalid')) {
            return new JWTTokenInvalidException($e->getMessage());
        }

        if (str_contains($message, 'not before')) {
            return new JWTTokenNotBeforeException($e->getMessage());
        }

        return new JWTAuthenticationException($e->getMessage());
    }

    /**
     * Get public key from environment variables or settings
     */
    public function getPublicKey(): string
    {
        // Try to get from environment variables first
        $publicKey = env('JWT_PUBLIC_KEY');

        if ($publicKey) {
            return $publicKey;
        }

        // Try to get from settings
        $publicKey = config('jwt.public_key');

        if ($publicKey) {
            return $publicKey;
        }

        // Fallback to default key (for development)
        return 'your-default-public-key-here';
    }

    /**
     * Create dummy user for bypass mode
     */
    protected function createDummyUser(): JWTUser
    {
        // Try to get actual user from database for testing
        $user = \App\Models\User::first();

        $dummyAttributes = [
            'id' => $user ? $user->id : 1,
            'roles' => ['admin'],
            'permissions' => ['*'], // All permissions for admin
            'store_ids' => [], // No specific stores
            'email' => $user ? $user->email : 'bypass@example.com',
            'name' => $user ? $user->name : 'Bypass User',
            'bypass_mode' => true
        ];

        return new JWTUser($dummyAttributes);
    }

    /**
     * Get current JWT token
     */
    public function getToken(): ?string
    {
        return $this->token;
    }

    /**
     * Get current JWT payload
     */
    public function getPayload(): ?array
    {
        return $this->payload;
    }
}
