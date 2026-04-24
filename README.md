# 💎 Malachite — Boutique de Pierres Précieuses de Luxe

> Application e-commerce Laravel 11 · Dark Mode · Thème Purple & Gold

---

## 🚀 Installation Rapide (5 étapes)

### Étape 1 — Créer le projet Laravel

```bash
composer create-project laravel/laravel malachite
cd malachite
```

### Étape 2 — Copier les fichiers du zip

Copiez **tous les fichiers** du zip dans le dossier `malachite/`, en remplaçant les existants.

> ⚠️ Les fichiers `resources/views/auth/` remplaceront ceux de Breeze — c'est voulu.

### Étape 3 — Installer les dépendances

```bash
composer install
composer require laravel/breeze --dev
php artisan breeze:install blade
npm install && npm run build
```

### Étape 4 — Configurer l'environnement

```bash
cp .env.example .env
php artisan key:generate
```

Éditez `.env` :
```env
DB_DATABASE=malachite_db
DB_USERNAME=root
DB_PASSWORD=          # vide si XAMPP par défaut
```

Créez la base de données `malachite_db` dans **phpMyAdmin**.

### Étape 5 — Migrations, Seeders, Storage

```bash
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```

Ouvrez **http://localhost:8000** 🎉

---

## 👤 Comptes de Démonstration

| Rôle  | Email                    | Mot de passe |
|-------|--------------------------|--------------|
| Admin | admin@malachite.com      | password     |
| User  | sophie@example.com       | password     |
| User  | marc@example.com         | password     |

---

## 🗺️ URLs importantes

| Page              | URL                          |
|-------------------|------------------------------|
| Accueil           | `/`                          |
| Boutique          | `/boutique`                  |
| Panier            | `/panier`                    |
| Checkout          | `/checkout`                  |
| Mes Commandes     | `/mes-commandes`             |
| Wishlist          | `/wishlist`                  |
| Admin Dashboard   | `/admin`                     |
| Admin Produits    | `/admin/produits`            |
| Admin Commandes   | `/admin/commandes`           |
| Admin Avis        | `/admin/avis`                |
| Admin Utilisateurs| `/admin/utilisateurs`        |

---

## 🏗️ Architecture MVC

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── ProductController.php      ← Catalogue, filtres, recherche, avis
│   │   ├── CartController.php         ← Panier (session)
│   │   ├── CheckoutController.php     ← Validation commande (transaction DB)
│   │   ├── OrderController.php        ← Historique & annulation
│   │   ├── WishlistController.php     ← Liste de souhaits
│   │   └── AdminController.php        ← CRUD complet + gestion rôles
│   └── Middleware/
│       └── AdminMiddleware.php        ← Protection routes admin
├── Models/
│   ├── User.php          ← hasMany orders, products, reviews | belongsToMany wishlist
│   ├── Category.php      ← hasMany products
│   ├── Product.php       ← belongsTo category, user | hasMany reviews, orderItems
│   ├── Order.php         ← belongsTo user | hasMany items
│   ├── OrderItem.php     ← belongsTo order, product
│   └── Review.php        ← belongsTo user, product
database/
├── migrations/           ← 9 migrations (users, categories, products, orders, order_items, reviews, wishlists, cache, jobs)
└── seeders/
    └── DatabaseSeeder.php ← 13 produits réels, 3 users, 6 avis, 2 commandes
routes/
└── web.php               ← Toutes les routes (Auth, Shop, Cart, Checkout, Orders, Wishlist, Admin)
resources/views/
├── layouts/app.blade.php ← Layout dark/purple avec navbar responsive
├── home.blade.php        ← Hero animé + catégories + produits vedettes
├── shop/
│   ├── index.blade.php   ← Catalogue avec filtres sidebar
│   └── show.blade.php    ← Détail produit + avis + produits similaires
├── cart/index.blade.php  ← Panier avec mise à jour quantités
├── checkout/
│   ├── index.blade.php   ← Formulaire livraison
│   └── confirmation.blade.php
├── orders/
│   ├── index.blade.php   ← Historique commandes
│   └── show.blade.php    ← Détail commande
├── wishlist/index.blade.php
├── admin/
│   ├── dashboard.blade.php
│   ├── products/{index,create,edit,form}.blade.php
│   ├── orders/index.blade.php
│   ├── reviews.blade.php
│   └── users.blade.php
└── auth/
    ├── login.blade.php   ← Thème dark custom
    └── register.blade.php
```

---

## ✅ Fonctionnalités Couvertes

### Obligatoires (20/20 base)
- [x] **Authentification** : Inscription, Connexion, Déconnexion, Vérification email, Réinitialisation MDP, Profil
- [x] **Produits/Services** : CRUD complet avec titre, description, prix, catégorie, image, bienfaits, origine, chakra
- [x] **Catalogue** : Affichage public, recherche, filtrage par catégorie, tri (prix, date, note, nom)
- [x] **Panier** : Ajout, modification quantité, suppression, vidage (Session)
- [x] **Commandes** : Passer commande, historique, annulation, statuts (En attente/Validée/Annulée/Expédiée/Livrée)
- [x] **Évaluations** : Note 1-5, titre, commentaire, modération admin

### Bonus Niveau 3 (+ 3 points)
- [x] **Multi-vendeurs** : Chaque user peut vendre ses produits
- [x] **Gestion des rôles Admin/User** : Middleware + panel complet
- [x] **Wishlist** : Bonus niveau 1 inclus
- [x] **Pagination** : Pagination personnalisée dark theme
- [x] **Upload d'images** : Storage avec `php artisan storage:link`
- [x] **Filtres avancés** : Prix min/max, catégorie, tri multi-critères

---

## 🔒 Sécurité

- **CSRF** : `@csrf` sur tous les formulaires
- **SQL Injection** : Eloquent ORM (requêtes préparées)
- **XSS** : Blade `{{ }}` échappe automatiquement
- **Autorisation** : Middleware `auth`, `verified`, `admin`
- **Validation** : `$request->validate()` sur tous les inputs
- **Transaction DB** : Checkout avec `DB::transaction()` et `lockForUpdate()`
- **Contrôle d'accès** : Vérification `user_id` sur les commandes

---

## 🗄️ Schéma de Base de Données

```
users ──────────────────────────────────────────────────────┐
  id, name, email, password, role, avatar, bio              │
                                                             │
categories                                                   │
  id, name, slug, description, icon                         │
       │                                                     │
       └──> products <──────────────────────────────────────┘
              id, user_id, category_id, name, slug,         │
              description, benefits, origin, chakra,        │
              price, stock, weight, dimensions,             │
              image, gallery, is_featured, is_active        │
                    │                                        │
                    ├──> reviews                             │
                    │      id, user_id, product_id,          │
                    │      rating, title, comment,           │
                    │      is_approved                       │
                    │                                        │
                    ├──> order_items <──> orders             │
                    │      id, order_id, product_id,         id, user_id,
                    │      quantity, unit_price, total_price order_number,
                    │                                        status, total_amount,
                    └──> wishlists                           shipping_*
                           user_id, product_id
```

---

*Projet DS2 — Programmation Web 2 · Laravel 11 · 2ème année E-Business*
