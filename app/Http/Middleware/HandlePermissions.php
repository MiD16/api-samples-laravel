<?php

namespace App\Http\Middleware;

use App\Attributes\RequirePermission;
use App\Exceptions\Authentication\AuthenticationFailedException;
use App\Services\PermissionService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use ReflectionMethod;

class HandlePermissions
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): mixed
    {
        $controller = $request->route()->getController();
        $method = $request->route()->getActionMethod();

        if (!$controller || !$method) {
            return $next($request);
        }

        $reflection = new ReflectionMethod($controller, $method);
        $attributes = $reflection->getAttributes(RequirePermission::class);

        foreach ($attributes as $attribute) {
            $requirePermission = $attribute->newInstance();
            if (!PermissionService::hasPermission($requirePermission->permission, $request)) {
                throw new AuthenticationFailedException("Permission required: {$requirePermission->permission}");
            }
        }

        return $next($request);
    }
}
