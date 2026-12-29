# Prettech

Application Symfony 8 de gestion du prêt de matériel de l'école, réalisé à par Rayan BENNACEUR, à l'aide de l'IA.

## Prérequis

- PHP 8.4 minimum, avec les extensions `intl` et `pdo_mysql` activées
- Composer
- Symfony CLI
- MySQL

## Installation

```bash
git clone https://github.com/KillBill-jpg/prettech.git prettech
cd prettech
composer install
```

Créer un fichier `.env.local` à la racine et adapter l'utilisateur, le mot de passe et la version de MySQL :

```dotenv
DATABASE_URL="mysql://root:motdepasse@127.0.0.1:3306/prettech?serverVersion=8.0.32&charset=utf8mb4"
```

Créer la base puis les tables :

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
```

Charger le jeu de données de démonstration :

```bash
mysql -u root -p prettech -e "source sql/demo.sql"
```

Le fichier `sql/demo.sql` peut aussi être importé depuis phpMyAdmin.

Lancer l'application :

```bash
symfony serve
```

L'application répond sur http://127.0.0.1:8000.

## Commandes utiles

```bash
php bin/console debug:router
php bin/console doctrine:schema:validate
```

## Fonctionnalités

- Matériels : liste filtrable (catégorie, état, mot-clé), fiche, ajout, modification, suppression
- Catégories : liste avec le nombre de matériels, ajout
- Emprunteurs : liste, ajout
- Emprunts : liste, enregistrement, retour, page des retards

## Règles métier

- Un matériel déjà emprunté et non rendu ne peut pas être emprunté à nouveau.
- Un matériel en réparation ou hors service ne peut pas être emprunté.
- La date de retour prévue est postérieure à la date d'emprunt.
- Un matériel qui possède des emprunts ne peut pas être supprimé.
