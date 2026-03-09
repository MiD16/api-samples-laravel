# V1 Controllers Documentation

## Overview

The `app/Http/Controllers/V1` folder contains the first version API controllers, which provide RESTful endpoints for managing stores and related resources. These controllers act as an interface between HTTP requests and the service layer, implementing permission verification, data validation, and exception handling.

## Controller Structure

All controllers follow the standard design pattern:
- **Dependency Injection:** Use services for business logic
- **Permission Verification:** Use `#[RequirePermission]` attribute
- **Request Validation:** Use custom request classes
- **Exception Handling:** Handle specialized exceptions
- **Unified API Responses:** Use `ApiResponse` for consistent responses

## Available Controllers

### 1. StoreController
**File:** `StoreController.php`  
**Services:** `StoreService`
**Repository:** `StoreRepository`

**Purpose:** Manage basic and advanced store operations

#### Main Endpoints:

##### Basic CRUD Operations
- **GET `/stores`** - `index()` - List stores with filtering and pagination
- **GET `/stores/{id}`** - `show()` - Show specific store details
- **POST `/stores`** - `store()` - Create new store
- **PUT `/stores/{id}`** - `update()` - Update existing store
- **DELETE `/stores/{id}`** - `delete()` - Delete store (soft delete)

##### Advanced Operations
- **DELETE `/stores/force-delete/{store_id}`** - `forceDelete()` - Permanent store deletion
- **GET `/stores/restore/{store_id}`** - `restore()` - Restore deleted store

#### Permission Verification:
```php
#[RequirePermission('stores.view')]     // For viewing
#[RequirePermission('stores.create')]    // For creation
#[RequirePermission('stores.update')]    // For updating
#[RequirePermission('stores.delete')]    // For deletion
#[RequirePermission('stores.force_delete')] // For permanent deletion
```

#### Fired Events:
- `StoreCreated` - When a new store is created
- `StoreUpdated` - When store is updated
- `StoreDeleted` - When store is deleted

---

### 2. StoreRatingController
**File:** `StoreRatingController.php` 
**Service:** `StoreRateService`

**Purpose:** Manage store ratings and customer reviews

#### Endpoints:
- **GET `/store-ratings`** - `index()` - List ratings
- **GET `/store-ratings/{id}`** - `show()` - Show specific rating
- **POST `/store-ratings`** - `create()` - Add new rating
- **PUT `/store-ratings/{id}`** - `update()` - Update rating
- **DELETE `/store-ratings/{id}`** - `delete()` - Delete rating
- **DELETE `/store-ratings/force-delete/{store_rate_id}`** - `forceDelete()` - Permanent delete
- **GET `/store-ratings/restore/{store_rate_id}`** - `restore()` - Restore

#### Permission Verification:
```php
#[RequirePermission('store_ratings.view')]
#[RequirePermission('store_ratings.create')]
#[RequirePermission('store_ratings.update')]
#[RequirePermission('store_ratings.delete')]
```

#### Validation Rules:
- Validate rating values (1-5 stars)
- Prevent duplicate ratings from same user
- Verify store existence

#### Events:
- `StoreRated` - When adding new rating

---

## Common Design Pattern

### 1. Controller Structure
```php
class ExampleController extends Controller
{
    protected ServiceType $service;

    public function __construct(ServiceType $service)
    {
        $this->service = $service;
    }

    #[RequirePermission('resource.action')]
    public function methodName(Request $request): JsonResponse
    {
        try {
            // Request validation
            $validated = $request->validate([...]);
            
            // Execute operation
            $result = $this->service->method($validated);
            
            // Return response
            return ApiResponse::success($result);
        } catch (Exception $e) {
            return ApiResponse::fromException($e);
        }
    }
}
```

### 2. Permission Verification
```php
#[RequirePermission('stores.view')]
#[RequirePermission('stores.create')]
#[RequirePermission('stores.update')]
#[RequirePermission('stores.delete')]
```

