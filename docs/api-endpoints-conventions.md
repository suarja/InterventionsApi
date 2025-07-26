# API Endpoints Naming Conventions

## Overview

This document outlines the naming conventions for API endpoints and their associated tests in the InterventionsApi project.

## REST API Endpoints

### Interventions Resource

| Method | Endpoint | Controller Method | Description | Test Method |
|--------|----------|-------------------|-------------|-------------|
| GET | `/api/interventions` | `InterventionsController::index()` | List all interventions | `testGetInterventionsList()` |
| GET | `/api/interventions/{id}` | `InterventionsController::show()` | Get single intervention | `testGetSingleIntervention()` |
| GET | `/api/interventions?reference_prestation={ref}` | `InterventionsController::index()` | Filter by reference | `testGetInterventionsByReference()` |
| GET | `/api/interventions?commande_interne={cmd}` | `InterventionsController::index()` | Filter by command | `testGetInterventionsByCommand()` |
| POST | `/api/interventions` | `InterventionsController::create()` | Create intervention | `testCreateIntervention()` |
| PUT | `/api/interventions/{id}` | `InterventionsController::update()` | Update intervention | `testUpdateIntervention()` |
| DELETE | `/api/interventions/{id}` | `InterventionsController::delete()` | Delete intervention | `testDeleteIntervention()` |

### Photos Resource

| Method | Endpoint | Controller Method | Description | Test Method |
|--------|----------|-------------------|-------------|-------------|
| GET | `/api/photos` | `PhotosController::index()` | List all photos | `testGetPhotosList()` |
| GET | `/api/photos/{id}` | `PhotosController::show()` | Get single photo | `testGetSinglePhoto()` |
| GET | `/api/interventions/{id}/photos` | `PhotosController::listByIntervention()` | Get photos by intervention | `testGetPhotosByIntervention()` |
| POST | `/api/interventions/{id}/photos` | `PhotosController::upload()` | Upload photo to intervention | `testUploadPhoto()` |
| DELETE | `/api/photos/{id}` | `PhotosController::delete()` | Delete photo | `testDeletePhoto()` |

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

### Success Responses
// Single
```json
{
    "id": 1,
    "reference_prestation": "REF123",
    "commande_interne": "CMD456",
    "date": "2025-01-26T10:00:00+00:00",
    "description": "Installation fibre"
}
```
// Collection
```json

{
    "data": [],
    "meta": {
        "total": 100,
        "page": 1,
        "per_page": 20
    }
}
```

### Error Responses
```json
{
    "error": {
        "code": "RESOURCE_NOT_FOUND",
        "message": "Intervention not found",
        "status": 404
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

- Use snake_case for parameter names: `reference_prestation`, `commande_interne`
- Pagination: `?page=1&per_page=20`
- Sorting: `?sort=date&order=desc`
- Filtering: `?reference_prestation=REF123`
- Multiple filters: `?reference_prestation=REF123&date_from=2025-01-01`

## Testing Best Practices

1. **Test Database**: Use separate test database with fixtures
2. **Data Fixtures**: Create realistic test data
3. **Test Coverage**: 
   - Happy path scenarios
   - Error cases (404, 400, validation)
   - Edge cases (empty results, pagination boundaries)
4. **Assertions**:
   - Response status code
   - Response content type
   - Response structure
   - Business logic validation

## Example Test Implementation

```php
public function testGetInterventionsByReference(): void
{
    // Arrange
    $reference = 'REF123';
    
    // Act
    $this->client->request('GET', '/api/interventions', [
        'query' => ['reference_prestation' => $reference]
    ]);
    
    // Assert
    $this->assertResponseIsSuccessful();
    $response = json_decode($this->client->getResponse()->getContent(), true);
    
    foreach ($response['data'] as $intervention) {
        $this->assertEquals($reference, $intervention['reference_prestation']);
    }
}
```
