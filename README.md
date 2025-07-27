# API REST - Gestion des Photos d'Interventions FTTH

## Contexte du Test Technique

L'objectif de cet exercice est de développer une API REST en Symfony pour la gestion des photos associées aux interventions sur un réseau FTTH. Cette API doit respecter les principes DDD (Domain Driven Design) et les standards de qualité d'une équipe certifiée HDS/ISO.

### Énoncé Original
- **Objectif** : API REST pour gérer des photos d'interventions FTTH
- **Format** : Données JSON, gestion des erreurs, sécurité
- **Critères** : Recherche par référence prestation, commande interne, intervention
- **Bonus** : Interface admin, tests, fonctionnalités supplémentaires

## Plan de Développement

### Phase 1 : ✅ Priorité
1. **Modélisation du domaine**
   - Entité `Intervention` (aggregate root)
   - Entité `Photo` (entity liée)

2. **Infrastructure de base**
   - Configuration Doctrine ORM
   - Migrations de base de données
   - Configuration API (serialization, validation)

3. **Endpoints API essentiels**
   - `GET /api/photos` - Liste des photos
   - `GET /api/photos/{id}` - Détail d'une photo
   - `GET /api/interventions/{id}/photos` - Photos d'une intervention
   - `POST /api/interventions/{id}/photos` - Ajout de photo
   - `DELETE /api/photos/{id}` - Suppression de photo

4. **Gestion des erreurs**
   - 404 : Ressource non trouvée
   - 400 : Requête invalide
   - 413 : Fichier trop volumineux
   - 415 : Format non supporté

5. **Sécurité minimale**
   - Entité `User` 
   - API Key authentication
   - Validation des entrées
   - Contraintes sur les formats/tailles

### Phase 2 : Amélioration 
1. **Recherche avancée**
   - Filtrage par référence prestation
   - Filtrage par commande interne
   - Recherche multi-critères
   - Pagination

2. **Tests**
   - Tests unitaires des entités
   - Tests d'intégration des repositories
   - Tests fonctionnels des endpoints API

3. **Documentation**
   - OpenAPI/Swagger
   - Collection Postman

### Phase 3 : Optimisation 🚀 Bonus
1. **Interface d'administration**
   - CRUD basique pour les interventions
   - Gestion des photos avec preview
   - Dashboard simple

2. **Fonctionnalités avancées**
   - Extraction métadonnées EXIF
   - Génération de thumbnails
   - Pagination optimisée
   - Cache des requêtes

## Architecture Technique

### Modèle de Domaine

```
[Intervention] 1 -------- * [Photo]
    |                          |
    +- id                      +- id
    +- reference_prestation    +- file_path
    +- commande_interne        +- format
    +- date                    +- size
    +- description             +- metadata
                               +- created_at
                               +- intervention_id
```

### Structure des Répertoires

```
src/
  Controller/
    Api/
      PhotoController.php
      InterventionController.php
  Entity/
    Intervention.php
    Photo.php
  Repository/
    InterventionRepository.php
    PhotoRepository.php
  Service/
    PhotoUploadService.php
    PhotoValidationService.php
  ValueObject/
    PhotoFormat.php
    PhotoMetadata.php
```

### Stack Technique
- **Framework** : Symfony 7.3
- **PHP** : >= 8.2
- **ORM** : Doctrine
- **Validation** : Symfony Validator
- **Serialization** : Symfony Serializer
- **Sécurité** : Symfony Security

## Installation et Lancement

```bash
# Installation des dépendances
composer install

# Configuration de la base de données
cp .env .env.local
# Éditer DATABASE_URL dans .env.local

# Création de la base de données
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate

# Lancement du serveur
symfony server:start
```

## Utilisation de l'API

### Exemples de requêtes

```bash
# Lister toutes les photos
GET /api/photos

# Récupérer les photos d'une intervention
GET /api/interventions/1/photos

# Ajouter une photo
POST /api/interventions/1/photos
Content-Type: multipart/form-data
file: [fichier image]

# Supprimer une photo
DELETE /api/photos/1
```

## Choix Techniques et Justifications

1. **Architecture DDD** : Séparation claire entre domaine métier et infrastructure
2. **API REST** : Standards HTTP respectés, codes de statut appropriés
3. **Validation stricte** : Formats autorisés (jpg/png), taille maximale
4. **Sécurité** : Authentication par API Key, validation des entrées
5. **Extensibilité** : Structure permettant l'ajout facile de nouvelles fonctionnalités

## Statut du Projet

- [x] Analyse et modélisation DDD
- [ ] Implémentation des entités
- [ ] Configuration Doctrine
- [ ] Endpoints API de base
- [ ] Gestion des erreurs
- [ ] Sécurité API Key
- [ ] Tests unitaires (bonus)
- [ ] Interface admin (bonus)


## Step by Step Guide 

[Doctrine setup](https://symfony.com/doc/current/doctrine.html)
- `composer require symfony/orm-pack` -> ORM 
- `composer require --dev symfony/maker-bundle` -> helper for data types
  - mysql avec un db setup en local et un [adminer](https://www.adminer.org/en/) pour la gestion 
    - télécharger la version voulue et ajouter à /public -> visiter ensuite 127.0.0.1:8000/adminer.php (nom donné au fichier)
  - DATABASE_URL="mysql://root:PASSWORD@127.0.0.1:3306/main?serverVersion=9.3.0&charset=utf8mb4"
  -  `php bin/console doctrine:database:create` -> create db

[Style Guide](https://symfony.com/doc/current/contributing/code/standards.html)
- `composer require --dev friendsofphp/php-cs-fixer` -> formatting

[Testing](https://symfony.com/doc/current/testing.html)
- `composer require --dev symfony/test-pack` -> testing
- `php bin/phpunit` 

[Data Fixtures](https://symfony.com/bundles/DoctrineFixturesBundle/current/index.html)
- composer require --dev orm-fixtures` -> bundle for mocking data
- `.env.test` + DATABASE_URL="mysql://root:root@127.0.0.1:3306/intervention_api_test?serverVersion=9.3.0&charset=utf8mb4"
- `php bin/console doctrine:database:create --env=test`
- `php bin/console doctrine:migrations:migrate --env=test`
- `php bin/console doctrine:fixtures:load --env=test`

**Serialization**
- `composer require serializer` -> handling json

[Upload Image](https://symfony.com/doc/current/controller/upload_file.html)
- `composer require vich/uploader-bundle` -> recommended lib to handle file upload

**Validator**
- ` composer require symfony/validator`

**Security**
- [Security bundle](https://symfony.com/doc/current/security.html)
- [Access Token Authentication](https://symfony.com/doc/current/security/access_token.html)
- `php bin/console make:user` -> create basic user then add apiToken field
- ``
- ``
- ``
