# Climbly — Boutique d'escalade

## Rappel et description du projet

Climbly est une boutique en ligne qui vend des produits d'escalade. L'application permet de consulter un catalogue de produits, de gérer un panier, d'appliquer des coupons de rabais, d'effectuer des paiements avec Stripe et de consulter son historique de commandes.

Dans le cadre de ce cours, ce projet est plus précisément utiliser pour la mise en place de tests.

## Technologies utilisées

- Laravel 13 et PHP
- Blade, Tailwind CSS et Vite
- SQLite
- Stripe
- Pest et PHPUnit

## Prérequis

- PHP 8.4.1 ou supérieur (branche 8.x)
- Composer 2
- Node.js 22.12 ou supérieur (version compatible avec Vite 8) et npm
- Git
- Extensions PHP SQLite (`pdo_sqlite` et `sqlite3`) et extensions requises par Composer

## Installation locale

### 1. Cloner le dépôt

```bash
git clone https://github.com/werliam/TP1-Tests_et_livraison.git
cd TP1-Tests_et_livraison
```

### 2. Installer les dépendances et configurer Laravel

Remplir le fichier .env avec vos key en vous basant sur le .env.example, ensuite:

```bash
npm install
composer install
npm run build
```

### 3. Initialiser la base de données

```bash
php artisan migrate --seed
```

### 4. Démarrer l'application

```bash
composer run dev
```

## Exécution des tests

Les tests sont réalisés avec Pest qui est construit sur PhpUnit.

Configurez Pest en allant dans files->Settings->PHP->Test Frameworks et ajouter un Framework avec ces valeurs:

| Paramètre          | Valeur                    |
|--------------------|---------------------------|
| Test Framework     | Pest by Local Interpreter |
| CLI Interpreter    | PHP Herd                  |
| Path to Pest       | `vendor/bin/pest`         |
| Configuration file | `phpunit.xml`             |

### Exécuter uniquement les tests unitaires

```bash
php artisan test --testsuite=Unit
```

### Exécuter les tests un à un

Se rendre dans le fichier correspondant au tests à l'intérieur de /tests/unit et cliquer sur le bouton "play" vert à gauche de la fonction de test en question.
