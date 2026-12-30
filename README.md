# Flashmig

<img src="./trans_logo.png" height="220px">

Lightweight, dependency-minimal database migration and seeding library for PHP.

Flashmig is a database migration tool built around simplicity, explicitness, and portability.

Unlike ORM-based migration systems, Flashmig focuses only on:

- Database migrations
- Migration history tracking
- Batch rollback
- Database seeding

Flashmig is built on top of native PHP and PDO with minimal dependencies.

---

# Features

## Migration

- Create migration files
- Run pending migrations
- Track executed migrations
- Batch-based rollback
- Execute specific migrations
- Rollback specific migrations
- Show migration status
- Refresh database migrations

## Seeder

- Create seeder files
- Run all seeders
- PDO-based execution
- Transaction support

## Database Support

Flashmig supports any database driver available through PDO.

Currently supported:

- PostgreSQL
- MySQL
- MariaDB
- SQLite
- SQL Server

# Download

Currently, Flashmig is only available as a `.zip` archive.

You can download it from the repository: https://github.com/sterisma/flashmig

---

## Installation

Create your own PHP application directory:

```bash
mkdir my-app
cd my-app
```

Initialize your PHP application with Composer:

```bash
composer init
```

> You will be prompted to enter some information regarding your application.

Afterward, Composer will generate a `composer.json` file that looks something like this:

```json
{
  "name": "yourname/my-app",
  "autoload": {
    "psr-4": {
      "App\\": "src/"
    }
  },
  "require": {}
}
```

Add the `repositories` configuration parameter at the very end so that it looks like this:

```json
{
  "name": "yourname/my-app",
  "autoload": {
    "psr-4": {
      "App\\": "src/"
    }
  },
  "require": {},
  "repositories": [
    {
      "type": "path",
      "url": "../path/to/your/flashmig",
      "options": {
        "symlink": false,
        "reference": "none"
      }
    }
  ]
}
```

Then Flashmig can be installed using the following command:

```bash
composer require sterisma/flashmig
```

---

# Initialization

Initialize Flashmig in your project:

```bash
php ./vendor/bin/flashmig init
```

This command creates:

```text
flashmig_conf.php
migrations/
seeders/
```

Project structure:

```text
my-app/
│
├── flashmig_conf.php
├── src/
├── migrations/
├── seeders/
└── vendor/
```

---

# Configuration

## flashmig_conf.php

Example PostgreSQL configuration:

```php
<?php

declare(strict_types=1);

use PDO;

return [

    'migration_path' => __DIR__ . '/migrations',

    'seeder_path' => __DIR__ . '/seeders',

    'schema' => 'flashmig',

    'table' => 'migrations',

    'pdo' => static function (): PDO {

        return new PDO(
            'pgsql:host=localhost;port=5432;dbname=myapp',
            'postgres',
            'secret'
        );
    },
];
```

---

# Migration Commands

## Create Migration

```bash
php ./vendor/bin/flashmig make create_users_table
```

Generated file:

```text
migrations/
└── 20261207_0001_create_users_table.php
```

---

## Run Pending Migrations

```bash
php ./vendor/bin/flashmig migrate
```

Example output:

```text
Migrating:

[OK] 20261207_0001_create_users_table
[OK] 20261207_0002_create_roles_table

Done.
```

---

## Rollback Latest Batch

```bash
php ./vendor/bin/flashmig rollback
```

Example output:

```text
Rolling Back:

[Reverted] 20261207_0002_create_roles_table
[Reverted] 20261207_0001_create_users_table

Done.
```

---

## Show Migration Status

```bash
php ./vendor/bin/flashmig status
```

Example output:

```text
Migration Status

[Y] 20261207_0001_create_users_table
[Y] 20261207_0002_create_roles_table
[N] 20261207_0003_create_posts_table
```

Legend:

```text
[Y] Executed
[N] Pending
```

---

## Refresh Database

Rollback all migration batches and run migrations again.

```bash
php ./vendor/bin/flashmig fresh
```

---

## Execute Specific Migration

```bash
php ./vendor/bin/flashmig up 20261207_0003_create_posts_table
```

---

## Rollback Specific Migration

```bash
php ./vendor/bin/flashmig down 20261207_0003_create_posts_table
```

---

# Migration Naming Convention

All migration files must follow:

```text
YYYYMMDD_NNNN_description.php
```

Examples:

