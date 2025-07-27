# Manual API Testing Report

## Test Configuration
- **Test Date**: 2025-01-27
- **API Token**: `63e654f5e05909f0317d321c466ddcb170ff612e55b67664d994c1944ec12a5b`
- **Base URL**: `http://localhost:8000`
- **Test Data**: Fixtures loaded with 10 interventions and 4 photos

---
### 1. Install and Configure
```bash
# Install dependencies
composer install

# Configure database (edit .env.local)
cp .env .env.local
# Edit DATABASE_URL in .env.local

# Setup database
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
php bin/console doctrine:fixtures:load
```

### 2. Get Your API Token
After running fixtures, you'll see:
```
API Token: 01bd741d3a3d4d29b063179da7b79ddbf17d06f629e4dde09bd5ef0c4ae8a5d6
```

Or generate a new one:
```bash
php bin/console app:user:generate-token api@example.com
```

### 3. Start the Server
```bash
php -S localhost:8000 -t public
```

---

## 🧪 Quick API Tests

### ✅ Authentication Tests

#### Test 1: Access without token (401 Expected)
```bash
curl -s -w "\nHTTP Status: %{http_code}\n" http://localhost:8000/api/interventions
```

#### Test 2: Access with valid token (200 Expected)
```bash
export TOKEN="51a5b72fc577608ae3d17d5664011cd5c63f307e8e560e48e274bf2090772bae "
curl -s -w "\nHTTP Status: %{http_code}\n" -H "Authorization: Bearer $TOKEN" http://localhost:8000/api/interventions
```

---

### 📋 Interventions Endpoints

#### Test 3: GET /api/interventions - List all interventions
```bash
curl -s -H "Authorization: Bearer $TOKEN" http://localhost:8000/api/interventions | jq .
```

#### Test 4: GET /api/interventions/{id} - Get single intervention
```bash
curl -s -H "Authorization: Bearer $TOKEN" http://localhost:8000/api/interventions/1 | jq .
```

#### Test 5: GET /api/interventions?service_reference=... - Filter by service reference
```bash
curl -s -H "Authorization: Bearer $TOKEN" "http://localhost:8000/api/interventions?service_reference=serviceRefence0" | jq .
```

#### Test 6: GET /api/interventions?internal_order=... - Filter by internal order
```bash
curl -s -H "Authorization: Bearer $TOKEN" "http://localhost:8000/api/interventions?internal_order=internalOrder0" | jq .
```

#### Test 7: GET /api/interventions?page=2&limit=5 - Pagination
```bash
curl -s -H "Authorization: Bearer $TOKEN" "http://localhost:8000/api/interventions?page=2&limit=5" | jq .
```

#### Test 8: POST /api/interventions - Create new intervention
```bash
curl -s -X POST http://localhost:8000/api/interventions \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "serviceReference": "FTTH-TEST-2025",
    "internalOrder": "ORDER-MANUAL-TEST",
    "description": "Test intervention créée manuellement",
    "interventionDate": "2025-01-27"
  }' | jq .
```

#### Test 9: PUT /api/interventions/{id} - Update intervention
```bash
curl -s -X PUT http://localhost:8000/api/interventions/11 \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "description": "Test intervention mise à jour",
    "interventionDate": "2025-01-28"
  }' | jq .
```

#### Test 10: DELETE /api/interventions/{id} - Delete intervention (use high ID)
```bash
curl -s -w "\nHTTP Status: %{http_code}\n" -X DELETE \
  -H "Authorization: Bearer $TOKEN" \
  http://localhost:8000/api/interventions/11
```

---

### 📸 Photos Endpoints

#### Test 11: GET /api/photos - List all photos
```bash
curl -s -H "Authorization: Bearer $TOKEN" http://localhost:8000/api/photos | jq .
```

#### Test 12: GET /api/photos/{id} - Get single photo
```bash
curl -s -H "Authorization: Bearer $TOKEN" http://localhost:8000/api/photos/1 | jq .
```

#### Test 13: GET /api/photos?service_reference=... - Filter photos by service reference
```bash
curl -s -H "Authorization: Bearer $TOKEN" "http://localhost:8000/api/photos?service_reference=serviceRefence0" | jq .
```

#### Test 14: GET /api/photos?internal_order=... - Filter photos by internal order
```bash
curl -s -H "Authorization: Bearer $TOKEN" "http://localhost:8000/api/photos?internal_order=internalOrder0" | jq .
```

#### Test 15: GET /api/photos?format=image/jpeg - Filter photos by format
```bash
curl -s -H "Authorization: Bearer $TOKEN" "http://localhost:8000/api/photos?format=image/jpeg" | jq .
```

#### Test 16: POST /api/interventions/{id}/photos - Upload photo
```bash
# First, copy a test image to current directory
cp public/data/images/box.jpg test-upload.jpg

curl -s -X POST http://localhost:8000/api/interventions/1/photos \
  -H "Authorization: Bearer $TOKEN" \
  -F "photo=@test-upload.jpg" | jq .
```

#### Test 17: DELETE /api/photos/{id} - Delete photo
```bash
# Delete the photo we just uploaded (use the ID from test 16 response)
curl -s -w "\nHTTP Status: %{http_code}\n" -X DELETE \
  -H "Authorization: Bearer $TOKEN" \
  http://localhost:8000/api/photos/5
```

---

### 🚫 Error Handling Tests

#### Test 18: 404 - Non-existent intervention
```bash
curl -s -w "\nHTTP Status: %{http_code}\n" -H "Authorization: Bearer $TOKEN" \
  http://localhost:8000/api/interventions/999 | jq .
```

#### Test 19: 404 - Non-existent photo
```bash
curl -s -w "\nHTTP Status: %{http_code}\n" -H "Authorization: Bearer $TOKEN" \
  http://localhost:8000/api/photos/999 | jq .
```

#### Test 20: 422 - Invalid intervention data
```bash
curl -s -w "\nHTTP Status: %{http_code}\n" -X POST http://localhost:8000/api/interventions \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{}' | jq .
```

#### Test 21: 422 - Invalid file type
```bash
echo "This is not an image" > invalid-file.txt
curl -s -w "\nHTTP Status: %{http_code}\n" -X POST http://localhost:8000/api/interventions/1/photos \
  -H "Authorization: Bearer $TOKEN" \
  -F "photo=@invalid-file.txt" | jq .
```

#### Test 22: 401 - Invalid token
```bash
curl -s -w "\nHTTP Status: %{http_code}\n" -H "Authorization: Bearer invalid_token" \
  http://localhost:8000/api/interventions | jq .
```

---

## 📊 Expected Response Formats

### Successful List Response
```json
{
  "data": [
    {
      "id": 1,
      "serviceReference": "serviceRefence0",
      "internalOrder": "internalOrder0",
      "createdAt": "2025-07-27T00:00:00+00:00",
      "interventionDate": null
    }
  ],
  "meta": {
    "success": true,
    "timestamp": "2025-07-27T12:29:01+00:00",
    "count": 10,
    "total": 10,
    "page": 1,
    "limit": 20,
    "pages": 1
  }
}
```

### Error Response
```json
{
  "data": null,
  "meta": {
    "success": false,
    "timestamp": "2025-07-27T12:29:01+00:00"
  },
  "error": {
    "code": "NOT_FOUND",
    "message": "Intervention not found"
  }
}
```

