# Test Files for Automated Testing

## Available Test Files

### Valid Images (for successful upload tests)
- `valid-image.jpg` - JPEG image for testing photo uploads
- `valid-image.jpeg` - JPEG image with .jpeg extension
- `test-upload.jpg` - Copy of box.jpg used in manual testing

### Invalid Files (for error handling tests)
- `invalid-file.txt` - Text file to test file type validation
- `README.md` - This documentation file (also invalid for uploads)

## Usage in Tests

### For PHPUnit Tests
```php
// Valid image upload test
$uploadedFile = new UploadedFile(
    __DIR__ . '/../../fixtures/files/valid-image.jpg',
    'test-photo.jpg',
    'image/jpeg',
    null,
    true
);

// Invalid file type test
$invalidFile = new UploadedFile(
    __DIR__ . '/../../fixtures/files/invalid-file.txt',
    'invalid.txt',
    'text/plain',
    null,
    true
);
```

### For Manual Testing
```bash
# Upload valid image
curl -X POST http://localhost:8000/api/interventions/1/photos \
  -H "Authorization: Bearer $TOKEN" \
  -F "photo=@tests/fixtures/files/valid-image.jpg"

# Test invalid file type
curl -X POST http://localhost:8000/api/interventions/1/photos \
  -H "Authorization: Bearer $TOKEN" \
  -F "photo=@tests/fixtures/files/invalid-file.txt"
```

## File Properties

| File | Type | Size | Purpose |
|------|------|------|---------|
| valid-image.jpg | image/jpeg | ~2MB | Happy path upload tests |
| valid-image.jpeg | image/jpeg | ~1.5MB | Extension variation tests |
| test-upload.jpg | image/jpeg | ~2MB | Manual testing reference |
| invalid-file.txt | text/plain | <1KB | Error handling tests |

These files are designed to test both successful uploads (happy path) and error conditions (unhappy path) in automated tests.