#!/bin/bash

# ╔══════════════════════════════════════════════════════════════╗
# ║          MALACHITE — Script d'installation complet          ║
# ║         Exécuter depuis la racine du projet Laravel         ║
# ╚══════════════════════════════════════════════════════════════╝

set -e

echo ""
echo "💎 ===== INSTALLATION MALACHITE ===== 💎"
echo ""

# ── 1. Vérification PHP ─────────────────────────────────────────
echo "📋 Vérification des prérequis..."
php --version
composer --version

# ── 2. Créer le projet Laravel si pas encore fait ───────────────
# Si vous démarrez from scratch, décommentez la ligne suivante :
# composer create-project laravel/laravel malachite && cd malachite

# ── 3. Installer les dépendances ────────────────────────────────
echo ""
echo "📦 Installation des dépendances Composer..."
composer install

# ── 4. Installer Laravel Breeze ─────────────────────────────────
echo ""
echo "🔐 Installation de Laravel Breeze..."
composer require laravel/breeze --dev
php artisan breeze:install blade --dark

# ── 5. Configurer l'environnement ───────────────────────────────
echo ""
echo "⚙️  Configuration de l'environnement..."
if [ ! -f .env ]; then
    cp .env.example .env
    echo "✅ .env créé depuis .env.example"
fi

# Générer la clé d'application
php artisan key:generate

# ── 6. Configurer la base de données ────────────────────────────
echo ""
echo "🗄️  IMPORTANT : Configurez votre .env avec les infos DB :"
echo "   DB_DATABASE=malachite_db"
echo "   DB_USERNAME=root"
echo "   DB_PASSWORD=votre_mot_de_passe"
echo ""
read -p "Appuyez sur Entrée une fois le .env configuré..."

# ── 7. Créer la base de données (MySQL) ─────────────────────────
echo ""
echo "🗄️  Création de la base de données..."
php artisan db:create 2>/dev/null || echo "⚠️  Créez manuellement la DB 'malachite_db' dans phpMyAdmin"

# ── 8. Migrations ────────────────────────────────────────────────
echo ""
echo "🔄 Exécution des migrations..."
php artisan migrate:fresh

# ── 9. Seeders ──────────────────────────────────────────────────
echo ""
echo "🌱 Exécution des seeders..."
php artisan db:seed

# ── 10. Storage link ────────────────────────────────────────────
echo ""
echo "🖼️  Création du lien symbolique storage..."
php artisan storage:link

# ── 11. Optimisation ────────────────────────────────────────────
echo ""
echo "⚡ Optimisation..."
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear

# ── 12. Résumé ──────────────────────────────────────────────────
echo ""
echo "✅ ===== INSTALLATION TERMINÉE ====="
echo ""
echo "👤 Comptes de démonstration :"
echo "   Admin : admin@malachite.com / password"
echo "   User  : sophie@example.com  / password"
echo "   User  : marc@example.com    / password"
echo ""
echo "🚀 Lancer le serveur :"
echo "   php artisan serve"
echo ""
echo "🌐 Accès :"
echo "   Boutique : http://localhost:8000"
echo "   Admin    : http://localhost:8000/admin"
echo ""
echo "💎 Bonne soutenance !"
