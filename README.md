# Store Service

## Description

The Store Service is a microservice responsible for registering and managing stores, verifying owners, store settings, analytics, and reports. It provides a comprehensive API for managing the complete store lifecycle.

## Responsibilities

- Store registration and management
- Store owner verification
- Store ratings management

## Key Features

### Store Management
- Create, update, and delete stores
- Advanced store search
- Nearby stores
- Restore deleted stores

### Ratings
- Add and update ratings
- View average ratings
- Rating distribution
- Mark ratings as helpful

## Main APIs

### Store Management
```
GET    /api/v1/stores                    - List all stores
GET    /api/v1/stores/{id}               - Show store details
POST   /api/v1/stores                    - Create new store
PUT    /api/v1/stores/{id}               - Update store
DELETE /api/v1/stores/{id}               - Delete store
POST   /api/v1/stores/{id}/force-delete  - Permanent delete
POST   /api/v1/stores/{id}/restore       - Restore deleted store
POST   /api/v1/stores/delete-many        - Bulk delete
GET    /api/v1/stores/count              - Store count
GET    /api/v1/stores/city/{city}        - Stores by city
GET    /api/v1/stores/nearby             - Nearby stores
GET    /api/v1/stores/search             - Advanced search
```

### Ratings
```
GET    /api/v1/stores/{id}/rates                      - List store ratings
POST   /api/v1/stores/{id}/rates                      - Add new rating
PUT    /api/v1/stores/{id}/rates/{rating_id}          - Update rating
DELETE /api/v1/stores/{id}/rates/{rating_id}          - Delete rating
GET    /api/v1/stores/{id}/rates/{rating_id}          - Show rating details
POST   /api/v1/stores/{id}/rates/{rating_id}/force-delete - Permanent delete
POST   /api/v1/stores/{id}/rates/{rating_id}/restore  - Restore deleted rating
POST   /api/v1/stores/{id}/rates/delete-many         - Bulk delete
GET    /api/v1/stores/{id}/rates/average             - Average rating
GET    /api/v1/stores/{id}/rates/distribution        - Rating distribution
POST   /api/v1/stores/{id}/rates/{rating_id}/helpful - Mark rating as helpful
GET    /api/v1/stores/{id}/rates/user/{user_id}       - User ratings
GET    /api/v1/stores/{id}/rates/recent               - Recent ratings
```

## Published Events

-   `store.created` - New store created
-   `store.updated` - Store updated
-   `store.deleted` - Store deleted
-   `store.restored` - Deleted store restored
-   `store.rating.created` - New rating created
-   `store.rating.updated` - Rating updated
-   `store.rating.deleted` - Rating deleted

## Event Listeners

### Store Management Listeners
- **StoreCreatedListener** - Handle new store creation
  - Send welcome notification to owner
  - Initialize default store settings
  - Update platform statistics
  - Send notifications to administrators
- **StoreUpdatedListener** - Handle store data updates
  - Log changes in activity log
  - Update search index
  - Notify owner of important changes
- **StoreDeletedListener** - Handle store deletion
  - Archive store data
  - Cancel all active orders
  - Notify customers and assistants
- **StoreRestoredListener** - Handle deleted store restoration
  - Restore archived data
  - Reactivate links
  - Notify owner of restoration

### Rating Listeners
- **StoreRatingCreatedListener** - Handle new rating creation
  - Calculate new average rating
  - Update store ranking
  - Notify owner of new rating
  - Analyze rating for suggested improvements
- **StoreRatingUpdatedListener** - Handle rating updates
  - Recalculate average rating
  - Update store ranking
  - Log modification in rating history
- **StoreRatingDeletedListener** - Handle rating deletion
  - Recalculate average rating
  - Update store ranking
  - Archive deleted rating

## Databases

-   **MySQL**: Primary database
-   **Redis**: For caching and sessions
