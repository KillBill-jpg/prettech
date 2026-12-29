# PrêtTech

Application Symfony 8 de gestion du prêt de matériel de l'école.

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
DATABASE_URL="mysql://root:@127.0.0.1:3306/prettech?serverVersion=10.4.32-MariaDB&charset=utf8mb4"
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