```text
20261207_0001_create_users_table.php
20261207_0002_create_roles_table.php
20261207_0003_create_posts_table.php
```

Rules:

- Date format: `YYYYMMDD`
- Sequence format: `NNNN`
- Description must be lowercase with underscores
- Files are executed in ascending order

---

# Writing Migrations

Example migration:

```php
<?php

declare(strict_types=1);

use Sterisma\Flashmig\Migration;

return new class extends Migration
{
    public function up(\PDO $pdo): void
    {
        $pdo->exec(
            "
            CREATE TABLE users (
                username VARCHAR(255) PRIMARY KEY,
                email VARCHAR(255) NOT NULL UNIQUE,
                password_hash TEXT NOT NULL
            )
            "
        );
    }

    public function down(\PDO $pdo): void
    {
        $pdo->exec(
            "
            DROP TABLE users
            "
        );
    }
};
```

---

# Batch Rollback

Flashmig uses a batch-based rollback system.

Example:

## First Migration Run

```bash
php ./vendor/bin/flashmig migrate
```

Executed:

```text
20261207_0001_create_users_table
20261207_0002_create_roles_table
```

Stored as:

```text
Batch 1
```

---

## Second Migration Run

```bash
php ./vendor/bin/flashmig migrate
```

Executed:

```text
20261208_0001_create_posts_table
20261208_0002_create_comments_table
```

Stored as:

```text
Batch 2
```

---

## Rollback

```bash
php ./vendor/bin/flashmig rollback
```

Result:

```text
Batch 2 rolled back
```

Only the latest batch is reverted.

---

# Migration Storage

Flashmig stores migration history in:

```text
flashmig.migrations
```

For PostgreSQL and SQL Server.

For MySQL and SQLite:

```text
migrations
```

Table structure:

```sql
CREATE TABLE migrations (
    id BIGINT PRIMARY KEY,
    version VARCHAR(255) NOT NULL UNIQUE,
    batch INTEGER NOT NULL,
    executed_at TIMESTAMP NOT NULL
);
```

---

# Seeder Commands

## Create Seeder

```bash
php ./vendor/bin/flashmig make:seeder roles_seeder
```

Generated:

```text
seeders/
└── 20261207_0001_roles_seeder.php
```

---

## Run Seeders

```bash
php ./vendor/bin/flashmig seed
```

Example output:

```text
Seeding:

[OK] 20261207_0001_roles_seeder
[OK] 20261207_0002_permissions_seeder

Done.
```

---

# Seeder Naming Convention

Seeder files use the same convention as migrations:

```text
YYYYMMDD_NNNN_description.php
```

Examples:

```text
20261207_0001_roles_seeder.php
20261207_0002_permissions_seeder.php
20261207_0003_admin_user_seeder.php
```

---

# Writing Seeders

Example:

```php
<?php

declare(strict_types=1);

use Sterisma\Flashmig\Seeder;

return new class extends Seeder
{
    public function run(\PDO $pdo): void
    {
        $pdo->exec(
            "
            INSERT INTO roles (
                name
            )
            VALUES
                ('admin'),
                ('user')
            "
        );
    }
};
```

---

# Seeder Transaction Behavior

Every seeder runs inside its own transaction.

Example:

```text
roles_seeder          ✅
permissions_seeder    ✅
admin_user_seeder     ❌
```

Result:

```text
roles_seeder          committed
permissions_seeder    committed
admin_user_seeder     rolled back
```

Execution stops when an error occurs.

---

# Design Principles

Flashmig follows several design principles:

## PDO First

Flashmig uses PDO directly.

No ORM required.

## Minimal Dependencies

The core migration engine is intentionally lightweight.

## Explicit Over Magic

Migration metadata is derived from filenames.

No annotations.

No attributes.

No hidden conventions.

## Database Portability

Flashmig supports multiple PDO drivers through a platform abstraction layer.

## File-Based Workflow

Everything is stored as PHP files:

```text
migrations/
seeders/
flashmig_conf.php
```

---

# Project Roadmap

Completed:

- ✅ Core Engine
- ✅ Migration Loader
- ✅ Migration Runner
- ✅ Migration Manager
- ✅ Batch Rollback
- ✅ Status Command
- ✅ Fresh Command
- ✅ Up Command
- ✅ Down Command
- ✅ Seeder System

Future:

- ⬜ Schema Builder (Optional)

---

# License

MIT License.