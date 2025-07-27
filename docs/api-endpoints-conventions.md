# API Endpoints Naming Conventions

## Overview

This document outlines the naming conventions for API endpoints and their associated tests in the FTTH Interventions Photos API project. This API provides comprehensive CRUD operations for managing FTTH network intervention photos with advanced filtering, pagination, and security features.

## REST API Endpoints

### Interventions Resource

| Method | Endpoint | Controller Method | Description | Test Method |
|--------|----------|-------------------|-------------|-------------|
| GET | `/api/interventions` | `InterventionsController::index()` | List all interventions with pagination & filtering | `testGetInterventionsList()` |
| GET | `/api/interventions/{id}` | `InterventionsController::show()` | Get single intervention with photos count | `testGetSingleIntervention()` |
| GET | `/api/interventions?service_reference={ref}` | `InterventionsController::index()` | Filter by service reference | `testGetInterventionsByServiceReference()` |
| GET | `/api/interventions?internal_order={cmd}` | `InterventionsController::index()` | Filter by internal order | `testGetInterventionsByInternalOrder()` |
| GET | `/api/interventions?page=1&limit=20` | `InterventionsController::index()` | Paginated results | `testGetInterventionsWithPagination()` |
| POST | `/api/interventions` | `InterventionsController::create()` | Create new intervention | `testCreateIntervention()` |
| PUT | `/api/interventions/{id}` | `InterventionsController::update()` | Update existing intervention | `testUpdateIntervention()` |
| DELETE | `/api/interventions/{id}` | `InterventionsController::delete()` | Delete intervention | `testDeleteIntervention()` |

### Photos Resource

| Method | Endpoint | Controller Method | Description | Test Method |
|--------|----------|-------------------|-------------|-------------|
| GET | `/api/photos` | `PhotoController::index()` | List all photos with filtering & pagination | `testGetPhotosList()` |
| GET | `/api/photos/{id}` | `PhotoController::show()` | Get single photo with intervention data | `testGetSinglePhoto()` |
| GET | `/api/photos?service_reference={ref}` | `PhotoController::index()` | Filter photos by service reference | `testGetPhotosByServiceReference()` |
| GET | `/api/photos?internal_order={cmd}` | `PhotoController::index()` | Filter photos by internal order | `testGetPhotosByInternalOrder()` |
| GET | `/api/photos?format=image/jpeg` | `PhotoController::index()` | Filter photos by format | `testGetPhotosByFormat()` |
| POST | `/api/interventions/{id}/photos` | `PhotoController::upload()` | Upload photo to intervention | `testUploadPhoto()` |
| DELETE | `/api/photos/{id}` | `PhotoController::delete()` | Delete photo | `testDeletePhoto()` |

### Nested Resource (Photos within Interventions)

| Method | Endpoint | Controller Method | Description | Test Method |
|--------|----------|-------------------|-------------|-------------|
| GET | `/api/interventions/{id}/photos` | `InterventionsController::show()` | Get photos for specific intervention | `testGetPhotosByIntervention()` |
| POST | `/api/interventions/{id}/photos` | `PhotoController::upload()` | Upload photo to specific intervention | `testUploadPhotoToIntervention()` |

## Controller Naming Conventions

### Controller Classes
- Use plural form for resource names: `InterventionsController`, `PhotosController`
- Place in `App\Controller\API` namespace
- Extend `AbstractController` from Symfony

### Controller Methods
- `index()` - List resources (GET collection)
- `show()` - Get single resource (GET item)
- `create()` - Create new resource (POST)
- `update()` - Update existing resource (PUT/PATCH)
- `delete()` - Delete resource (DELETE)
- Custom actions use descriptive names: `listByIntervention()`, `upload()`

## Test Naming Conventions

### Test Classes
- Name: `{ControllerName}Test`
- Location: `tests/Controller/API/`
- Extend: `WebTestCase` (for functional tests)

### Test Methods
- Prefix with `test`
- Use descriptive action names
- Format: `test{HttpMethod}{Resource}{Action}()`

### Test Structure Example
```php
class InterventionsControllerTest extends WebTestCase
{
    private KernelBrowser $client;
    
    protected function setUp(): void
    {
        $this->client = static::createClient();
    }
    
    public function testGetInterventionsList(): void
    {
        $this->client->request('GET', '/api/interventions');
        $this->assertResponseIsSuccessful();
        $this->assertResponseHeaderSame('content-type', 'application/json');
    }
}
```

