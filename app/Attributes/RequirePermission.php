<?php

namespace App\Attributes;

use Attribute;

/**
 * Attribute to require specific permission for method access
 * Used for access control based on permissions
 */
#[Attribute(Attribute::TARGET_METHOD)]
class RequirePermission
{
    /**
     * Create permission requirement attribute
     *
     * @param string $permission The required permission
     * @param string|null $resource The resource associated with the permission (optional)
     */
    public function __construct(
        public readonly string $permission,
        public readonly ?string $resource = null
    ) {
    }
}