### 3. Exception Handling
```php
try {
    $result = $this->service->method($data);
    return ApiResponse::success($result);
} catch (SpecificException $e) {
    return ApiResponse::error('ERROR_CODE', $e->getMessage());
} catch (Exception $e) {
    return ApiResponse::fromException($e);
}
```

### 4. Data Validation
```php
$validated = $request->validate([
    'field1' => 'required|string|max:255',
    'field2' => 'nullable|integer|min:1',
    'email' => 'required|email|unique:stores',
    'file' => 'nullable|file|mimes:jpg,png|max:2048'
]);
```

## Custom Request Classes

Controllers use custom request classes for data validation:

### Examples:
- `CreateStoreRequest` - For validating store creation data
- `UpdateStoreRequest` - For validating store update data
- `CreateStoreRateRequest` - For validating rating data
- `ApproveStoreRequestRequest` - For validating request approval data

## Events

Controllers fire Laravel events when important actions occur:

### Store Events:
- `StoreCreated` - New store created
- `StoreUpdated` - Store updated
- `StoreDeleted` - Store deleted

## Unified Responses

All controllers use `ApiResponse` for unified responses:

### Success Response:
```php
return ApiResponse::success($data, 'Operation completed successfully');
```

### Error Response:
```php
return ApiResponse::error('ERROR_CODE', 'Error message', $data, $meta, $statusCode);
```

### Paginated Response:
```php
return ApiResponse::fromPaginator($paginator, 'Data retrieved successfully');
```

## Permission Verification

### RequirePermission Attribute:
```php
#[RequirePermission('stores.view')]
public function index(): JsonResponse
{
    // Code
}
```

### Dynamic Verification:
```php
private function checkPermission(Store $store): void
{
    if (!$this->hasPermission('stores.view', $store)) {
        throw new PermissionDeniedException();
    }
}
```

## File Handling

### File Upload:
```php
if ($request->hasFile('logo')) {
    $logoPath = $this->storeService->uploadLogo($request->file('logo'));
    $data['logo'] = $logoPath;
}
```

### File Validation:
```php
'logo' => 'nullable|file|mimes:jpg,png,svg|max:2048',
'cover' => 'nullable|file|mimes:jpg,png|max:5120'
```

## Best Practices

### 1. Separation of Concerns
- Controllers handle HTTP requests only
- Services contain business logic
- Repositories handle data access

### 2. Permission Verification
- Use `#[RequirePermission]` attribute for permission checks
- Verify resource ownership before operations
- Apply principle of least privilege

### 3. Error Handling
- Use specialized exceptions for each domain
- Provide clear and helpful error messages
- Log errors for review and debugging

### 4. Data Validation
- Use custom request classes
- Validate all inputs
- Provide clear validation messages to users

### 5. Performance
- Use caching for frequently accessed data
- Optimize queries for large datasets
- Process long-running operations asynchronously

## System Integration

### Relationship with Services:
- Controllers call services to execute operations
- Services provide unified interface for business logic
- Separation facilitates testing and maintenance

### Relationship with Routes:
- Each controller is linked to specific route groups
- Use unified route naming
- Apply middleware appropriately

### Relationship with Events:
- Controllers fire events for important actions
- Listeners handle side effects
- Events support distributed systems

## Testing

### Unit Tests:
```php
public function test_store_creation()
{
    $response = $this->postJson('/api/v1/stores', [
        'title' => 'Test Store',
        'description' => 'Test Description'
    ]);

    $response->assertStatus(201)
             ->assertJson(['success' => true]);
}
```

### Integration Tests:
- Test complete request flow
- Test permission verification
- Test exception handling

## Maintenance and Development

### Adding New Controller:
1. Create controller class in `app/Http/Controllers/V1/`
2. Inject required services
3. Implement basic CRUD endpoints
4. Add permission verification
5. Create custom request classes
6. Write tests

### Modifying Existing Controller:
1. Review current interface
2. Ensure backward compatibility
3. Add tests for new functionality
4. Update documentation
5. Review performance

## Summary

V1 controllers provide a robust and flexible RESTful interface for managing store resources. Thanks to modular design, advanced permission verification, and organized exception handling, these controllers provide a solid foundation for building scalable and maintainable APIs.