## Response Format Conventions

All API responses follow a consistent HATEOAS-inspired format with standardized structure for data, metadata, and errors.

### Success Responses

#### Single Resource Response
```json
{
    "data": {
        "id": 1,
        "serviceReference": "REF123",
        "internalOrder": "CMD456",
        "createdAt": "2025-01-26T10:00:00+00:00",
        "description": "Installation fibre FTTH",
        "interventionDate": "2025-01-25T14:30:00+00:00"
    },
    "meta": {
        "success": true,
        "timestamp": "2025-01-26T10:30:00+00:00"
    },
    "error": null
}
```

#### Collection Response with Pagination
```json
{
    "data": [
        {
            "id": 1,
            "serviceReference": "REF123",
            "internalOrder": "CMD456",
            "createdAt": "2025-01-26T10:00:00+00:00"
        }
    ],
    "meta": {
        "success": true,
        "timestamp": "2025-01-26T10:30:00+00:00",
        "count": 10,
        "total": 156,
        "page": 1,
        "limit": 20,
        "pages": 8,
        "filters": {
            "service_reference": "REF123"
        }
    },
    "error": null
}
```

#### Photo Upload Response
```json
{
    "data": {
        "id": 15,
        "filePath": "http://localhost:8000/uploads/photos/photo-123.jpg",
        "format": "image/jpeg",
        "size": 2048576,
        "createdAt": "2025-01-26T10:30:00+00:00",
        "intervention": {
            "id": 1,
            "serviceReference": "REF123"
        }
    },
    "meta": {
        "success": true,
        "timestamp": "2025-01-26T10:30:00+00:00"
    },
    "error": null
}
```

### Error Responses

#### Validation Error Response
```json
{
    "data": null,
    "meta": {
        "success": false,
        "timestamp": "2025-01-26T10:30:00+00:00"
    },
    "error": {
        "code": "VALIDATION_ERROR",
        "message": "Intervention validation failed",
        "details": [
            {
                "field": "serviceReference",
                "message": "This value should not be blank."
            }
        ]
    }
}
```

#### Authentication Error Response
```json
{
    "data": null,
    "meta": {
        "success": false,
        "timestamp": "2025-01-26T10:30:00+00:00"
    },
    "error": {
        "code": "AUTHENTICATION_FAILURE",
        "message": "Authentication required. Provide a valid Authorization header with Bearer token",
        "details": {
            "hint": "Contact support to obtain an API access token",
            "path": "/api/interventions"
        }
    }
}
```

#### Not Found Error Response
```json
{
    "data": null,
    "meta": {
        "success": false,
        "timestamp": "2025-01-26T10:30:00+00:00"
    },
    "error": {
        "code": "NOT_FOUND",
        "message": "Intervention not found",
        "details": {
            "id": 999,
            "hint": "Check that the intervention ID exists"
        }
    }
}
```

## HTTP Status Codes

| Status Code | Usage |
|-------------|-------|
| 200 OK | Successful GET, PUT |
| 201 Created | Successful POST |
| 204 No Content | Successful DELETE |
| 400 Bad Request | Invalid request data |
| 404 Not Found | Resource not found |
| 413 Payload Too Large | File too large |
| 415 Unsupported Media Type | Invalid file format |
| 422 Unprocessable Entity | Validation errors |
| 500 Internal Server Error | Server errors |

## Query Parameters Conventions

### Parameter Naming
- Use snake_case for parameter names: `service_reference`, `internal_order`
- Pagination: `?page=1&limit=20`
- Filtering: `?service_reference=REF123`
- Multiple filters: `?service_reference=REF123&internal_order=CMD456`

### Supported Query Parameters

#### Pagination Parameters
- `page` (integer, default: 1) - Page number
- `limit` (integer, default: 20, max: 100) - Items per page

#### Filter Parameters for Interventions
- `service_reference` (string) - Filter by service reference
- `internal_order` (string) - Filter by internal order

#### Filter Parameters for Photos
- `service_reference` (string) - Filter by intervention's service reference
- `internal_order` (string) - Filter by intervention's internal order
- `format` (string) - Filter by photo format (e.g., "image/jpeg", "image/png")

### Example Query Combinations
```http
# Paginated interventions
GET /api/interventions?page=2&limit=10

# Filter interventions by service reference
GET /api/interventions?service_reference=REF123

# Filter photos by format with pagination
GET /api/photos?format=image/jpeg&page=1&limit=5

# Multiple filters
GET /api/photos?service_reference=REF123&format=image/png&limit=50
```

