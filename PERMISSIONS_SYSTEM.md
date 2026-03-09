# Permission System Documentation

## Overview

This application uses a comprehensive, declarative permission system that provides fine-grained access control without repetitive hardcoded checks.

## Architecture

### 1. Permission Attributes
- **Location**: `app/Attributes/RequirePermission.php`
- **Usage**: Declarative attributes on controller methods
- **Example**: `#[RequirePermission('stores.create')]`

### 2. Permission Middleware
- **Location**: `app/Http/Middleware/HandlePermissions.php`
- **Purpose**: Automatically reads attributes and enforces permissions
- **Registration**: Applied globally to API routes

### 3. Permission Policies
- **Location**: `app/Policies/`
- **Purpose**: Resource-specific authorization logic
- **Usage**: Laravel's built-in policy system

### 4. JWT Integration
- **Location**: `app/Auth/JWTUser.php`
- **Features**: Built-in permission checking methods
- **Methods**: `hasPermission()`, `hasAnyPermission()`, `hasAllPermissions()`

## Permission Structure

### Store Permissions
- `stores.view` - View stores
- `stores.create` - Create stores
- `stores.update` - Update stores
- `stores.delete` - Soft delete stores
- `stores.force_delete` - Permanently delete stores (admin only)
- `stores.restore` - Restore deleted stores
- `stores.verify` - Verify stores
- `stores.feature` - Feature stores

### Store Rating Permissions
- `store_ratings.view` - View store ratings
- `store_ratings.create` - Create store ratings
- `store_ratings.update` - Update store ratings
- `store_ratings.delete` - Delete store ratings

## Permission Logic

### Admin Users
- Admin users (`is_admin = true`) have access to all permissions
- No explicit permission checks needed for admins

### Store Owners
- Store owners can manage their own stores
- Allowed permissions: `stores.update`, `stores.delete`, `stores.restore`
- Automatic ownership detection via `user->ownsStore($storeId)`

### Regular Users
- Access based on explicit permissions in JWT token
- Permissions array in JWT: `["permissions" => ["stores.view", "stores.create"]]`

### Wildcard Permissions
- `*` - Access to everything
- `stores.*` - Access to all store operations
- `store_ratings.*` - Access to all Ratings

## Implementation Examples

### Controller Method with Permission
```php
#[RequirePermission('stores.create')]
public function store(CreateStoreRequest $request): JsonResponse
{
    // Method implementation - no permission checks needed
}
```

### Policy Method
```php
public function update(?Store $store): Response
{
    $user = Auth::user();
    
    // Admin can update any store
    if ($user->is_admin) {
        return Response::allow();
    }
    
    // Store owner can update their own store
    if ($store && $user->ownsStore($store->id)) {
        return Response::allow();
    }
    
    return Response::deny('Unauthorized to update this store.');
}
```

### JWT Token Structure
```json
{
    "id": "user-uuid",
    "email": "user@example.com",
    "roles": ["store_owner"],
    "permissions": ["stores.create", "stores.update", "stores.delete"],
    "store_ids": ["store-uuid-1", "store-uuid-2"]
}
```

## Usage Guidelines

### Adding New Permissions
1. Define permission in appropriate policy
2. Add `#[RequirePermission('permission.name')]` to controller method
3. Update JWT token to include permission
4. Test with different user roles

### Store Owner Logic
- Store ownership is determined by `user->ownsStore($storeId)`
- This checks if the store ID is in the user's `store_ids` array
- Works automatically for store-specific permissions

### Admin Override
- All admin users bypass permission checks
- Admin status determined by `user->is_admin` property
- No additional configuration needed

## Security Features

### Automatic Enforcement
- Permissions enforced via middleware before controller execution
- No manual checks required in controller methods
- Centralized permission logic reduces errors

### Granular Control
- Resource-specific permissions for fine-tuned access
- Owner-based permissions for self-service management
- Admin override for system management

### JWT Integration
- Permissions embedded in JWT tokens
- No database queries for permission checks
- Stateless permission validation

## Migration from Manual Checks

### Before (Manual Checks)
```php
public function update($id, Request $request)
{
    $store = Store::find($id);
    if (!$store || $store->owner_id != Auth::id()) {
        abort(403, 'Unauthorized');
    }
    // Method implementation
}
```

### After (Declarative Permissions)
```php
#[RequirePermission('stores.update')]
public function update($id, Request $request)
{
    // Method implementation - permission handled automatically
}
```

## Benefits

1. **DRY Principle**: No repetitive permission checks
2. **Maintainability**: Centralized permission logic
3. **Security**: Consistent enforcement across all endpoints
4. **Flexibility**: Easy to add/modify permissions
5. **Performance**: No database queries for permission validation
6. **Clarity**: Declarative permissions make code more readable

## Testing

### Permission Testing
```php
// Test admin access
$this->actingAs($adminUser)
     ->postJson('/api/v1/stores', $data)
     ->assertStatus(201);

// Test insufficient permissions
$this->actingAs($regularUser)
     ->deleteJson('/api/v1/stores/force-delete/'.$storeId)
     ->assertStatus(403);
```

### JWT Testing
```php
// Create user with specific permissions
$user = $this->createAuthenticatedUser([
    'permissions' => ['stores.view', 'stores.create']
]);
```

This permission system provides a robust, scalable, and maintainable way to handle authorization across the entire application.
