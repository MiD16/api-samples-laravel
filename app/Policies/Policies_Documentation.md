# Application Policies Documentation

## Overview

The `app/Policies` folder contains authorization policies that determine whether an authenticated user can perform a specific action on a specific resource. These policies use Laravel's Gates system to control access to different resources in the application.

## Policy Structure

Each policy inherits from standard verification methods and provides the following methods:
- `viewAny()` - View list of resources
- `view()` - View a specific resource
- `create()` - Create a new resource
- `update()` - Update an existing resource
- `delete()` - Delete a resource

## Available Policies

### 1. StorePolicy
**File:** `StorePolicy.php`  
**Model:** `App\Models\Store`

**Purpose:** Control access to store operations

**Permissions Used:**
- `stores.view` - View any store
- `stores.create` - Create a new store
- `stores.update` - Update a store
- `stores.delete` - Delete a store

**Authorization Logic:**
- Authenticated users can view the list of stores
- Store owners can view, update, and delete their store
- Users with `stores.view` permission can view any store
- Users with `stores.create` permission can create new stores
- Administrators have access to all operations

---

### 2. StoreRatingPolicy
**File:** `StoreRatingPolicy.php`  
**Model:** `App\Models\StoreRating`

**Purpose:** Control access to store ratings

**Permissions Used:**
- `store_ratings.view` - View store ratings
- `store_ratings.create` - Create a new rating
- `store_ratings.update` - Update rating
- `store_ratings.delete` - Delete rating

**Authorization Logic:**
- Authenticated users can view the list of ratings
- Users can only view their own ratings
- Store owners can view their store's ratings
- Users can manage their own ratings

---

## Common Authorization Pattern

### Authentication Check
All policies first check that the user is authenticated:
```php
$user = Auth::user();
if (!$user) {
    return Response::deny('Authentication required.');
}
```

### Ownership Check
Most policies check if the user owns the resource:
```php
if ($resource && $user->ownsResource($resource->id)) {
    return Response::allow();
}
```

### Permission Check
All policies support direct permissions:
```php
if ($user->hasPermission('resource.action')) {
    return Response::allow();
}
```

## Application Registration

All policies are registered in `AppServiceProvider.php`:
```php
// Register store policies
Gate::policy(Store::class, StorePolicy::class);
Gate::policy(StoreRating::class, StoreRatingPolicy::class);
// ... other policies
```

## Using Policies

### In Controllers:
```php
$this->authorize('view', $store);
$this->authorize('update', $store);
```

### In Templates (Blade):
```blade
@can('update', $store)
    <!-- Show edit button -->
@endcan
```

### Using Gates Directly:
```php
if (Gate::allows('stores.create')) {
    // Allow creation
}
```

## Best Practices

1. **Separation of Concerns:** Each policy deals with only one resource
2. **Consistent Verification:** All policies use the same verification pattern
3. **Default Security:** Access is denied by default
4. **Granular Permissions:** Use specific permissions for each action
5. **Ownership:** Check user ownership of resource before allowing access

## Maintenance

When adding a new resource:
1. Create a new policy in `app/Policies/`
2. Register the policy in `AppServiceProvider.php`
3. Define required permissions in configuration file
4. Test all authorization scenarios