---

## API Usage Guide - Main Operations Lifecycle

This section demonstrates the typical workflow for managing FTTH interventions and their associated photos.

### Step 1: Authentication Setup
```bash
# Generate an API token for testing
php bin/console app:user:generate-token api@example.com

# Export token for convenience (replace with actual token)
export API_TOKEN="your_generated_token_here"
```

### Step 2: Create an Intervention
```bash
# Create a new FTTH intervention
curl -X POST http://localhost:8000/api/interventions \
  -H "Authorization: Bearer $API_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "serviceReference": "FTTH-2025-001",
    "internalOrder": "ORDER-12345",
    "description": "Installation fibre optique - Maison individuelle",
    "interventionDate": "2025-01-27"
  }'

# Response: Returns intervention with ID (e.g., id: 1)
```

### Step 3: Upload Photos to Intervention
```bash
# Upload a photo to the intervention
# Note: Create test images first - see tests/fixtures/images/README.md
curl -X POST http://localhost:8000/api/interventions/1/photos \
  -H "Authorization: Bearer $API_TOKEN" \
  -F "photo=@tests/fixtures/images/sample-photo.jpg"

# Upload multiple photos for documentation
curl -X POST http://localhost:8000/api/interventions/1/photos \
  -H "Authorization: Bearer $API_TOKEN" \
  -F "photo=@tests/fixtures/images/sample-photo.jpg"

curl -X POST http://localhost:8000/api/interventions/1/photos \
  -H "Authorization: Bearer $API_TOKEN" \
  -F "photo=@tests/fixtures/images/sample-photo.png"
```

### Step 4: Retrieve and Browse Data
```bash
# Get intervention details with photos count
curl -H "Authorization: Bearer $API_TOKEN" \
     http://localhost:8000/api/interventions/1

# List all photos for the intervention
curl -H "Authorization: Bearer $API_TOKEN" \
     "http://localhost:8000/api/photos?service_reference=FTTH-2025-001"

# Browse all interventions with pagination
curl -H "Authorization: Bearer $API_TOKEN" \
     "http://localhost:8000/api/interventions?page=1&limit=10"
```

### Step 5: Filter and Search Operations
```bash
# Find interventions by service reference
curl -H "Authorization: Bearer $API_TOKEN" \
     "http://localhost:8000/api/interventions?service_reference=FTTH-2025-001"

# Find photos by internal order
curl -H "Authorization: Bearer $API_TOKEN" \
     "http://localhost:8000/api/photos?internal_order=ORDER-12345"

# Filter photos by format
curl -H "Authorization: Bearer $API_TOKEN" \
     "http://localhost:8000/api/photos?format=image/jpeg"
```

### Step 6: Update Operations
```bash
# Update intervention details
curl -X PUT http://localhost:8000/api/interventions/1 \
  -H "Authorization: Bearer $API_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "description": "Installation fibre optique - Maison individuelle (Terminé)",
    "interventionDate": "2025-01-27"
  }'
```

### Step 7: Cleanup Operations (Optional)
```bash
# Delete a specific photo
curl -X DELETE http://localhost:8000/api/photos/3 \
  -H "Authorization: Bearer $API_TOKEN"

# Delete an intervention (removes all associated photos)
curl -X DELETE http://localhost:8000/api/interventions/1 \
  -H "Authorization: Bearer $API_TOKEN"
```

### Quick Reference Commands
```bash
# Health check - List all interventions
curl -H "Authorization: Bearer $API_TOKEN" http://localhost:8000/api/interventions

# Count photos in system
curl -H "Authorization: Bearer $API_TOKEN" http://localhost:8000/api/photos | jq '.meta.total'

# Get specific photo with intervention details
curl -H "Authorization: Bearer $API_TOKEN" http://localhost:8000/api/photos/1
```

### Response Format Examples

All responses follow the same consistent format:

```json
{
  "data": {
    "id": 1,
    "serviceReference": "FTTH-2025-001",
    "internalOrder": "ORDER-12345",
    "description": "Installation fibre optique - Maison individuelle",
    "createdAt": "2025-01-27T10:30:00+00:00"
  },
  "meta": {
    "success": true,
    "timestamp": "2025-01-27T10:30:15+00:00"
  },
  "error": null
}
```

---

## Testing Reference

For comprehensive testing strategies, practices, and implementation examples, see:
**[Testing Strategy Documentation](testing-strategy.md)**
