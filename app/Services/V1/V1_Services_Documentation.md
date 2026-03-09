# V1 Services Documentation

## Overview

The `app/Services/V1` folder contains the first version service layer of the application, which provides specialized business logic for managing stores and their associated resources. These services act as intermediaries between controllers and repositories, implementing complex business rules and providing a clean API interface for store-related operations.

## Service Structure

Each service follows a unified design pattern:
- **Dependency Injection:** Use repositories for data access
- **Exception Handling:** Handle specialized exceptions for each domain
- **Permission Verification:** Apply authentication and authorization rules
- **Events:** Fire Laravel events when important actions occur

## Available Services

### 1. StoreService
**File:** `StoreService.php`  
**Primary Model:** `App\Models\Store`  
**Repository:** `App\Repositories\V1\StoreRepository`

**Purpose:** Manage complete store lifecycle

**Main Operations:**
- **Store Creation:** `createStore()` - Create new store with unique slug generation
- **Store Update:** `updateStore()` - Update store information
- **Store Deletion:** `deleteStore()` - Soft/hard store deletion
- **Store Restoration:** `restoreStore()` - Restore deleted store
- **Search and Filter:** `searchStores()`

**Laravel Events:**
- `StoreCreated` - When a new store is created

---

### 2. StoreRateService
**File:** `StoreRateService.php`  
**Primary Model:** `App\Models\StoreRating`  
**Repository:** `App\Repositories\V1\StoreRateRepository`

**Purpose:** Manage store ratings and customer reviews

**Main Operations:**
- **Get Ratings:** `getStoreRatings()`, `getRatingById()`
- **Add Rating:** `addRating()` - Add new rating to store
- **Update Rating:** `updateRating()` - Update existing rating
- **Delete Rating:** `deleteRating()` - Delete rating
- **Calculate Average:** `calculateAverageRating()` - Calculate average ratings

**Business Rules:**
- Verify user can rate the store
- Prevent duplicate ratings from same user
- Validate rating values (1-5 stars)

**Specialized Exceptions:**
- `StoreNotFoundException` - Store not found
- `StoreRatingNotFoundException` - Rating not found
- `StoreRatingAlreadyExistsException` - Rating already exists
- `PermissionDeniedException` - Insufficient permissions

---

## Common Usage Pattern

### Dependency Injection
```php
// In controller
public function __construct(StoreService $storeService)
{
    $this->storeService = $storeService;
}
```

### Exception Handling
```php
try {
    $store = $this->storeService->createStore($data);
    return ApiResponse::success($store);
} catch (StoreAlreadyExistsException $e) {
    return ApiResponse::error('STORE_EXISTS', $e->getMessage());
}
```

## Best Practices

### 1. Separation of Concerns
- Each service deals with only one domain
- Repositories handle data access
- Services implement business logic

### 2. Error Handling
- Use specialized exceptions for each domain
- Provide clear error messages
- Log errors for review

### 3. Performance
- Use caching for frequently accessed data
- Optimize queries for large datasets
- Process long-running operations in background

### 4. Security
- Verify permissions for every operation
- Validate input data
- Protect sensitive files

### 5. Testing
- Write unit tests for each service
- Test success and failure scenarios
- Test performance for large operations

## System Integration

### Relationship with Repositories
- Services use repositories for data access
- Repositories provide unified database interface
- Separation facilitates unit testing and data source replacement

### Relationship with Events
- Services fire events when important actions occur
- Listeners handle side effects
- Events support distributed systems and asynchronous processing

### Relationship with Permission Verification
- Services integrate with permission system
- Verify ownership and permissions before operations
- Support granular permissions and resource-level access

## Maintenance and Development

### Adding New Service
1. Create service class in `app/Services/V1/`
2. Inject required repository in constructor
3. Implement basic CRUD methods
4. Add specialized business logic
5. Handle appropriate exceptions
6. Write tests

### Modifying Existing Service
1. Review current service interface
2. Ensure compatibility with existing code
3. Add tests for new functionality
4. Update documentation
5. Review performance

### Version Migration
- Maintain backward compatibility
- Use appropriate version naming
- Document breaking changes
- Provide migration tools when needed

## Summary

V1 services provide a robust and flexible business logic layer for managing stores and their resources. Thanks to modular design, organized exception handling, and integration with Laravel system, these services provide a solid foundation for building complex e-commerce applications.
