# API Photos d'Interventions FTTH

> **Une API REST prête pour la production pour gérer les photos d'interventions FTTH**
> 
> *Cette API a été développée dans le cadre d'un test technique pour une équipe certifiée HDS/ISO, mais conçue et implémentée avec des standards et pratiques de production réels.*

[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat&logo=php)](https://php.net)
[![Symfony](https://img.shields.io/badge/Symfony-7.3-000000?style=flat&logo=symfony)](https://symfony.com)
[![Licence](https://img.shields.io/badge/licence-MIT-green.svg)](LICENSE)

## 🎯 Vue d'ensemble

Cette API fournit une gestion complète des photos associées aux interventions FTTH (Fiber to the Home). Construite avec les principes du Domain-Driven Design et des pratiques de sécurité de niveau entreprise, elle offre une interface REST complète pour l'upload, la récupération, le filtrage et la gestion des photos.

### Fonctionnalités clés

- **Opérations CRUD complètes** pour les interventions et photos
- **Capacités de filtrage et pagination avancées**
- **Upload de fichiers professionnel** avec validation et limites de taille
- **Authentification par Bearer token** avec réponses d'erreur JSON
- **Réponses API conformes HATEOAS**
- **Gestion d'erreurs et sécurité prêtes pour la production**

---

## 🚀 Démarrage rapide

> **📖 Pour les évaluateurs** : Voir [**Guide de Test Rapide**](docs/quick-test-guide.md) pour une procédure de configuration simplifiée de 5 minutes

### Prérequis

- PHP 8.2+
- Composer
- MySQL 5.7+ / MariaDB 10.3+
- Symfony CLI (optionnel, recommandé)

### Installation

```bash
# Cloner le dépôt
git clone <repository-url>
cd InterventionsApi

# Installer les dépendances
composer install

# Configurer l'environnement
cp .env .env.local
# Éditer DATABASE_URL dans .env.local

# Configurer la base de données
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate

# Charger des données d'exemple (inclut utilisateurs test et photos)
php bin/console doctrine:fixtures:load

# Démarrer le serveur
symfony server:start
# ou: php -S localhost:8000 -t public
```

> **💡 Configuration détaillée** : Pour la configuration complète de développement avec tous les outils et configurations, voir [**Guide de Développement Étape par Étape**](docs/step-by-step-development-guide.md)

### Premier appel API

```bash
# Générer un token API (commande disponible après fixtures)
php bin/console app:user:generate-token api@example.com

# Tester l'API
curl -H "Authorization: Bearer YOUR_TOKEN" \
     http://localhost:8000/api/interventions
```

> **🔐 Détails de sécurité** : Pour la configuration complète de l'authentification et la gestion des tokens, voir [**Guide d'Implémentation Sécurité**](docs/security-step-by-step.md)

---

## 📡 Points de terminaison API

> **📋 Guide API complet** : Voir [**Guide des Points de Terminaison & Utilisation API**](docs/api-endpoints-conventions.md) pour des exemples détaillés, formats de requête/réponse, et commandes de test

### Interventions
```http
GET    /api/interventions              # Lister les interventions avec filtrage
GET    /api/interventions/{id}         # Obtenir une intervention spécifique
POST   /api/interventions              # Créer une intervention
PUT    /api/interventions/{id}         # Mettre à jour une intervention
DELETE /api/interventions/{id}         # Supprimer une intervention
```

### Photos
```http
GET    /api/photos                     # Lister toutes les photos avec filtrage
GET    /api/photos/{id}                # Obtenir une photo spécifique
DELETE /api/photos/{id}                # Supprimer une photo
POST   /api/interventions/{id}/photos  # Uploader une photo vers une intervention
```

### Filtrage et Pagination

Tous les endpoints de liste supportent :
- `?page=1&limit=20` - Pagination
- `?service_reference=FTTH-2025-001` - Filtrer par référence de service
- `?internal_order=ORDER-001` - Filtrer par commande interne
- `?format=image/jpeg` - Filtrer les photos par format

### Format de réponse

Toutes les réponses suivent un format HATEOAS cohérent :

```json
{
  "data": [ /* Vos données ici */ ],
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

## 🏗️ Architecture et Modèle de Domaine

### Approche Domain-Driven Design

Cette API suit les principes DDD avec une séparation claire entre la logique métier et les préoccupations d'infrastructure.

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

### Relations d'entités

- **Intervention** (Racine d'agrégat) : Représente une intervention réseau FTTH
- **Photo** (Entité) : Images associées aux interventions
- **User** (Entité) : Authentification et autorisation API

**Relation** : Une Intervention peut avoir plusieurs Photos (1:N avec suppression orpheline)

---

## 🔧 Décisions Techniques et Justifications

### 1. Symfony Vanilla vs API Platform

**Décision** : Approche Symfony pure plutôt qu'API Platform

**Justification** :
- **Flexibilité** : Contrôle complet sur le format de réponse et la logique métier
- **Démonstration d'apprentissage** : Montre une connaissance approfondie de Symfony
- **Exigences personnalisées** : Réponses inspirées HATEOAS avec métadonnées spécifiques
- **Performance** : Pas de surcharge des fonctionnalités inutilisées d'API Platform

### 2. Stratégie d'Upload de Fichiers : VichUploaderBundle

**Décision** : VichUploaderBundle pour la gestion des fichiers

**Justification** :
- **Recommandé par Symfony** : Recommandation de la documentation officielle
- **Contrôle serveur** : Fichiers hébergés sur notre infrastructure
- **Flexibilité** : Facile à étendre avec le stockage cloud plus tard
- **Intégration** : Intégration Doctrine transparente

**Compromis** : Nécessite la gestion du stockage serveur vs solutions de stockage cloud

### 3. Mapping des Requêtes : Manuel vs RequestMapPayload

**Décision** : Mapping manuel des paramètres dans les contrôleurs

**Justification** :
- **Sécurité** : Contrôle explicite de ce que les utilisateurs peuvent modifier
- **Validation** : Validation claire au niveau du contrôleur
- **Transparence** : Flux de données et règles métier évidents
- **Flexibilité** : Facile d'ajouter une logique personnalisée par champ

### 4. Format de Réponse : ApiResponseTrait vs Serializer Pur

**Décision** : ApiResponseTrait personnalisé avec principes HATEOAS

**Justification** :
- **Cohérence** : Format de réponse standardisé sur tous les endpoints
- **Métadonnées** : Métadonnées de réponse riches (pagination, timestamps, statut de succès)
- **Gestion d'erreurs** : Structure de réponse d'erreur unifiée
- **Expérience client** : Format de réponse prévisible pour les équipes frontend

### 5. Sécurité : Bearer Tokens vs Clés API Simples

**Décision** : Symfony Access Token avec authentification Bearer

**Justification** :
- **Conformité aux standards** : Standard RFC 6750 Bearer Token
- **Évolutivité** : Facile à étendre avec JWT ou OAuth2
- **Sécurité** : Flux d'authentification approprié avec gestion des échecs
- **Niveau professionnel** : Implémentation de sécurité prête pour la production

---

## 🔒 Implémentation de Sécurité

### Flux d'authentification

1. **Gestion des utilisateurs** : Utilisateurs stockés en base avec tokens API
2. **Authentification par token** : Validation Bearer token via `ApiTokenHandler`
3. **Contrôle d'accès** : Permissions basées sur les rôles (ROLE_USER requis)
4. **Gestion des échecs** : Réponses d'erreur JSON via `AuthenticationFailureHandler`

### Fonctionnalités de sécurité

- ✅ **Authentification Bearer Token** (conforme RFC 6750)
- ✅ **Contrôle d'accès basé sur les rôles**
- ✅ **Validation des entrées** (contraintes d'entité + validation de fichier)
- ✅ **Sécurité des erreurs** (pas d'exposition de données sensibles)
- ✅ **Sécurité upload de fichiers** (validation type MIME et taille)

### Gestion des tokens

```bash
# Générer un token pour un utilisateur existant
php bin/console app:user:generate-token user@example.com

# Créer un utilisateur avec des fixtures
php bin/console doctrine:fixtures:load
```

Pour l'implémentation détaillée de la sécurité, voir : [`docs/security-step-by-step.md`](docs/security-step-by-step.md)

---

## 📁 Structure du Projet

```
src/
├── Controller/API/          # Contrôleurs API REST
│   ├── InterventionsController.php
│   └── PhotoController.php
├── Entity/                  # Entités du domaine
│   ├── Intervention.php
│   ├── Photo.php
│   └── User.php
├── Repository/              # Couche d'accès aux données
│   ├── InterventionRepository.php
│   ├── PhotoRepository.php
│   └── UserRepository.php
├── Security/                # Authentification et autorisation
│   ├── ApiTokenHandler.php
│   └── Authentication/
│       └── AuthenticationFailureHandler.php
├── EventListener/           # Gestion des exceptions
│   └── ApiExceptionListener.php
├── Trait/                   # Composants réutilisables
│   └── ApiResponseTrait.php
└── DataFixtures/            # Données d'exemple
    └── UserFixtures.php

config/
├── packages/                # Configurations de bundles
│   ├── doctrine.yaml
│   ├── security.yaml
│   └── vich_uploader.yaml
└── services.yaml           # Définitions de services

docs/                       # Documentation
├── api-endpoints-conventions.md
├── security-step-by-step.md
└── step-by-step-development-guide.md
```

---

## 🧪 Tests

> **🧪 Stratégie de test** : Voir [**Stratégie de Test & Meilleures Pratiques**](docs/testing-strategy.md) pour l'approche de test complète, patterns et exemples d'implémentation

### Exécution des tests

```bash
# Configurer la base de données de test (utilise des fixtures prévisibles)
php bin/console doctrine:database:create --env=test
php bin/console doctrine:migrations:migrate --env=test
php bin/console doctrine:fixtures:load --env=test

# Exécuter la suite de tests
php bin/phpunit

# Exécuter un test spécifique
php bin/phpunit tests/Controller/PhotoControllerTest.php
```

### Couverture de tests

- **Tests unitaires** : Validation d'entité et logique métier
- **Tests d'intégration** : Requêtes de repository et interactions de base de données
- **Tests fonctionnels** : Réponses d'endpoint API et authentification
- **Tests de sécurité** : Flux d'authentification et contrôle d'accès

### Données de test

- **Fixtures** : Données prévisibles avec 5 interventions (`FTTH-2025-001` à `FTTH-2025-005`) et 5 photos
- **Fichiers de test** : Situés dans `tests/fixtures/files/` (images valides et fichiers invalides pour les tests d'erreur)

---

## 🔧 Développement

> **🔧 Guide de développement complet** : Voir [**Guide de Développement Étape par Étape**](docs/step-by-step-development-guide.md) pour le workflow de développement complet, configuration des outils, et dépannage

### Qualité du code

```bash
# Formater le code
vendor/bin/php-cs-fixer fix

# Analyse statique (optionnel - installer phpstan d'abord)
# composer require --dev phpstan/phpstan
# vendor/bin/phpstan analyse

# Valider la configuration
php bin/console lint:container
php bin/console lint:yaml
```

### Exemples d'utilisation API

Pour un guide étape par étape complet démontrant le cycle de vie principal des interventions FTTH avec des exemples curl détaillés, voir :

**📖 [Guide des Points de Terminaison & Utilisation API](docs/api-endpoints-conventions.md#api-usage-guide---main-operations-lifecycle)**

Exemple rapide :
```bash
# Générer un token API
php bin/console app:user:generate-token api@example.com

# Tester l'accès API
curl -H "Authorization: Bearer YOUR_TOKEN" \
     http://localhost:8000/api/interventions
```

### Données de développement

- **Fixtures** : Exécuter `php bin/console doctrine:fixtures:load` pour des données de test réalistes
- **Images d'exemple** : Disponibles dans `public/data/images/` pour tester les uploads
- **Token de test** : Généré automatiquement avec les fixtures (voir sortie console)

---

## 🚀 Déploiement en Production

### Variables d'environnement

```env
# Base de données
DATABASE_URL="mysql://user:pass@host:port/dbname"

# Application
APP_ENV=prod
APP_SECRET=your-secret-key

# Répertoire d'upload
VICH_UPLOADER_PHOTOS_DIRECTORY=/var/www/uploads/photos
```

### Considérations de performance

- **Base de données** : Indexation appropriée sur `serviceReference` et `internalOrder`
- **Cache** : Pattern repository prêt pour l'intégration Redis/Memcached
- **Stockage de fichiers** : VichUploader supporte AWS S3, Google Cloud, etc.
- **Pagination** : Requêtes LIMIT/OFFSET efficaces avec optimisation du count

---

## 📊 Standards et Conformité API

### Standards HTTP
- ✅ **Conception RESTful** avec méthodes HTTP appropriées
- ✅ **Codes de statut appropriés** (200, 201, 400, 401, 404, 500)
- ✅ **Négociation de contenu** (réponses JSON)
- ✅ **Réponses d'erreur** avec messages utiles

### Standards de sécurité
- ✅ **Directives OWASP** pour la sécurité API
- ✅ **Validation et assainissement des entrées**
- ✅ **Authentification** et autorisation
- ✅ **Pas d'exposition de données sensibles** dans les réponses d'erreur

### Standards de développement
- ✅ **Standards de codage PSR-12**
- ✅ **Déclarations de type** et types stricts
- ✅ **Validation complète** (entité + fichier)
- ✅ **Gestion d'exceptions** avec journalisation appropriée

---

## 📚 Ressources Supplémentaires

### Démarrage Rapide & Évaluation
- **[`docs/quick-test-guide.md`](docs/quick-test-guide.md) - 🚀 Guide de configuration et test rapide de 5 minutes pour les évaluateurs**
- [`docs/commands-audit.md`](docs/commands-audit.md) - Rapport d'audit de toutes les commandes et étapes de configuration

### Développement & Implémentation
- [`docs/step-by-step-development-guide.md`](docs/step-by-step-development-guide.md) - Guide complet de développement et commandes
- [`docs/security-step-by-step.md`](docs/security-step-by-step.md) - Implémentation détaillée de la sécurité

### Documentation API
- [`docs/api-endpoints-conventions.md`](docs/api-endpoints-conventions.md) - Conventions de conception API & guide d'utilisation

### Tests & Qualité
- [`docs/testing-strategy.md`](docs/testing-strategy.md) - Stratégie de test complète & pratiques
- [`docs/test-automation-setup.md`](docs/test-automation-setup.md) - Préparation de l'automatisation des tests et fixtures structurées

### Références Externes
- [Documentation Symfony](https://symfony.com/doc/current/index.html)
- [Meilleures Pratiques API REST](https://restfulapi.net/)

---

## 🏆 Contexte d'Évaluation Technique

*Cette API a été développée dans le cadre d'une évaluation technique pour une équipe de développement certifiée HDS/ISO. L'implémentation démontre :*

- **Développement Symfony professionnel** avec pratiques PHP modernes
- **Architecture prête pour la production** adaptée aux environnements de santé/ISO
- **Approche axée sécurité** avec authentification et validation appropriées
- **Principes de code propre** avec gestion d'erreurs complète
- **Conception évolutive** prête pour le déploiement en conditions réelles

*Bien que construite à des fins d'évaluation, cette API suit les standards de production et pourrait servir de fondation pour un véritable système de gestion FTTH.*

---

## 📝 Licence

Ce projet est sous licence MIT - voir le fichier [LICENSE](LICENSE) pour les détails.

---

**Construit avec ❤️ en utilisant Symfony 7.3 et les pratiques PHP modernes**