# FTTH Intervention Photos API

> **A production-ready REST API for managing FTTH intervention photos**
>
> _This API was developed as part of a technical assessment for an HDS/ISO certified team, but designed and implemented with real-world production standards and practices._

[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat&logo=php)](https://php.net)
[![Symfony](https://img.shields.io/badge/Symfony-7.3-000000?style=flat&logo=symfony)](https://symfony.com)
[![License](https://img.shields.io/badge/license-MIT-green.svg)](LICENSE)

**🇫🇷 [Version française disponible](README.fr.md) | French version available**

## 🎯 Overview

This API provides comprehensive management of photos associated with FTTH (Fiber to the Home) network interventions. Built with Domain-Driven Design principles and enterprise-grade security practices, it offers a complete REST interface for photo upload, retrieval, filtering, and management.

### Key Features

- **Complete CRUD operations** for interventions and photos
- **Advanced filtering and pagination** capabilities
- **Professional file upload** with validation and size limits
- **Bearer token authentication** with JSON error responses
- **HATEOAS-compliant** API responses
- **Production-ready error handling** and security

---

## 🚀 Quick Start

> **📖 For evaluators**: See [**Quick Test Guide**](docs/quick-test-guide.md) for a streamlined 5-minute setup process

### Prerequisites

- PHP 8.2+
- Composer
- MySQL 5.7+ / MariaDB 10.3+
- Symfony CLI (optional, recommended)

### Installation

```bash
# Clone the repository
git clone https://github.com/suarja/InterventionsApi.git
cd InterventionsApi

# Configure environment (run before installing dependencies to avoid script failures)
cp .env.example .env

# Install dependencies
composer install

# Edit DATABASE_URL in .env
# For tests
cp .env.test.example .env.test
# Edit DATABASE_URL in .env.test

# Set up database

# Construire l’image à partir du Dockerfile avec Docker Compose
docker compose build

# Lancer le service "database" en arrière‑plan
docker compose up -d database

# Construire l’image à partir du Dockerfile (donnez un nom à l’image)
docker build -t interventions-api-mysql .

# Lancer un conteneur à partir de l’image construite
docker run -d -p 3306:3306 --name mysql-interventions interventions-api-mysql

php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate

# Load sample data (includes test users and photos)
php bin/console doctrine:fixtures:load

# Start the server
symfony server:start
# or: php -S localhost:8000 -t public
```

### First API Call

```bash
# Generate an API token (command available after fixtures)
php bin/console app:user:generate-token api@example.com

# Test the API
# Piping to `jq` for better terminal display
curl -H "Authorization: Bearer YOUR_TOKEN" \
     http://localhost:8000/api/interventions | jq .
```

---

## 📡 API Endpoints

### Interventions

```http
GET    /api/interventions              # List interventions with filtering
GET    /api/interventions/{id}         # Get single intervention
POST   /api/interventions              # Create intervention
PUT    /api/interventions/{id}         # Update intervention
DELETE /api/interventions/{id}         # Delete intervention
```

### Photos

```http
GET    /api/photos                     # List all photos with filtering
GET    /api/photos/{id}                # Get single photo
DELETE /api/photos/{id}                # Delete photo
POST   /api/interventions/{id}/photos  # Upload photo to intervention
```

### Filtering & Pagination

All list endpoints support:

- `?page=1&limit=20` - Pagination
- `?service_reference=FTTH-2025-001` - Filter by service reference
- `?internal_order=ORDER-001` - Filter by internal order
- `?format=image/jpeg` - Filter photos by format

### Response Format

All responses follow a consistent HATEOAS-inspired format:

```json
{
    "data": [
        /* Your data here */
    ],
    "meta": {
        "success": true,
        "timestamp": "2024-01-15T10:30:00+00:00",
        "count": 10,
        "total": 156,
        "page": 1,
        "limit": 20,
        "pages": 8
    },
    "error": null
}
```

---

## 🏗️ Architecture & Domain Model

### Domain-Driven Design Approach

This API follows DDD principles with a clear separation between domain logic and infrastructure concerns.

```
┌─────────────────┐         ┌──────────────────┐
│   Intervention  │ 1 ----* │      Photo       │
│                 │         │                  │
│ + id            │         │ + id             │
│ + serviceRef    │         │ + filePath       │
│ + internalOrder │         │ + format         │
│ + createdAt     │         │ + size           │
│ + description   │         │ + metadata       │
│ + date          │         │ + createdAt      │
└─────────────────┘         │ + intervention   │
                            └──────────────────┘
```

### Entity Relationships

- **Intervention** (Aggregate Root): Represents an FTTH network intervention
- **Photo** (Entity): Images associated with interventions
- **User** (Entity): API authentication and authorization

**Relationship**: One Intervention can have many Photos (1:N with orphan removal)

---

## 🔧 Technical Decisions & Rationale

### 1. Symfony Vanilla vs API Platform

**Decision**: Pure Symfony approach over API Platform

**Rationale**:

- **Flexibility**: Complete control over response format and business logic
- **Learning**: Allow for more learning growth
- **Custom requirements**: HATEOAS-inspired responses with specific metadata
- **Performance**: No overhead from unused API Platform features

### 2. File Upload Strategy: VichUploaderBundle

**Decision**: VichUploaderBundle for file handling

**Rationale**:

- **Symfony recommended**: Official documentation recommendation
- **Server control**: Files hosted on our infrastructure
- **Flexibility**: Easy to extend with cloud storage later
- **Integration**: Seamless Doctrine integration

**Trade-offs**: Requires server storage management vs cloud storage solutions

### 3. Request Mapping: Manual vs RequestMapPayload

**Decision**: Manual parameter mapping in controllers

**Rationale**:

- **Security**: Explicit control over what users can modify
- **Validation**: Clear validation at the controller level
- **Transparency**: Obvious data flow and business rules
- **Flexibility**: Easy to add custom logic per field

### 4. Response Format: ApiResponseTrait vs Pure Serializer

**Decision**: Custom ApiResponseTrait with HATEOAS principles

**Rationale**:

- **Consistency**: Standardized response format across all endpoints
- **Metadata**: Rich response metadata (pagination, timestamps, success status)
- **Error handling**: Unified error response structure
- **Client experience**: Predictable response format for frontend teams

### 5. Security: Bearer Tokens vs Simple API Keys

**Decision**: Symfony Access Token with Bearer authentication

**Rationale**:

- **Standards compliance**: RFC 6750 Bearer Token standard
- **Scalability**: Easy to extend with JWT or OAuth2
- **Security**: Proper authentication flow with failure handling
- **Professional grade**: Production-ready security implementation

---

## 🔒 Security Implementation

### Authentication Flow

1. **User Management**: Database-stored users with API tokens
2. **Token Authentication**: Bearer token validation via `ApiTokenHandler`
3. **Access Control**: Role-based permissions (ROLE_USER required)
4. **Failure Handling**: JSON error responses via `AuthenticationFailureHandler`

### Security Features

- ✅ **Bearer Token Authentication** (RFC 6750 compliant)
- ✅ **Role-based Access Control**
- ✅ **Input Validation** (entity constraints + file validation)
- ✅ **Error Security** (no sensitive data exposure)
- ✅ **File Upload Security** (MIME type and size validation)

### Token Management

```bash
# Generate token for existing user
php bin/console app:user:generate-token user@example.com

# Create user with fixtures
php bin/console doctrine:fixtures:load
```

---

## 📁 Project Structure

```
src/
├── Controller/API/          # REST API controllers
│   ├── InterventionsController.php
│   └── PhotoController.php
├── Entity/                  # Domain entities
│   ├── Intervention.php
│   ├── Photo.php
│   └── User.php
├── Repository/              # Data access layer
│   ├── InterventionRepository.php
│   ├── PhotoRepository.php
│   └── UserRepository.php
├── Security/                # Authentication & authorization
│   ├── ApiTokenHandler.php
│   └── Authentication/
│       └── AuthenticationFailureHandler.php
├── EventListener/           # Exception handling
│   └── ApiExceptionListener.php
├── Trait/                   # Reusable components
│   └── ApiResponseTrait.php
└── DataFixtures/            # Sample data
    └── UserFixtures.php

config/
├── packages/                # Bundle configurations
│   ├── doctrine.yaml
│   ├── security.yaml
│   └── vich_uploader.yaml
└── services.yaml           # Service definitions

docs/                       # Documentation
├
└── quick-step-guide.md
```

---

## 🧪 Testing

### Running Tests

```bash
# Configure environment
cp .env.test.example .env.test

# Edit DATABASE_URL in .env.test

# Set up test database (uses predictable fixtures)
php bin/console doctrine:database:create --env=test
php bin/console doctrine:migrations:migrate --env=test
php bin/console doctrine:fixtures:load --env=test

# Run test suite
php bin/phpunit

# Run specific test
php bin/phpunit tests/Controller/PhotoControllerTest.php
```

### Test Coverage

- **Unit Tests**: Entity validation and business logic
- **Functional Tests**: API endpoint responses and authentication
- **Security Tests**: Authentication flows and access control

### Test Data

- **Fixtures**: Predictable data with 5 interventions (`FTTH-2025-001` to `FTTH-2025-005`) and 5 photos
- **Test Files**: Located in `tests/fixtures/files/` (valid images and invalid files for error testing)

---

## 🔧 Development

### Code Quality

```bash
# Format code
vendor/bin/php-cs-fixer fix

# Static analysis (optional - install phpstan first)
# composer require --dev phpstan/phpstan
# vendor/bin/phpstan analyse

# Validate configuration
php bin/console lint:container
php bin/console lint:yaml
```

### API Usage Examples

For a complete step-by-step guide demonstrating the main FTTH intervention lifecycle with detailed curl examples, see:

**📖 [API Testing Guide](docs/quick-test-guide.md)**

Quick example:

```bash
# Generate API token
php bin/console app:user:generate-token api@example.com

# Test API access
curl -H "Authorization: Bearer YOUR_TOKEN" \
     http://localhost:8000/api/interventions
```

### Development Data

- **Fixtures**: Run `php bin/console doctrine:fixtures:load` for realistic test data
- **Sample Images**: Available in `public/data/images/` for testing uploads
- **Test Token**: Generated automatically with fixtures (see console output)

---

## 🚀 Production Deployment

### Environment Variables

```env
# Database
DATABASE_URL="mysql://user:pass@host:port/dbname"

# Application
APP_ENV=prod
APP_SECRET=your-secret-key

# Upload directory
VICH_UPLOADER_PHOTOS_DIRECTORY=/var/www/uploads/photos
```

---

## 📚 Additional Resources

### Quick Start & Evaluation

- **[`docs/quick-test-guide.md`](docs/quick-test-guide.md) - 🚀 Quick 5-minute setup and test guide for evaluators**

### External References

- [Symfony Documentation](https://symfony.com/doc/current/index.html)
- [REST API Best Practices](https://restfulapi.net/)

---

## 🏆 Technical Assessment Context

_This API was developed as part of a technical assessment for an HDS/ISO certified development team. The implementation demonstrates:_

- **Professional Symfony development** with modern PHP practices
- **Production-ready architecture** suitable for healthcare/ISO environments
- **Security-first approach** with proper authentication and validation
- **Clean code principles** with comprehensive error handling
- **Scalable design** ready for real-world deployment

_While built for assessment purposes, this API follows production standards and could serve as a foundation for a real FTTH management system._

---

## 📝 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

---

**Built with ❤️ using Symfony 7.3 and modern PHP practices**
