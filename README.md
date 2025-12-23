# Site E-Commerce Laravel

Un site e-commerce simple développé avec Laravel et MySQL, incluant une API REST complète.

## Fonctionnalités

### Front-end (Site Web)
- ✅ Affichage des produits avec pagination
- ✅ Affichage des catégories
- ✅ Panier d'achat (session)
- ✅ Création de commandes
- ✅ Gestion du stock
- ✅ Interface responsive avec Bootstrap

### API REST
- ✅ CRUD complet pour les produits (`/api/products`)
- ✅ CRUD complet pour les catégories (`/api/categories`)
- ✅ CRUD complet pour les commandes (`/api/orders`)
- ✅ Ressources API avec relations
- ✅ Validation des données
- ✅ Gestion automatique du stock lors des commandes

## Structure de la base de données

- **users** : Utilisateurs du système
- **categories** : Catégories de produits
- **products** : Produits avec prix, stock, images
- **orders** : Commandes avec statut et informations de livraison
- **order_items** : Articles de chaque commande

## Installation

### Prérequis
- PHP >= 8.2
- Composer
- MySQL
- Node.js et npm (pour les assets)

### Étapes d'installation

1. **Cloner le projet et installer les dépendances**
```bash
composer install
npm install
```

2. **Configurer l'environnement**
```bash
cp .env.example .env
php artisan key:generate
```

3. **Configurer la base de données MySQL dans `.env`**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=votre_base_de_donnees
DB_USERNAME=votre_utilisateur
DB_PASSWORD=votre_mot_de_passe
```

4. **Créer la base de données MySQL**
```sql
CREATE DATABASE votre_base_de_donnees;
```

5. **Exécuter les migrations**
```bash
php artisan migrate
```

6. **Créer le lien symbolique pour le stockage**
```bash
php artisan storage:link
```

7. **Lancer le serveur de développement**
```bash
php artisan serve
```

Le site sera accessible sur `http://localhost:8000`

## Utilisation de l'API

### Endpoints disponibles

#### Produits
- `GET /api/products` - Liste tous les produits
- `GET /api/products/{id}` - Affiche un produit
- `POST /api/products` - Crée un produit
- `PUT /api/products/{id}` - Met à jour un produit
- `DELETE /api/products/{id}` - Supprime un produit

#### Catégories
- `GET /api/categories` - Liste toutes les catégories
- `GET /api/categories/{id}` - Affiche une catégorie
- `POST /api/categories` - Crée une catégorie
- `PUT /api/categories/{id}` - Met à jour une catégorie
- `DELETE /api/categories/{id}` - Supprime une catégorie

#### Commandes
- `GET /api/orders` - Liste toutes les commandes
- `GET /api/orders/{id}` - Affiche une commande
- `POST /api/orders` - Crée une commande
- `PUT /api/orders/{id}` - Met à jour une commande
- `DELETE /api/orders/{id}` - Supprime une commande

### Exemple de requête API

**Créer un produit :**
```bash
POST /api/products
Content-Type: application/json

{
    "name": "Produit exemple",
    "description": "Description du produit",
    "price": 29.99,
    "stock": 100,
    "category_id": 1
}
```

**Créer une commande :**
```bash
POST /api/orders
Content-Type: application/json

{
    "user_id": 1,
    "shipping_address": "123 Rue Exemple, Paris",
    "phone": "0123456789",
    "email": "client@example.com",
    "items": [
        {
            "product_id": 1,
            "quantity": 2
        }
    ]
}
```

## Routes Web

- `/` - Page d'accueil (liste des produits)
- `/products` - Liste des produits
- `/products/{id}` - Détails d'un produit
- `/categories` - Liste des catégories
- `/categories/{id}` - Produits d'une catégorie
- `/cart` - Panier d'achat
- `/orders/create` - Créer une commande
- `/orders/{id}` - Détails d'une commande

## Technologies utilisées

- **Laravel 12** - Framework PHP
- **MySQL** - Base de données
- **Bootstrap 5** - Framework CSS
- **jQuery** - Bibliothèque JavaScript

## License

Ce projet est open-source et disponible sous la licence MIT.
